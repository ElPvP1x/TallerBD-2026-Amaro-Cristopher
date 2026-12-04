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
