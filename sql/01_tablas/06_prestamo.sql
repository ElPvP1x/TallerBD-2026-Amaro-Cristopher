CREATE TABLE prestamo (
    id_prestamo               INT AUTO_INCREMENT,
    id_equipo                 INT      NOT NULL,
    id_solicitante            INT      NOT NULL,
    id_usuario_entrega        INT      NOT NULL,
    fecha_prestamo            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_devolucion_prevista DATE     NOT NULL,
    fecha_devolucion_real     DATETIME NULL,
    id_usuario_recibe         INT      NULL,
    condicion_devolucion      ENUM('Bueno','Regular','Dañado') NULL,
    observaciones             TEXT     NULL,

    -- Columna contiene id_equipo solo mientras el prestamo esta activo, al registrar la devolucion vale NULL.
    equipo_activo INT AS (IF(fecha_devolucion_real IS NULL, id_equipo, NULL)) PERSISTENT,

    PRIMARY KEY (id_prestamo),

    -- En esta tabla las FK usan ON UPDATE RESTRICT y no CASCADE porque
    -- id_equipo se usa en la columna generada equipo_activo e id_usuario_recibe
    -- se usa en un CHECK, y MariaDB no permite que esas columnas tengan una FK
    -- con CASCADE (error 1901), ya que el cascade las cambiaria sin volver a
    -- calcular la columna generada ni revisar el CHECK. Los id son
    -- AUTO_INCREMENT y nunca se modifican, asi que RESTRICT no afecta al sistema.
    CONSTRAINT fk_prestamo_equipo FOREIGN KEY (id_equipo)
        REFERENCES equipo (id_equipo)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_prestamo_solicitante FOREIGN KEY (id_solicitante)
        REFERENCES solicitante (id_solicitante)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_prestamo_usuario_entrega FOREIGN KEY (id_usuario_entrega)
        REFERENCES usuario (id_usuario)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_prestamo_usuario_recibe FOREIGN KEY (id_usuario_recibe)
        REFERENCES usuario (id_usuario)
        ON UPDATE RESTRICT ON DELETE RESTRICT,

    -- Un equipo solo puede tener un prestamo activo a la vez
    -- UNIQUE admite varios NULL, es decir, varios prestamos ya devueltos
    CONSTRAINT uq_prestamo_equipo_activo UNIQUE (equipo_activo),

    -- La devolución prevista no puede ser anterior al prestamo
    CONSTRAINT chk_prestamo_fecha_prevista
        CHECK (fecha_devolucion_prevista >= DATE(fecha_prestamo)),

    -- La devolución real no puede ser anterior al préstamo
    CONSTRAINT chk_prestamo_fecha_real
        CHECK (fecha_devolucion_real IS NULL OR fecha_devolucion_real >= fecha_prestamo),

    -- Si hay devolución, debe indicarse quién la recibió y en qué condición
    CONSTRAINT chk_prestamo_datos_devolucion
        CHECK (
            (fecha_devolucion_real IS NULL AND id_usuario_recibe IS NULL AND condicion_devolucion IS NULL)
            OR
            (fecha_devolucion_real IS NOT NULL AND id_usuario_recibe IS NOT NULL AND condicion_devolucion IS NOT NULL)
        )
) ENGINE=InnoDB;

-- Indice para acelerar la consulta de prestamos vencidos
CREATE INDEX idx_prestamo_fecha_prevista ON prestamo (fecha_devolucion_prevista);

-- Datos de prueba de esta tabla
-- Prestamos ya devueltos
INSERT INTO prestamo (id_equipo, id_solicitante, id_usuario_entrega, fecha_prestamo, fecha_devolucion_prevista,
                      fecha_devolucion_real, id_usuario_recibe, condicion_devolucion, observaciones) VALUES
    (6,  3, 1, NOW() - INTERVAL 17 DAY, CURDATE() - INTERVAL 17 DAY, NOW() - INTERVAL 17 DAY + INTERVAL 5 HOUR, 1, 'Bueno',   NULL),
    (10, 6, 2, NOW() - INTERVAL 15 DAY, CURDATE() - INTERVAL 14 DAY, NOW() - INTERVAL 14 DAY, 1, 'Regular', 'Tapa del lente rayada'),
    (4,  4, 1, NOW() - INTERVAL 15 DAY, CURDATE() - INTERVAL 13 DAY, NOW() - INTERVAL 13 DAY, 1, 'Dañado',  'Llegó con la bisagra rota');

-- Prestamos activos: dos vencidos, uno que vence hoy y dos a tiempo
INSERT INTO prestamo (id_equipo, id_solicitante, id_usuario_entrega, fecha_prestamo, fecha_devolucion_prevista, observaciones) VALUES
    (1, 1, 1, NOW() - INTERVAL 7 DAY,  CURDATE() - INTERVAL 4 DAY, 'Se entrega con cargador'),
    (7, 2, 2, NOW() - INTERVAL 5 DAY,  CURDATE() - INTERVAL 1 DAY, NULL),
    (5, 3, 2, NOW() - INTERVAL 1 HOUR, CURDATE(),                  'Para el evento del auditorio'),
    (9, 4, 1, NOW() - INTERVAL 1 DAY,  CURDATE() + INTERVAL 3 DAY, NULL),
    (3, 5, 1, NOW() - INTERVAL 2 HOUR, CURDATE() + INTERVAL 7 DAY, NULL);
