<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();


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
        $observaciones = texto('observaciones');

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

        // Transacción: el INSERT del préstamo y el cambio de estado del equipo
        // se guardan juntos o no se guarda ninguno
        $bd = bd();
        try {
            $bd->beginTransaction();

            // FOR UPDATE bloquea la fila del equipo hasta terminar, así dos encargados
            // no pueden prestar el mismo equipo al mismo tiempo
            $equipo = consulta('SELECT num_inventario, estado FROM equipo WHERE id_equipo = ? FOR UPDATE', [$idEquipo])->fetch();
            if (!$equipo || $equipo['estado'] !== 'Disponible') {
                throw new RuntimeException('Ese equipo ya no está disponible');
            }

            $solicitanteActivo = consulta('SELECT activo FROM solicitante WHERE id_solicitante = ?', [$idSolicitante])->fetchColumn();
            if (!$solicitanteActivo) {
                throw new RuntimeException('El solicitante no existe o está inactivo');
            }

            consulta(
                'INSERT INTO prestamo (id_equipo, id_solicitante, id_usuario_entrega, fecha_devolucion_prevista, observaciones)
                 VALUES (?, ?, ?, ?, ?)',
                [$idEquipo, $idSolicitante, $idUsuario, $prevista, $observaciones]
            );

            consulta("UPDATE equipo SET estado = 'Prestado' WHERE id_equipo = ?", [$idEquipo]);

            $bd->commit();
            avisar('Préstamo de ' . $equipo['num_inventario'] . ' registrado');
        } catch (PDOException $e) {
            $bd->rollBack();
            // 1062: el UNIQUE de equipo_activo rechazó un segundo préstamo activo del mismo equipo
            avisar(codigo_error($e) === 1062 ? 'Ese equipo ya tiene un préstamo activo' : 'No se pudo registrar el préstamo', 'error');
        } catch (RuntimeException $e) {
            $bd->rollBack();
            avisar($e->getMessage(), 'error');
        }
        redirigir('prestamos.php');
    }

    // ---------- Devolución ----------
    if ($accion === 'devolver') {
        $idPrestamo = entero('id_prestamo');
        $condicion = $_POST['condicion_devolucion'] ?? '';
        $observaciones = texto('observaciones');

        if (!$idPrestamo || !in_array($condicion, ['Bueno', 'Regular', 'Dañado'], true)) {
            avisar('Elige la condición en que llega el equipo', 'error');
            redirigir('prestamos.php');
        }

        $bd = bd();
        try {
            $bd->beginTransaction();

            $prestamo = consulta(
                'SELECT p.id_equipo, p.fecha_devolucion_real, e.num_inventario
                 FROM prestamo p JOIN equipo e ON e.id_equipo = p.id_equipo
                 WHERE p.id_prestamo = ? FOR UPDATE',
                [$idPrestamo]
            )->fetch();

            if (!$prestamo || $prestamo['fecha_devolucion_real'] !== null) {
                throw new RuntimeException('Ese préstamo ya fue devuelto');
            }

            // Al poner fecha_devolucion_real, la columna equipo_activo se vuelve NULL
            // y el equipo queda libre para otro préstamo
            consulta(
                "UPDATE prestamo
                 SET fecha_devolucion_real = NOW(),
                     id_usuario_recibe = ?,
                     condicion_devolucion = ?,
                     observaciones = NULLIF(CONCAT_WS(' | ', observaciones, ?), '')
                 WHERE id_prestamo = ?",
                [$idUsuario, $condicion, $observaciones, $idPrestamo]
            );

            // Si llega dañado se manda a mantenimiento para que nadie lo preste así
            $nuevoEstado = $condicion === 'Dañado' ? 'Mantenimiento' : 'Disponible';
            consulta(
                'UPDATE equipo SET estado = ?, condicion = ? WHERE id_equipo = ?',
                [$nuevoEstado, $condicion, $prestamo['id_equipo']]
            );

            $bd->commit();
            avisar('Devolución de ' . $prestamo['num_inventario'] . ' registrada' . ($nuevoEstado === 'Mantenimiento' ? ', pasó a mantenimiento' : ''));
        } catch (PDOException $e) {
            $bd->rollBack();
            avisar('No se pudo registrar la devolución', 'error');
        } catch (RuntimeException $e) {
            $bd->rollBack();
            avisar($e->getMessage(), 'error');
        }
        redirigir('prestamos.php');
    }

    redirigir('prestamos.php');
}


