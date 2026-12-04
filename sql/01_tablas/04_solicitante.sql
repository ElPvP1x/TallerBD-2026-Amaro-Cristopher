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
