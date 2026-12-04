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
