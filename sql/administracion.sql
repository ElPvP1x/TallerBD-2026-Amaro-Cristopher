-- Sistema de Control de Préstamos de Equipo Tecnológico
-- Script de administración: usuarios, roles y privilegios - MariaDB
--
-- Este script lo ejecuta quien administra el servidor (un usuario con
-- permiso para crear usuarios y dar privilegios, normalmente root).
-- Se ejecuta DESPUÉS de base_datos.sql, porque los privilegios sobre las
-- tablas y los procedimientos solo se pueden dar cuando ya existen.
-- Reemplaza db_inventario por el nombre de tu base de datos si es otro,
-- y cambia las contraseñas de ejemplo antes de usarlo.
-- Las contraseñas reales NO se suben al repositorio.


-- =============================================================
-- 1) Limpieza para poder ejecutar el script varias veces
-- =============================================================

DROP USER IF EXISTS 'app_prestamos'@'localhost';
DROP USER IF EXISTS 'reportes_prestamos'@'localhost';
DROP ROLE IF EXISTS rol_app_web;
DROP ROLE IF EXISTS rol_consulta;


-- =============================================================
-- 2) Roles
-- Un rol es un paquete de privilegios que se le da a varios usuarios.
-- =============================================================

CREATE ROLE rol_app_web;
CREATE ROLE rol_consulta;


-- =============================================================
-- 3) Privilegios del rol de la aplicación web (rol_app_web)
-- Principio de mínimo privilegio: solo lo que la aplicación necesita.
-- =============================================================

-- Leer todas las tablas
GRANT SELECT ON db_inventario.* TO rol_app_web;

-- Altas y cambios en los catálogos y registros que se administran desde la app
GRANT INSERT, UPDATE ON db_inventario.departamento TO rol_app_web;
GRANT INSERT, UPDATE ON db_inventario.categoria    TO rol_app_web;
GRANT INSERT, UPDATE ON db_inventario.equipo       TO rol_app_web;
GRANT INSERT, UPDATE ON db_inventario.solicitante  TO rol_app_web;
GRANT INSERT, UPDATE ON db_inventario.usuario      TO rol_app_web;

-- Los catálogos sí permiten borrar (la llave foránea impide borrar los que están en uso)
GRANT DELETE ON db_inventario.departamento TO rol_app_web;
GRANT DELETE ON db_inventario.categoria    TO rol_app_web;

-- Los préstamos NO se escriben directamente: la app solo puede llamar a los
-- procedimientos, que hacen la transacción y las validaciones.
-- Por eso no se da INSERT ni UPDATE ni DELETE sobre la tabla prestamo.
GRANT EXECUTE ON PROCEDURE db_inventario.sp_registrar_prestamo   TO rol_app_web;
GRANT EXECUTE ON PROCEDURE db_inventario.sp_registrar_devolucion TO rol_app_web;
GRANT EXECUTE ON FUNCTION  db_inventario.fn_dias_retraso         TO rol_app_web;


-- =============================================================
-- 4) Privilegios del rol de consulta (rol_consulta)
-- Solo lectura, para sacar reportes sin poder cambiar nada.
-- Las contraseñas de los usuarios del sistema (password_hash) no se
-- pueden leer con este rol: se excluye la tabla usuario.
-- =============================================================

GRANT SELECT ON db_inventario.departamento TO rol_consulta;
GRANT SELECT ON db_inventario.categoria    TO rol_consulta;
GRANT SELECT ON db_inventario.equipo       TO rol_consulta;
GRANT SELECT ON db_inventario.solicitante  TO rol_consulta;
GRANT SELECT ON db_inventario.prestamo     TO rol_consulta;
GRANT EXECUTE ON FUNCTION db_inventario.fn_dias_retraso TO rol_consulta;


-- =============================================================
-- 5) Usuarios
-- 'localhost' significa que solo pueden conectarse desde el mismo servidor
-- (PHP y MariaDB están en la misma máquina).
-- =============================================================

CREATE USER 'app_prestamos'@'localhost'      IDENTIFIED BY 'CambiaEstaClave_App1';
CREATE USER 'reportes_prestamos'@'localhost' IDENTIFIED BY 'CambiaEstaClave_Rep1';

-- Cada usuario recibe su rol y lo tiene activo por defecto al conectarse
GRANT rol_app_web  TO 'app_prestamos'@'localhost';
GRANT rol_consulta TO 'reportes_prestamos'@'localhost';
SET DEFAULT ROLE rol_app_web  FOR 'app_prestamos'@'localhost';
SET DEFAULT ROLE rol_consulta FOR 'reportes_prestamos'@'localhost';


-- =============================================================
-- 6) Revisión y ejemplo de REVOKE
-- =============================================================

-- Ver lo que tiene cada usuario y cada rol
SHOW GRANTS FOR 'app_prestamos'@'localhost';
SHOW GRANTS FOR 'reportes_prestamos'@'localhost';
SHOW GRANTS FOR rol_app_web;
SHOW GRANTS FOR rol_consulta;

-- Ejemplo (no se ejecuta): quitar un privilegio a un rol
-- REVOKE DELETE ON db_inventario.categoria FROM rol_app_web;

-- Ejemplo (no se ejecuta): quitarle el acceso a un usuario sin borrarlo
-- REVOKE rol_app_web FROM 'app_prestamos'@'localhost';

-- Ejemplo (no se ejecuta): cambiar una contraseña
-- ALTER USER 'app_prestamos'@'localhost' IDENTIFIED BY 'OtraClaveNueva';

FLUSH PRIVILEGES;