/* =========================================================
   Consultas para mostrar la página
   ========================================================= */

// Todos los préstamos con sus datos relacionados (JOIN de 5 tablas)
// El estado se calcula en SQL comparando con la fecha de hoy
$prestamos = consulta(
    "SELECT p.id_prestamo, p.fecha_prestamo, p.fecha_devolucion_prevista, p.fecha_devolucion_real,
            p.condicion_devolucion,
            e.num_inventario, e.descripcion,
            s.nombre, s.apellidos,
            d.nombre AS departamento,
            ue.nombre_completo AS entrego,
            CASE
                WHEN p.fecha_devolucion_real IS NOT NULL THEN 'devuelto'
                WHEN p.fecha_devolucion_prevista < CURDATE() THEN 'vencido'
                WHEN p.fecha_devolucion_prevista = CURDATE() THEN 'hoy'
                ELSE 'activo'
            END AS situacion
     FROM prestamo p
     JOIN equipo e       ON e.id_equipo = p.id_equipo
     JOIN solicitante s  ON s.id_solicitante = p.id_solicitante
     JOIN departamento d ON d.id_departamento = s.id_departamento
     JOIN usuario ue     ON ue.id_usuario = p.id_usuario_entrega
     ORDER BY p.fecha_devolucion_real IS NOT NULL, p.fecha_prestamo DESC"
)->fetchAll();

// Para el formulario: solo equipos disponibles, agrupados por categoría
$disponibles = [];
foreach (consulta(
    "SELECT e.id_equipo, e.num_inventario, e.descripcion, c.nombre AS categoria
     FROM equipo e JOIN categoria c ON c.id_categoria = e.id_categoria
     WHERE e.estado = 'Disponible'
     ORDER BY c.nombre, e.num_inventario"
) as $fila) {
    $disponibles[$fila['categoria']][] = $fila;
}

$solicitantes = consulta(
    'SELECT id_solicitante, numero_institucional, nombre, apellidos
     FROM solicitante WHERE activo = 1 ORDER BY nombre, apellidos'
)->fetchAll();

$etiquetas = [
    'activo'   => '<span class="etiqueta azul">Activo</span>',
    'hoy'      => '<span class="etiqueta ambar">Vence hoy</span>',
    'vencido'  => '<span class="etiqueta rojo">Vencido</span>',
    'devuelto' => '<span class="etiqueta gris">Devuelto</span>',
];

encabezado('Préstamos', 'prestamos', 'General');
?>

<div class="encabezado aparecer">
    <div>
        <h1>Préstamos</h1>
        <p>Registra préstamos y devoluciones y consulta el historial</p>
    </div>
    <?php if (es_admin()): ?>
        <button class="btn btn-primario" data-abrir="ventanaPrestamo"><span class="icono i-mas"></span>Nuevo préstamo</button>
    <?php endif; ?>
</div>

