<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();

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

encabezado('Inicio', 'inicio', 'General');
?>

<div class="encabezado aparecer">
    <div>
        <h1>Hola, <?= h($nombre) ?></h1>
        <p>Resumen del día · <span data-fecha-hoy></span></p>
    </div>
    <?php if (es_admin()): ?>
        <a href="prestamos.php#ventanaPrestamo" class="btn btn-primario"><span class="icono i-mas"></span>Nuevo préstamo</a>
    <?php endif; ?>
</div>

<section class="resumen" aria-label="Resumen">
    <article class="tarjeta dato verde aparecer">
        <span class="dato-icono"><span class="icono i-caja"></span></span>
        <div>
            <p class="dato-numero" data-contar="<?= $porEstado['Disponible'] ?>"><?= $porEstado['Disponible'] ?></p>
            <p class="dato-texto">Equipos disponibles</p>
        </div>
    </article>
    <article class="tarjeta dato azul aparecer">
        <span class="dato-icono"><span class="icono i-prestamo"></span></span>
        <div>
            <p class="dato-numero" data-contar="<?= $prestamosActivos ?>"><?= $prestamosActivos ?></p>
            <p class="dato-texto">Préstamos activos</p>
        </div>
    </article>
    <article class="tarjeta dato rojo aparecer">
        <span class="dato-icono"><span class="icono i-alerta"></span></span>
        <div>
            <p class="dato-numero" data-contar="<?= $prestamosVencidos ?>"><?= $prestamosVencidos ?></p>
            <p class="dato-texto">Préstamos vencidos</p>
        </div>
    </article>
    <article class="tarjeta dato ambar aparecer">
        <span class="dato-icono"><span class="icono i-herramienta"></span></span>
        <div>
            <p class="dato-numero" data-contar="<?= $porEstado['Mantenimiento'] ?>"><?= $porEstado['Mantenimiento'] ?></p>
            <p class="dato-texto">En mantenimiento</p>
        </div>
    </article>
</section>

<div class="dos-columnas">

    <section class="tarjeta aparecer">
        <div class="tarjeta-cabeza">
            <div>
                <h2>Requieren atención</h2>
                <p>Préstamos vencidos o que vencen hoy</p>
            </div>
            <a href="prestamos.php" class="btn btn-secundario btn-chico">Ver todos</a>
        </div>
        <div class="tabla-caja">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Equipo</th>
                        <th>Solicitante</th>
                        <th>Debía volver</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($atencion as $p): ?>
                        <tr>
                            <td data-titulo="Equipo"><span class="celda-principal"><?= h($p['descripcion']) ?></span><span class="celda-sub codigo"><?= h($p['num_inventario']) ?></span></td>
                            <td data-titulo="Solicitante"><?= h($p['solicitante']) ?><span class="celda-sub"><?= h($p['departamento']) ?></span></td>
                            <td data-titulo="Debía volver"><?= fecha($p['fecha_devolucion_prevista']) ?></td>
                            <td data-titulo="Estado">
                                <?php if ($p['dias_atraso'] > 0): ?>
                                    <span class="etiqueta rojo"><?= $p['dias_atraso'] ?> <?= $p['dias_atraso'] == 1 ? 'día' : 'días' ?> de atraso</span>
                                <?php else: ?>
                                    <span class="etiqueta ambar">Vence hoy</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$atencion): ?>
                        <tr class="sin-resultados"><td colspan="4">Todo en orden, no hay préstamos vencidos</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="columna">
        <section class="tarjeta aparecer">
            <div class="tarjeta-cabeza">
                <div>
                    <h2>Inventario</h2>
                    <p><?= $totalEquipos ?> equipos registrados</p>
                </div>
            </div>
            <div class="tarjeta-cuerpo">
                <div class="barra-uso" role="img"
                     aria-label="<?= $porEstado['Disponible'] ?> disponibles, <?= $porEstado['Prestado'] ?> prestados, <?= $porEstado['Mantenimiento'] ?> en mantenimiento y <?= $porEstado['Baja'] ?> de baja">
                    <span data-ancho="<?= porcentaje($porEstado['Disponible'], $totalEquipos) ?>" style="background: var(--verde)"></span>
                    <span data-ancho="<?= porcentaje($porEstado['Prestado'], $totalEquipos) ?>" style="background: var(--azul)"></span>
                    <span data-ancho="<?= porcentaje($porEstado['Mantenimiento'], $totalEquipos) ?>" style="background: var(--ambar)"></span>
                    <span data-ancho="<?= porcentaje($porEstado['Baja'], $totalEquipos) ?>" style="background: var(--gris)"></span>
                </div>
                <div class="leyenda">
                    <div><span class="punto" style="background: var(--verde)"></span>Disponibles<b><?= $porEstado['Disponible'] ?></b></div>
                    <div><span class="punto" style="background: var(--azul)"></span>Prestados<b><?= $porEstado['Prestado'] ?></b></div>
                    <div><span class="punto" style="background: var(--ambar)"></span>Mantenimiento<b><?= $porEstado['Mantenimiento'] ?></b></div>
                    <div><span class="punto" style="background: var(--gris)"></span>Baja<b><?= $porEstado['Baja'] ?></b></div>
                </div>
            </div>
        </section>

        <section class="tarjeta aparecer">
            <div class="tarjeta-cabeza">
                <h2>Actividad reciente</h2>
            </div>
            <div class="tarjeta-cuerpo">
                <ul class="actividad">
                    <?php foreach ($actividad as $a): ?>
                        <li>
                            <?php if ($a['tipo'] === 'prestamo'): ?>
                                <span class="dato-icono azul"><span class="icono chico i-prestamo"></span></span>
                                <div>
                                    <p><?= h($a['num_inventario']) ?> prestado a <?= h($a['persona']) ?></p>
                                    <small><?= fecha($a['fecha']) ?>, <?= hora($a['fecha']) ?> · <?= h($a['encargado']) ?></small>
                                </div>
                            <?php else: ?>
                                <span class="dato-icono <?= $a['condicion'] === 'Dañado' ? 'rojo' : 'verde' ?>"><span class="icono chico i-devolver"></span></span>
                                <div>
                                    <p><?= h($a['num_inventario']) ?> devuelto en condición <?= h($a['condicion']) ?></p>
                                    <small><?= fecha($a['fecha']) ?>, <?= hora($a['fecha']) ?> · Recibió <?= h($a['encargado']) ?></small>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$actividad): ?>
                        <li><p>Todavía no hay movimientos</p></li>
                    <?php endif; ?>
                </ul>
            </div>
        </section>
    </div>
</div>

<?php pie(); ?>
