DELIMITER $$

-- -------------------------------------------------------------
-- TRIGGER BEFORE INSERT en prestamo
-- Antes de guardar un préstamo activo comprueba que el equipo esté
-- Disponible y que el solicitante esté activo. Si no, cancela el
-- INSERT con un error (SQLSTATE 45000) y el mensaje se muestra en la app.
-- Así la regla se cumple aunque alguien inserte desde fuera de la app.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_antes_insertar$$
CREATE TRIGGER trg_prestamo_antes_insertar
BEFORE INSERT ON prestamo
FOR EACH ROW
BEGIN
    DECLARE v_estado VARCHAR(20) DEFAULT NULL;
    DECLARE v_activo TINYINT DEFAULT NULL;

    IF NEW.fecha_devolucion_real IS NULL THEN
        SELECT estado INTO v_estado FROM equipo WHERE id_equipo = NEW.id_equipo;
        IF v_estado IS NULL OR v_estado <> 'Disponible' THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ese equipo ya no está disponible';
        END IF;

        SELECT activo INTO v_activo FROM solicitante WHERE id_solicitante = NEW.id_solicitante;
        IF v_activo IS NULL OR v_activo = 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El solicitante no existe o está inactivo';
        END IF;
    END IF;
END$$

-- -------------------------------------------------------------
-- TRIGGER AFTER INSERT en prestamo
-- Cuando se registra un préstamo activo, el equipo pasa a Prestado.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_despues_insertar$$
CREATE TRIGGER trg_prestamo_despues_insertar
AFTER INSERT ON prestamo
FOR EACH ROW
BEGIN
    IF NEW.fecha_devolucion_real IS NULL THEN
        UPDATE equipo SET estado = 'Prestado' WHERE id_equipo = NEW.id_equipo;
    END IF;
END$$

-- -------------------------------------------------------------
-- TRIGGER AFTER UPDATE en prestamo
-- Cuando un préstamo pasa de activo a devuelto, actualiza el equipo:
--   condición Dañado  -> estado Mantenimiento (nadie lo presta así)
--   otra condición    -> estado Disponible
-- y le guarda la condición en que regresó.
-- -------------------------------------------------------------
DROP TRIGGER IF EXISTS trg_prestamo_despues_actualizar$$
CREATE TRIGGER trg_prestamo_despues_actualizar
AFTER UPDATE ON prestamo
FOR EACH ROW
BEGIN
    IF OLD.fecha_devolucion_real IS NULL AND NEW.fecha_devolucion_real IS NOT NULL THEN
        UPDATE equipo
           SET estado = IF(NEW.condicion_devolucion = 'Dañado', 'Mantenimiento', 'Disponible'),
               condicion = NEW.condicion_devolucion
         WHERE id_equipo = NEW.id_equipo;
    END IF;
END$$

DELIMITER ;
