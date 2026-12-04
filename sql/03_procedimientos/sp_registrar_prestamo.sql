DELIMITER $$

-- -------------------------------------------------------------
-- PROCEDIMIENTO sp_registrar_prestamo
-- Registra un préstamo dentro de una transacción.
-- FOR UPDATE bloquea la fila del equipo, así dos encargados no pueden
-- prestar el mismo equipo al mismo tiempo. Si algo falla se hace
-- ROLLBACK y se devuelve el error. El cambio de estado del equipo
-- lo hace el trigger trg_prestamo_despues_insertar.
-- Uso: CALL sp_registrar_prestamo(2, 1, 1, CURDATE() + INTERVAL 3 DAY, 'Con cargador', @id);
--      SELECT @id;
-- -------------------------------------------------------------
DROP PROCEDURE IF EXISTS sp_registrar_prestamo$$
CREATE PROCEDURE sp_registrar_prestamo(
    IN  p_id_equipo      INT,
    IN  p_id_solicitante INT,
    IN  p_id_usuario     INT,
    IN  p_fecha_prevista DATE,
    IN  p_observaciones  TEXT,
    OUT p_id_prestamo    INT
)
BEGIN
    DECLARE v_estado VARCHAR(20) DEFAULT NULL;
    DECLARE v_usuario_activo TINYINT DEFAULT NULL;

    -- Si ocurre cualquier error SQL se deshace todo y se vuelve a lanzar
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT estado INTO v_estado FROM equipo WHERE id_equipo = p_id_equipo FOR UPDATE;
    IF v_estado IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El equipo no existe';
    END IF;
    IF v_estado <> 'Disponible' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ese equipo ya no está disponible';
    END IF;

    SELECT activo INTO v_usuario_activo FROM usuario WHERE id_usuario = p_id_usuario;
    IF v_usuario_activo IS NULL OR v_usuario_activo = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario que entrega no existe o está inactivo';
    END IF;

    IF p_fecha_prevista IS NULL OR p_fecha_prevista < CURDATE() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de devolución no puede ser antes de hoy';
    END IF;
    IF p_fecha_prevista > CURDATE() + INTERVAL 1 YEAR THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El préstamo no puede durar más de un año';
    END IF;

    -- El trigger revisa al solicitante y pone el equipo en Prestado
    INSERT INTO prestamo (id_equipo, id_solicitante, id_usuario_entrega, fecha_devolucion_prevista, observaciones)
    VALUES (p_id_equipo, p_id_solicitante, p_id_usuario, p_fecha_prevista, p_observaciones);

    SET p_id_prestamo = LAST_INSERT_ID();

    COMMIT;
END$$

DELIMITER ;
