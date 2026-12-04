-- =============================================================
-- Ejemplos de uso y de transacciones (se pueden ejecutar uno por uno)
-- =============================================================

-- 1) Función: días de retraso de todos los préstamos activos
-- SELECT p.id_prestamo, e.num_inventario, fn_dias_retraso(p.id_prestamo) AS dias_retraso
--   FROM prestamo p JOIN equipo e ON e.id_equipo = p.id_equipo
--  WHERE p.fecha_devolucion_real IS NULL;

-- 2) Procedimiento: prestar LAP-002 (id 2) y luego devolverlo
-- CALL sp_registrar_prestamo(2, 1, 1, CURDATE() + INTERVAL 3 DAY, 'Prueba', @id);
-- SELECT @id, estado FROM equipo WHERE id_equipo = 2;      -- Prestado
-- CALL sp_registrar_devolucion(@id, 1, 'Bueno', NULL, @estado);
-- SELECT @estado;                                          -- Disponible

-- 3) Transacción manual con ROLLBACK: nada se guarda
-- START TRANSACTION;
--   UPDATE equipo SET estado = 'Mantenimiento' WHERE id_equipo = 2;
--   SELECT estado FROM equipo WHERE id_equipo = 2;         -- Mantenimiento
-- ROLLBACK;
-- SELECT estado FROM equipo WHERE id_equipo = 2;           -- Disponible otra vez
