SET NAMES utf8mb4;

-- Borrar las tablas si ya existen, de la que depende de otras a la que no
-- depende de nadie, para poder ejecutar el script desde cero varias veces
DROP TABLE IF EXISTS prestamo;
DROP TABLE IF EXISTS equipo;
DROP TABLE IF EXISTS solicitante;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS departamento;