<section class="tarjeta aparecer">
    <div class="herramientas">
        <label class="buscador">
            <span class="icono i-buscar"></span>
            <input type="search" placeholder="Buscar por equipo, folio o solicitante" data-tabla="tablaPrestamos" aria-label="Buscar préstamos">
        </label>
        <div class="chips" data-tabla="tablaPrestamos">
            <button class="chip activo" data-filtro="todos" aria-pressed="true">Todos</button>
            <button class="chip" data-filtro="activo" aria-pressed="false">Activos</button>
            <button class="chip" data-filtro="vencido" aria-pressed="false">Vencidos</button>
            <button class="chip" data-filtro="devuelto" aria-pressed="false">Devueltos</button>
        </div>
    </div>

    <div class="tabla-caja">
        <table class="tabla" id="tablaPrestamos">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Equipo</th>
                    <th>Solicitante</th>
                    <th>Prestado</th>
                    <th>Devolución</th>
                    <th>Estado</th>
                    <th><span class="oculta">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prestamos as $p):
                    $activo = $p['situacion'] !== 'devuelto';
                    // data-estado para los filtros: un préstamo vencido también cuenta como activo
                    $estadoFiltro = $activo ? 'activo' . ($p['situacion'] === 'vencido' ? ' vencido' : '') : 'devuelto';
                    $solicitante = $p['nombre'] . ' ' . $p['apellidos'];
                    ?>
                    <tr data-estado="<?= $estadoFiltro ?>"
                        <?php if ($activo): ?>data-valores="<?= valores([
                            'id_prestamo' => $p['id_prestamo'],
                            'equipo'      => $p['num_inventario'] . ' · ' . $p['descripcion'],
                            'solicitante' => $solicitante,
                        ]) ?>"<?php endif; ?>>
                        <td data-titulo="Folio" class="codigo">#<?= $p['id_prestamo'] ?></td>
                        <td data-titulo="Equipo"><span class="celda-principal"><?= h($p['descripcion']) ?></span><span class="celda-sub codigo"><?= h($p['num_inventario']) ?></span></td>
                        <td data-titulo="Solicitante"><?= h($solicitante) ?><span class="celda-sub"><?= h($p['departamento']) ?></span></td>
                        <td data-titulo="Prestado"><?= fecha($p['fecha_prestamo']) ?><span class="celda-sub"><?= hora($p['fecha_prestamo']) ?> · <?= h($p['entrego']) ?></span></td>
                        <?php if ($activo): ?>
                            <td data-titulo="Devolución">
                                <span class="<?= $p['situacion'] === 'vencido' ? 'texto-rojo' : '' ?>"><?= fecha($p['fecha_devolucion_prevista']) ?></span>
                                <span class="celda-sub">Prevista</span>
                            </td>
                        <?php else: ?>
                            <td data-titulo="Devolución"><?= fecha($p['fecha_devolucion_real']) ?><span class="celda-sub">Llegó <?= h($p['condicion_devolucion']) ?></span></td>
                        <?php endif; ?>
                        <td data-titulo="Estado"><?= $etiquetas[$p['situacion']] ?></td>
                        <td class="acciones"><?php if ($activo && es_admin()): ?><button class="btn btn-secundario btn-chico" data-abrir="ventanaDevolucion"><span class="icono chico i-devolver"></span>Devolver</button><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sin-resultados <?= $prestamos ? 'oculta' : '' ?>">
                    <td colspan="7">No hay préstamos que coincidan con la búsqueda</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="pie-tabla">Mostrando <b data-conteo="tablaPrestamos"><?= count($prestamos) ?></b> préstamos</p>
</section>


<?php if (es_admin()): ?>

