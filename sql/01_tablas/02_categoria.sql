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
