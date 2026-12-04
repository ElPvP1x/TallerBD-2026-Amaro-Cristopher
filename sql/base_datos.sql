-- ARCHIVO GENERADO por sql/construir.php: NO editar a mano.
-- Para cambiar algo, edite el archivo de su carpeta (01_tablas, 03_procedimientos...) y ejecute: php construir.php

-- ====== 00_base/00_cabecera.sql ======
-- Sistema de Control de Préstamos de Equipo Tecnológico
-- Script de la base de datos - MariaDB
-- Contiene: tablas (DDL), datos de prueba, función, procedimientos,
-- triggers y ejemplos de transacciones
--
-- ESTE SCRIPT ESTÁ DIVIDIDO EN UN ARCHIVO POR OBJETO. Las carpetas van
-- numeradas en el orden en que se ejecutan:
--   00_base            Borrar las tablas anteriores (para empezar de cero)
--   01_tablas          Una tabla por archivo, con sus datos de prueba debajo
--   02_funciones       Una función por archivo
--   03_procedimientos  Un procedimiento almacenado por archivo
--   04_triggers        Los triggers de cada tabla en el archivo de esa tabla
--   05_pruebas         Ejemplos de uso y de transacciones (no se importan)
-- Las fechas de los préstamos de prueba se calculan a partir de hoy para que
-- siempre haya préstamos activos, vencidos y devueltos al probar.
-- Las funciones, procedimientos y triggers se crean DESPUÉS de las tablas con
-- sus datos de prueba porque el trigger de inserción revisa el estado de los equipos, y
-- los datos de prueba ya traen equipos marcados como Prestado.
-- Requiere que el usuario tenga los privilegios CREATE ROUTINE, TRIGGER y
-- EXECUTE sobre la base.
--
-- Cada archivo de 02, 03 y 04 empieza con DROP ... IF EXISTS: si hay que
-- cambiar UN procedimiento o trigger, se edita su archivo y se ejecuta solo
-- ese archivo, sin tocar los datos.
--
-- Para importar todo de una vez se usa base_datos.sql, que se genera con:
--     php construir.php
--
-- El script se ejecuta dentro de la base de datos que ya este seleccionada
-- (por ejemplo la base asignada en el servidor), por eso no crea la base.

-- ====== 00_base/00_inicio.sql ======
SET NAMES utf8mb4;

-- Borrar las tablas si ya existen, de la que depende de otras a la que no
-- depende de nadie, para poder ejecutar el script desde cero varias veces
DROP TABLE IF EXISTS prestamo;
DROP TABLE IF EXISTS equipo;
DROP TABLE IF EXISTS solicitante;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS departamento;

