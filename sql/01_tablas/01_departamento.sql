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