<!-- ===== Ventana: nuevo préstamo ===== -->
<dialog class="ventana" id="ventanaPrestamo" aria-labelledby="tituloPrestamo">
    <form action="prestamos.php" method="post" data-validar>
        <?= campo_csrf() ?>
        <input type="hidden" name="accion" value="prestar">

        <div class="ventana-cabeza">
            <div>
                <h2 id="tituloPrestamo">Nuevo préstamo</h2>
                <p>La fecha y el encargado que entrega se guardan solos</p>
            </div>
            <button type="button" class="btn-icono" data-cerrar aria-label="Cerrar"><span class="icono i-cerrar"></span></button>
        </div>

        <div class="ventana-cuerpo formulario">
            <div class="campo completo">
                <label for="id_equipo">Equipo <span class="obligatorio">*</span></label>
                <select id="id_equipo" name="id_equipo" required data-error="Elige el equipo que se va a prestar">
                    <option value=""><?= $disponibles ? 'Selecciona un equipo disponible' : 'No hay equipos disponibles' ?></option>
                    <?php foreach ($disponibles as $categoria => $equipos): ?>
                        <optgroup label="<?= h($categoria) ?>">
                            <?php foreach ($equipos as $e): ?>
                                <option value="<?= $e['id_equipo'] ?>"><?= h($e['num_inventario'] . ' · ' . $e['descripcion']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
                <span class="error"></span>
            </div>

            <div class="campo completo">
                <label for="id_solicitante">Solicitante <span class="obligatorio">*</span></label>
                <select id="id_solicitante" name="id_solicitante" required data-error="Elige quién pide el equipo">
                    <option value="">Selecciona a la persona</option>
                    <?php foreach ($solicitantes as $s): ?>
                        <option value="<?= $s['id_solicitante'] ?>"><?= h($s['numero_institucional'] . ' · ' . $s['nombre'] . ' ' . $s['apellidos']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="fecha_devolucion_prevista">Devolución prevista <span class="obligatorio">*</span></label>
                <input type="date" id="fecha_devolucion_prevista" name="fecha_devolucion_prevista"
                       required data-desde-hoy data-error="Elige una fecha de hoy en adelante">
                <span class="error"></span>
            </div>

            <div class="campo">
                <span class="etiqueta-campo">Entrega</span>
                <input type="text" value="<?= h(usuario_actual()['nombre']) ?>" readonly aria-label="Encargado que entrega">
            </div>

            <div class="campo completo">
                <label for="obs_prestamo">Observaciones</label>
                <textarea id="obs_prestamo" name="observaciones" maxlength="500" placeholder="Por ejemplo: se entrega con cargador y funda"></textarea>
            </div>
        </div>

        <div class="ventana-pie">
            <button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>
            <button type="submit" class="btn btn-primario"><span class="icono i-check"></span>Registrar préstamo</button>
        </div>
    </form>
</dialog>


<!-- ===== Ventana: registrar devolución ===== -->
<dialog class="ventana" id="ventanaDevolucion" aria-labelledby="tituloDevolucion">
    <form action="prestamos.php" method="post" data-validar>
        <?= campo_csrf() ?>
        <input type="hidden" name="accion" value="devolver">
        <input type="hidden" name="id_prestamo">

        <div class="ventana-cabeza">
            <div>
                <h2 id="tituloDevolucion">Registrar devolución</h2>
                <p>Se guardan la fecha de hoy y quién recibe el equipo</p>
            </div>
            <button type="button" class="btn-icono" data-cerrar aria-label="Cerrar"><span class="icono i-cerrar"></span></button>
        </div>

        <div class="ventana-cuerpo formulario">
            <div class="campo completo">
                <label for="dev_equipo">Equipo</label>
                <input type="text" id="dev_equipo" name="equipo" readonly>
            </div>
            <div class="campo completo">
                <label for="dev_solicitante">Lo devuelve</label>
                <input type="text" id="dev_solicitante" name="solicitante" readonly>
            </div>

            <div class="campo completo">
                <span class="etiqueta-campo">¿En qué condición llega? <span class="obligatorio">*</span></span>
                <div class="opciones" role="radiogroup" aria-label="Condición de devolución">
                    <label><input type="radio" name="condicion_devolucion" value="Bueno" required data-error="Elige la condición del equipo"><span>Bueno</span></label>
                    <label><input type="radio" name="condicion_devolucion" value="Regular"><span>Regular</span></label>
                    <label><input type="radio" name="condicion_devolucion" value="Dañado"><span>Dañado</span></label>
                </div>
                <span class="ayuda">Si llega dañado, el equipo pasa a mantenimiento</span>
                <span class="error"></span>
            </div>

            <div class="campo completo">
                <label for="obs_devolucion">Observaciones</label>
                <textarea id="obs_devolucion" name="observaciones" maxlength="500" placeholder="Por ejemplo: la pantalla tiene un rayón"></textarea>
            </div>
        </div>

        <div class="ventana-pie">
            <button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>
            <button type="submit" class="btn btn-primario"><span class="icono i-check"></span>Registrar devolución</button>
        </div>
    </form>
</dialog>

<?php endif; ?>

<?php pie(); ?>
