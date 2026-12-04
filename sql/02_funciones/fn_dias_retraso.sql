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
