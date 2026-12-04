<?php
// Préstamos: lo que pasa cuando se manda un formulario (POST)

/* =========================================================
   Acciones (POST): registrar préstamo y registrar devolución
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';
    $idUsuario = usuario_actual()['id'];

    // ---------- Nuevo préstamo ----------
    if ($accion === 'prestar') {
        $idEquipo = entero('id_equipo');
        $idSolicitante = entero('id_solicitante');
        $prevista = texto('fecha_devolucion_prevista');
        try {
            $observaciones = validar_texto(texto('observaciones'), 'notas', 500, 'Las observaciones');
        } catch (RuntimeException $e) {
            avisar($e->getMessage(), 'error');
            redirigir('prestamos.php');
        }

        // Validación en el servidor (aunque el navegador ya validó, aquí no se confía en nada)
        $fechaValida = $prevista && DateTime::createFromFormat('Y-m-d', $prevista) !== false;
        if (!$idEquipo || !$idSolicitante || !$fechaValida) {
            avisar('Faltan datos del préstamo', 'error');
            redirigir('prestamos.php');
        }
        if ($prevista < date('Y-m-d')) {
            avisar('La fecha de devolución no puede ser antes de hoy', 'error');
            redirigir('prestamos.php');
        }
        if ($prevista > date('Y-m-d', strtotime('+1 year'))) {
            avisar('El préstamo no puede durar más de un año', 'error');
            redirigir('prestamos.php');
        }

        // La transacción, las validaciones y el cambio de estado del equipo viven en la base de datos:
        // el procedimiento sp_registrar_prestamo y sus triggers (ver sql/base_datos.sql)
        try {
            consulta('CALL sp_registrar_prestamo(?, ?, ?, ?, ?, @id_prestamo)', [$idEquipo, $idSolicitante, $idUsuario, $prevista, $observaciones]);
            avisar('Préstamo registrado');
        } catch (PDOException $e) {
            avisar(mensaje_bd($e, 'No se pudo registrar el préstamo'), 'error');
        }
        redirigir('prestamos.php');
    }

    // ---------- Devolución ----------
    if ($accion === 'devolver') {
        $idPrestamo = entero('id_prestamo');
        $condicion = $_POST['condicion_devolucion'] ?? '';
        try {
            $observaciones = validar_texto(texto('observaciones'), 'notas', 500, 'Las observaciones');
        } catch (RuntimeException $e) {
            avisar($e->getMessage(), 'error');
            redirigir('prestamos.php');
        }

        if (!$idPrestamo || !in_array($condicion, ['Bueno', 'Regular', 'Dañado'], true)) {
            avisar('Elige la condición en que llega el equipo', 'error');
            redirigir('prestamos.php');
        }

        // sp_registrar_devolucion hace la transacción; su trigger deja el equipo Disponible
        // o en Mantenimiento si llegó dañado
        try {
            consulta('CALL sp_registrar_devolucion(?, ?, ?, ?, @estado_equipo)', [$idPrestamo, $idUsuario, $condicion, $observaciones]);
            $estado = consulta('SELECT @estado_equipo')->fetchColumn();
            avisar('Devolución registrada' . ($estado === 'Mantenimiento' ? ', el equipo pasó a mantenimiento' : ''));
        } catch (PDOException $e) {
            avisar(mensaje_bd($e, 'No se pudo registrar la devolución'), 'error');
        }
        redirigir('prestamos.php');
    }

    redirigir('prestamos.php');
}
