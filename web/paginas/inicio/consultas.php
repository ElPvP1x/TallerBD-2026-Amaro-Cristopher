<?php
// Inicio: los datos que se muestran en la página

// ---------- Totales del inventario por estado ----------
$porEstado = ['Disponible' => 0, 'Prestado' => 0, 'Mantenimiento' => 0, 'Baja' => 0];
foreach (consulta('SELECT estado, COUNT(*) AS total FROM equipo GROUP BY estado') as $fila) {
    $porEstado[$fila['estado']] = (int) $fila['total'];
}
$totalEquipos = array_sum($porEstado);

$prestamosActivos = (int) consulta(
    'SELECT COUNT(*) FROM prestamo WHERE fecha_devolucion_real IS NULL'
)->fetchColumn();

$prestamosVencidos = (int) consulta(
    'SELECT COUNT(*) FROM prestamo
     WHERE fecha_devolucion_real IS NULL AND fecha_devolucion_prevista < CURDATE()'
)->fetchColumn();

// ---------- Préstamos vencidos o que vencen hoy (JOIN de 4 tablas) ----------
$atencion = consulta(
    "SELECT e.descripcion, e.num_inventario,
            CONCAT_WS(' ', s.nombre, s.apellidos) AS solicitante,
            d.nombre AS departamento,
            p.fecha_devolucion_prevista,
            DATEDIFF(CURDATE(), p.fecha_devolucion_prevista) AS dias_atraso
     FROM prestamo p
     JOIN equipo e       ON e.id_equipo = p.id_equipo
     JOIN solicitante s  ON s.id_solicitante = p.id_solicitante
     JOIN departamento d ON d.id_departamento = s.id_departamento
     WHERE p.fecha_devolucion_real IS NULL
       AND p.fecha_devolucion_prevista <= CURDATE()
     ORDER BY p.fecha_devolucion_prevista"
)->fetchAll();

// ---------- Últimos movimientos: préstamos y devoluciones juntos ----------
$actividad = consulta(
    "SELECT * FROM (
        SELECT p.fecha_prestamo AS fecha, 'prestamo' AS tipo, e.num_inventario,
               CONCAT_WS(' ', s.nombre, s.apellidos) AS persona,
               u.nombre_completo AS encargado, NULL AS condicion
        FROM prestamo p
        JOIN equipo e      ON e.id_equipo = p.id_equipo
        JOIN solicitante s ON s.id_solicitante = p.id_solicitante
        JOIN usuario u     ON u.id_usuario = p.id_usuario_entrega
        UNION ALL
        SELECT p.fecha_devolucion_real, 'devolucion', e.num_inventario,
               CONCAT_WS(' ', s.nombre, s.apellidos),
               u.nombre_completo, p.condicion_devolucion
        FROM prestamo p
        JOIN equipo e      ON e.id_equipo = p.id_equipo
        JOIN solicitante s ON s.id_solicitante = p.id_solicitante
        JOIN usuario u     ON u.id_usuario = p.id_usuario_recibe
        WHERE p.fecha_devolucion_real IS NOT NULL
     ) AS movimientos
     ORDER BY fecha DESC
     LIMIT 5"
)->fetchAll();

function porcentaje(int $cantidad, int $total): string
{
    return $total > 0 ? number_format($cantidad * 100 / $total, 1, '.', '') : '0';
}

$nombre = explode(' ', usuario_actual()['nombre'])[0];
