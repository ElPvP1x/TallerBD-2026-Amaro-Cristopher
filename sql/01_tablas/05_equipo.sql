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