-- ====== 01_tablas/01_departamento.sql ======
CREATE TABLE departamento (
    id_departamento INT AUTO_INCREMENT,
    nombre          VARCHAR(100) NOT NULL,

    PRIMARY KEY (id_departamento),
    CONSTRAINT uq_departamento_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

-- Datos de prueba de esta tabla
INSERT INTO departamento (nombre) VALUES
    ('Sistemas'),
    ('Ingeniería Industrial'),
    ('Ciencias Básicas'),
    ('Administración'),
    ('Dirección Académica');

-- ====== 01_tablas/02_categoria.sql ======
CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT,
    nombre       VARCHAR(60)  NOT NULL,
    descripcion  VARCHAR(255) NULL,

    PRIMARY KEY (id_categoria),
    CONSTRAINT uq_categoria_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

-- Datos de prueba de esta tabla
INSERT INTO categoria (nombre, descripcion) VALUES
    ('Laptop', 'Computadoras portátiles'),
    ('Proyector', 'Proyectores para aulas y eventos'),
    ('Kit de electrónica', 'Arduino, Raspberry Pi y componentes'),
    ('Tableta', 'iPad y tabletas Android'),
    ('Cámara', 'Cámaras fotográficas y de video');

-- ====== 01_tablas/03_usuario.sql ======
CREATE TABLE usuario (
    id_usuario      INT AUTO_INCREMENT,
    nombre_completo VARCHAR(120) NOT NULL,
    username        VARCHAR(40)  NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    rol             ENUM('Administrador','Consulta') NOT NULL DEFAULT 'Consulta',
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    fecha_registro  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuario_username UNIQUE (username),
    CONSTRAINT chk_usuario_activo CHECK (activo IN (0, 1))
) ENGINE=InnoDB;

-- Datos de prueba de esta tabla
-- Usuarios de prueba (las contraseñas se guardan con password_hash de PHP)
--   lmendez y cruiz  -> rol Administrador, contraseña Admin2026
--   atorres y jsilva -> rol Consulta,      contraseña Consulta2026 (jsilva está inactivo)
INSERT INTO usuario (nombre_completo, username, password_hash, rol, activo) VALUES
    ('Laura Méndez Ortega', 'lmendez', '$2y$10$BYAI9RCJ2xh.osD0eG.steMa4UbioUPg6HTGEvVWumqNI5EOK9PqW', 'Administrador', 1),
    ('Carlos Ruiz Delgado', 'cruiz',   '$2y$10$BYAI9RCJ2xh.osD0eG.steMa4UbioUPg6HTGEvVWumqNI5EOK9PqW', 'Administrador', 1),
    ('Ana Torres Vázquez',  'atorres', '$2y$10$unvFIlNRKDErunAK5X/CyO..7QYMode5ywhpkjpXwyTtBVccmgZ3W', 'Consulta', 1),
    ('Jorge Silva Nava',    'jsilva',  '$2y$10$unvFIlNRKDErunAK5X/CyO..7QYMode5ywhpkjpXwyTtBVccmgZ3W', 'Consulta', 0);

-- ====== 01_tablas/04_solicitante.sql ======
CREATE TABLE solicitante (
    id_solicitante       INT AUTO_INCREMENT,
    numero_institucional VARCHAR(20)  NOT NULL,
    nombre               VARCHAR(60)  NOT NULL,
    apellidos            VARCHAR(80)  NOT NULL,
    id_departamento      INT          NOT NULL,
    correo               VARCHAR(100) NULL,
    activo               TINYINT(1)   NOT NULL DEFAULT 1,

    PRIMARY KEY (id_solicitante),
    CONSTRAINT uq_solicitante_numero UNIQUE (numero_institucional),
    CONSTRAINT fk_solicitante_departamento FOREIGN KEY (id_departamento)
        REFERENCES departamento (id_departamento)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT chk_solicitante_activo CHECK (activo IN (0, 1))
) ENGINE=InnoDB;

-- Datos de prueba de esta tabla
INSERT INTO solicitante (numero_institucional, nombre, apellidos, id_departamento, correo, activo) VALUES
    ('20231045', 'María Fernanda', 'López Ruiz',     1, 'mflopez@institucion.edu.mx', 1),
    ('20220871', 'José Antonio',   'Hernández Cruz', 2, 'jahernandez@institucion.edu.mx', 1),
    ('EMP-0142', 'Patricia',       'Gómez Salas',    3, 'pgomez@institucion.edu.mx', 1),
    ('20241203', 'Luis Ángel',     'Ramírez Torres', 1, 'laramirez@institucion.edu.mx', 1),
    ('EMP-0098', 'Roberto',        'Castillo Mena',  4, 'rcastillo@institucion.edu.mx', 1),
    ('20230512', 'Daniela',        'Ortiz Vega',     2, 'dortiz@institucion.edu.mx', 0);

-- ====== 01_tablas/05_equipo.sql ======
-- Tabla: equipo
-- Cada equipo físico bajo resguardo, identificado de forma individual por su número de inventario.
-- estado: situación del equipo 
-- condicion: estado físico del equipo
-- 'Baja' es una baja lógica: el equipo no se elimina para conservar su historial de préstamos.
-- Relación: categoria 1 --- N equipo
CREATE TABLE equipo (
    id_equipo      INT AUTO_INCREMENT,
    num_inventario VARCHAR(30)  NOT NULL,
    descripcion    VARCHAR(150) NOT NULL,
    id_categoria   INT          NOT NULL,
    marca          VARCHAR(50)  NULL,
    modelo         VARCHAR(50)  NULL,
    estado         ENUM('Disponible','Prestado','Mantenimiento','Baja')
                   NOT NULL DEFAULT 'Disponible',
    condicion      ENUM('Bueno','Regular','Dañado')
                   NOT NULL DEFAULT 'Bueno',
    observaciones  TEXT         NULL,
    fecha_alta     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_equipo),
    CONSTRAINT uq_equipo_inventario UNIQUE (num_inventario),
    CONSTRAINT fk_equipo_categoria FOREIGN KEY (id_categoria)
        REFERENCES categoria (id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Datos de prueba de esta tabla
-- El estado de cada equipo coincide con sus prestamos de abajo
INSERT INTO equipo (num_inventario, descripcion, id_categoria, marca, modelo, estado, condicion, observaciones) VALUES
    ('LAP-001', 'Laptop Dell Latitude 5440',     1, 'Dell',         'Latitude 5440',  'Prestado',      'Bueno',   NULL),
    ('LAP-002', 'Laptop Dell Latitude 5440',     1, 'Dell',         'Latitude 5440',  'Disponible',    'Bueno',   NULL),
    ('LAP-003', 'Laptop HP ProBook 450 G9',      1, 'HP',           'ProBook 450 G9', 'Prestado',      'Regular', NULL),
    ('LAP-004', 'Laptop Lenovo ThinkPad E14',    1, 'Lenovo',       'ThinkPad E14',   'Mantenimiento', 'Dañado',  'Bisagra rota, en revisión'),
    ('PRY-001', 'Proyector Epson PowerLite E20', 2, 'Epson',        'PowerLite E20',  'Prestado',      'Bueno',   NULL),
    ('PRY-002', 'Proyector BenQ MS560',          2, 'BenQ',         'MS560',          'Disponible',    'Bueno',   NULL),
    ('KIT-001', 'Kit Arduino Uno R3',            3, 'Arduino',      'Uno R3',         'Prestado',      'Bueno',   NULL),
    ('KIT-002', 'Kit Raspberry Pi 5',            3, 'Raspberry Pi', 'Pi 5 8GB',       'Disponible',    'Bueno',   NULL),
    ('TAB-001', 'iPad 10a generación',           4, 'Apple',        'iPad 10',        'Prestado',      'Bueno',   NULL),
    ('CAM-001', 'Cámara Canon EOS Rebel T7',     5, 'Canon',        'EOS Rebel T7',   'Disponible',    'Regular', NULL),
    ('PRY-003', 'Proyector Epson X41',           2, 'Epson',        'X41',            'Baja',          'Dañado',  'Lámpara fundida, ya no tiene reparación'),
    ('LAP-005', 'Laptop HP ProBook 450 G9',      1, 'HP',           'ProBook 450 G9', 'Disponible',    'Bueno',   NULL);

-- ====== 01_tablas/06_prestamo.sql ======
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

-- ====== 02_funciones/fn_dias_retraso.sql ======
DELIMITER $$

-- -------------------------------------------------------------
-- FUNCIÓN fn_dias_retraso
-- Devuelve cuántos días de retraso lleva un préstamo.
--   Préstamo activo:   días entre la fecha prevista y hoy.
--   Préstamo devuelto: días entre la fecha prevista y la devolución real.
-- Si no hay retraso (o el préstamo no existe) devuelve 0.
-- Uso: SELECT id_prestamo, fn_dias_retraso(id_prestamo) FROM prestamo;
-- -------------------------------------------------------------
DROP FUNCTION IF EXISTS fn_dias_retraso$$
CREATE FUNCTION fn_dias_retraso(p_id_prestamo INT)
RETURNS INT
NOT DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_prevista DATE;
    DECLARE v_real DATETIME;
    DECLARE v_encontrado INT DEFAULT 0;

    SELECT fecha_devolucion_prevista, fecha_devolucion_real, 1
      INTO v_prevista, v_real, v_encontrado
      FROM prestamo
     WHERE id_prestamo = p_id_prestamo;

    IF v_encontrado = 0 THEN
        RETURN 0;
    END IF;

    RETURN GREATEST(DATEDIFF(COALESCE(DATE(v_real), CURDATE()), v_prevista), 0);
END$$

DELIMITER ;

-- ====== 03_procedimientos/sp_registrar_devolucion.sql ======
DELIMITER $$

-- -------------------------------------------------------------
-- PROCEDIMIENTO sp_registrar_devolucion
-- Registra la devolución de un préstamo activo dentro de una transacción.
-- Devuelve en p_estado_equipo el estado en que quedó el equipo
-- (Disponible o Mantenimiento), que decide el trigger
-- trg_prestamo_despues_actualizar según la condición.
-- Uso: CALL sp_registrar_devolucion(6, 1, 'Bueno', NULL, @estado);
--      SELECT @estado;
-- -------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_registrar_devolucion$$
CREATE PROCEDURE sp_registrar_devolucion(
    IN  p_id_prestamo    INT,
    IN  p_id_usuario     INT,
    IN  p_condicion      VARCHAR(10) CHARACTER SET utf8mb4,
    IN  p_observaciones  TEXT,
    OUT p_estado_equipo  VARCHAR(20)
)
BEGIN
    DECLARE v_equipo INT DEFAULT NULL;
    DECLARE v_real DATETIME DEFAULT NULL;
    DECLARE v_usuario_activo TINYINT DEFAULT NULL;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_condicion IS NULL OR p_condicion NOT IN ('Bueno', 'Regular', 'Dañado') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Elige la condición en que llega el equipo';
    END IF;

    START TRANSACTION;

    SELECT id_equipo, fecha_devolucion_real INTO v_equipo, v_real
      FROM prestamo WHERE id_prestamo = p_id_prestamo FOR UPDATE;
    IF v_equipo IS NULL OR v_real IS NOT NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ese préstamo ya fue devuelto';
    END IF;

    SELECT activo INTO v_usuario_activo FROM usuario WHERE id_usuario = p_id_usuario;
    IF v_usuario_activo IS NULL OR v_usuario_activo = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario que recibe no existe o está inactivo';
    END IF;

    -- Al poner fecha_devolucion_real, equipo_activo queda NULL y el equipo
    -- puede prestarse otra vez; el trigger actualiza estado y condición
    UPDATE prestamo
       SET fecha_devolucion_real = NOW(),
           id_usuario_recibe = p_id_usuario,
           condicion_devolucion = p_condicion,
           observaciones = NULLIF(CONCAT_WS(' | ', observaciones, NULLIF(p_observaciones, '')), '')
     WHERE id_prestamo = p_id_prestamo;

    SELECT estado INTO p_estado_equipo FROM equipo WHERE id_equipo = v_equipo;

    COMMIT;
END$$

DELIMITER ;

-- ====== 03_procedimientos/sp_registrar_prestamo.sql ======
DELIMITER $$

-- -------------------------------------------------------------
-- PROCEDIMIENTO sp_registrar_prestamo
-- Registra un préstamo dentro de una transacción.
-- FOR UPDATE bloquea la fila del equipo, así dos encargados no pueden
-- prestar el mismo equipo al mismo tiempo. Si algo falla se hace
-- ROLLBACK y se devuelve el error. El cambio de estado del equipo
-- lo hace el trigger trg_prestamo_despues_insertar.
-- Uso: CALL sp_registrar_prestamo(2, 1, 1, CURDATE() + INTERVAL 3 DAY, 'Con cargador', @id);
--      SELECT @id;
-- -------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_registrar_prestamo$$
CREATE PROCEDURE sp_registrar_prestamo(
    IN  p_id_equipo      INT,
    IN  p_id_solicitante INT,
    IN  p_id_usuario     INT,
    IN  p_fecha_prevista DATE,
    IN  p_observaciones  TEXT,
    OUT p_id_prestamo    INT
)
BEGIN
    DECLARE v_estado VARCHAR(20) DEFAULT NULL;
    DECLARE v_usuario_activo TINYINT DEFAULT NULL;

    -- Si ocurre cualquier error SQL se deshace todo y se vuelve a lanzar
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT estado INTO v_estado FROM equipo WHERE id_equipo = p_id_equipo FOR UPDATE;
    IF v_estado IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El equipo no existe';
    END IF;
    IF v_estado <> 'Disponible' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ese equipo ya no está disponible';
    END IF;

    SELECT activo INTO v_usuario_activo FROM usuario WHERE id_usuario = p_id_usuario;
    IF v_usuario_activo IS NULL OR v_usuario_activo = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario que entrega no existe o está inactivo';
    END IF;

    IF p_fecha_prevista IS NULL OR p_fecha_prevista < CURDATE() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de devolución no puede ser antes de hoy';
    END IF;
    IF p_fecha_prevista > CURDATE() + INTERVAL 1 YEAR THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El préstamo no puede durar más de un año';
    END IF;

    -- El trigger revisa al solicitante y pone el equipo en Prestado
    INSERT INTO prestamo (id_equipo, id_solicitante, id_usuario_entrega, fecha_devolucion_prevista, observaciones)
    VALUES (p_id_equipo, p_id_solicitante, p_id_usuario, p_fecha_prevista, p_observaciones);

    SET p_id_prestamo = LAST_INSERT_ID();

    COMMIT;
END$$

DELIMITER ;

-- ====== 04_triggers/prestamo.sql ======
DELIMITER $$

-- -------------------------------------------------------------
-- TRIGGER BEFORE INSERT en prestamo
-- Antes de guardar un préstamo activo comprueba que el equipo esté
-- Disponible y que el solicitante esté activo. Si no, cancela el
-- INSERT con un error (SQLSTATE 45000) y el mensaje se muestra en la app.
-- Así la regla se cumple aunque alguien inserte desde fuera de la app.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_antes_insertar$$
CREATE TRIGGER trg_prestamo_antes_insertar
BEFORE INSERT ON prestamo
FOR EACH ROW
BEGIN
    DECLARE v_estado VARCHAR(20) DEFAULT NULL;
    DECLARE v_activo TINYINT DEFAULT NULL;

    IF NEW.fecha_devolucion_real IS NULL THEN
        SELECT estado INTO v_estado FROM equipo WHERE id_equipo = NEW.id_equipo;
        IF v_estado IS NULL OR v_estado <> 'Disponible' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ese equipo ya no está disponible';
        END IF;

        SELECT activo INTO v_activo FROM solicitante WHERE id_solicitante = NEW.id_solicitante;
        IF v_activo IS NULL OR v_activo = 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El solicitante no existe o está inactivo';
        END IF;
    END IF;
END$$

-- -------------------------------------------------------------
-- TRIGGER AFTER INSERT en prestamo
-- Cuando se registra un préstamo activo, el equipo pasa a Prestado.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_despues_insertar$$
CREATE TRIGGER trg_prestamo_despues_insertar
AFTER INSERT ON prestamo
FOR EACH ROW
BEGIN
    IF NEW.fecha_devolucion_real IS NULL THEN
        UPDATE equipo SET estado = 'Prestado' WHERE id_equipo = NEW.id_equipo;
    END IF;
END$$

-- -------------------------------------------------------------
-- TRIGGER AFTER UPDATE en prestamo
-- Cuando un préstamo pasa de activo a devuelto, actualiza el equipo:
--   condición Dañado  -> estado Mantenimiento (nadie lo presta así)
--   otra condición    -> estado Disponible
-- y le guarda la condición en que regresó.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_despues_actualizar$$
CREATE TRIGGER trg_prestamo_despues_actualizar
AFTER UPDATE ON prestamo
FOR EACH ROW
BEGIN
    IF OLD.fecha_devolucion_real IS NULL AND NEW.fecha_devolucion_real IS NOT NULL THEN
        UPDATE equipo
           SET estado = IF(NEW.condicion_devolucion = 'Dañado', 'Mantenimiento', 'Disponible'),
               condicion = NEW.condicion_devolucion
         WHERE id_equipo = NEW.id_equipo;
    END IF;
END$$

DELIMITER ;
