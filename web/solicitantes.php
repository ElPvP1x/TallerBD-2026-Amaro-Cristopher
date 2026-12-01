<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();


/* =========================================================
   Acciones (POST): agregar y editar
   (los solicitantes no se borran, se marcan como inactivos)
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';

    $numero = mb_strtoupper(texto('numero_institucional') ?? '');
    $nombre = texto('nombre');
    $apellidos = texto('apellidos');
    $idDepartamento = entero('id_departamento');
    $correo = texto('correo');
    $activo = ($_POST['activo'] ?? '1') === '0' ? 0 : 1;

    if ($numero === '' || !$nombre || !$apellidos || !$idDepartamento) {
        avisar('Revisa los campos obligatorios del solicitante', 'error');
        redirigir('solicitantes.php');
    }
    if ($correo !== null && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        avisar('El correo no es válido', 'error');
        redirigir('solicitantes.php');
    }

    try {
        if ($accion === 'crear') {
            consulta(
                'INSERT INTO solicitante (numero_institucional, nombre, apellidos, id_departamento, correo, activo)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$numero, $nombre, $apellidos, $idDepartamento, $correo, $activo]
            );
            avisar('Solicitante ' . $nombre . ' agregado');
        } elseif ($accion === 'editar') {
            consulta(
                'UPDATE solicitante
                 SET numero_institucional = ?, nombre = ?, apellidos = ?, id_departamento = ?, correo = ?, activo = ?
                 WHERE id_solicitante = ?',
                [$numero, $nombre, $apellidos, $idDepartamento, $correo, $activo, entero('id_solicitante')]
            );
            avisar('Solicitante ' . $nombre . ' actualizado');
        }
    } catch (PDOException $e) {
        avisar(codigo_error($e) === 1062 ? 'Ya existe un solicitante con el número ' . $numero : 'No se pudo guardar el solicitante', 'error');
    }
    redirigir('solicitantes.php');
}


/* =========================================================
   Consultas para mostrar la página
   ========================================================= */

// JOIN con departamento y LEFT JOIN con un resumen de sus préstamos activos
// (LEFT JOIN para que también salgan los que no tienen préstamos)
$solicitantes = consulta(
    'SELECT s.*, d.nombre AS departamento,
            COALESCE(p.activos, 0) AS activos,
            COALESCE(p.vencidos, 0) AS vencidos
     FROM solicitante s
     JOIN departamento d ON d.id_departamento = s.id_departamento
     LEFT JOIN (
         SELECT id_solicitante,
                COUNT(*) AS activos,
                SUM(fecha_devolucion_prevista < CURDATE()) AS vencidos
         FROM prestamo
         WHERE fecha_devolucion_real IS NULL
         GROUP BY id_solicitante
     ) p ON p.id_solicitante = s.id_solicitante
     ORDER BY s.activo DESC, s.nombre, s.apellidos'
)->fetchAll();

$departamentos = consulta('SELECT id_departamento, nombre FROM departamento ORDER BY nombre')->fetchAll();

encabezado('Solicitantes', 'solicitantes', 'Registros');
?>

<div class="encabezado aparecer">
    <div>
        <h1>Solicitantes</h1>
        <p>Personal y alumnos que pueden pedir equipo prestado</p>
    </div>
    <?php if (es_admin()): ?>
        <button class="btn btn-primario" data-abrir="ventanaSolicitante"><span class="icono i-mas"></span>Nuevo solicitante</button>
    <?php endif; ?>
</div>

<section class="tarjeta aparecer">
    <div class="herramientas">
        <label class="buscador">
            <span class="icono i-buscar"></span>
            <input type="search" placeholder="Buscar por nombre, número o departamento" data-tabla="tablaSolicitantes" aria-label="Buscar solicitantes">
        </label>
        <div class="chips" data-tabla="tablaSolicitantes">
            <button class="chip activo" data-filtro="todos" aria-pressed="true">Todos</button>
            <button class="chip" data-filtro="activo" aria-pressed="false">Activos</button>
            <button class="chip" data-filtro="inactivo" aria-pressed="false">Inactivos</button>
        </div>
    </div>

    <div class="tabla-caja">
        <table class="tabla" id="tablaSolicitantes">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Nombre</th>
                    <th>Departamento</th>
                    <th>Préstamos activos</th>
                    <th>Estado</th>
                    <th><span class="oculta">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($solicitantes as $s): ?>
                    <tr data-estado="<?= $s['activo'] ? 'activo' : 'inactivo' ?>" data-valores="<?= valores([
                        'accion'               => 'editar',
                        'id_solicitante'       => $s['id_solicitante'],
                        'numero_institucional' => $s['numero_institucional'],
                        'nombre'               => $s['nombre'],
                        'apellidos'            => $s['apellidos'],
                        'id_departamento'      => $s['id_departamento'],
                        'correo'               => $s['correo'],
                        'activo'               => $s['activo'],
                    ]) ?>">
                        <td data-titulo="Número" class="codigo"><?= h($s['numero_institucional']) ?></td>
                        <td data-titulo="Nombre"><span class="celda-principal"><?= h($s['nombre'] . ' ' . $s['apellidos']) ?></span><span class="celda-sub"><?= h($s['correo']) ?></span></td>
                        <td data-titulo="Departamento"><?= h($s['departamento']) ?></td>
                        <td data-titulo="Préstamos activos">
                            <?php if ($s['vencidos'] > 0): ?>
                                <span class="texto-rojo"><?= $s['activos'] ?> (<?= $s['vencidos'] ?> vencido<?= $s['vencidos'] > 1 ? 's' : '' ?>)</span>
                            <?php else: ?>
                                <?= $s['activos'] ?>
                            <?php endif; ?>
                        </td>
                        <td data-titulo="Estado"><?= $s['activo'] ? '<span class="etiqueta verde">Activo</span>' : '<span class="etiqueta gris">Inactivo</span>' ?></td>
                        <td class="acciones"><?php if (es_admin()): ?><button class="btn-icono" data-abrir="ventanaSolicitante" data-titulo="Editar solicitante" aria-label="Editar a <?= h($s['nombre']) ?>"><span class="icono chico i-editar"></span></button><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sin-resultados <?= $solicitantes ? 'oculta' : '' ?>">
                    <td colspan="6">No hay solicitantes que coincidan con la búsqueda</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="pie-tabla">Mostrando <b data-conteo="tablaSolicitantes"><?= count($solicitantes) ?></b> solicitantes</p>
</section>


<?php if (es_admin()): ?>
<!-- ===== Ventana: nuevo / editar solicitante ===== -->
<dialog class="ventana" id="ventanaSolicitante" aria-labelledby="tituloSolicitante">
    <form action="solicitantes.php" method="post" data-validar>
        <?= campo_csrf() ?>
        <input type="hidden" name="accion" value="crear">
        <input type="hidden" name="id_solicitante">

        <div class="ventana-cabeza">
            <div>
                <h2 id="tituloSolicitante" data-titulo-ventana>Nuevo solicitante</h2>
                <p>El número institucional no se puede repetir</p>
            </div>
            <button type="button" class="btn-icono" data-cerrar aria-label="Cerrar"><span class="icono i-cerrar"></span></button>
        </div>

        <div class="ventana-cuerpo formulario">
            <div class="campo">
                <label for="numero_institucional">Número institucional <span class="obligatorio">*</span></label>
                <input type="text" id="numero_institucional" name="numero_institucional" required maxlength="20"
                       placeholder="20231045 o EMP-0142" data-error="Escribe el número de control o de empleado">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="id_departamento">Departamento <span class="obligatorio">*</span></label>
                <select id="id_departamento" name="id_departamento" required data-error="Elige el departamento">
                    <option value="">Selecciona</option>
                    <?php foreach ($departamentos as $d): ?>
                        <option value="<?= $d['id_departamento'] ?>"><?= h($d['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="nombre">Nombre <span class="obligatorio">*</span></label>
                <input type="text" id="nombre" name="nombre" required maxlength="60" autocomplete="off" data-error="Escribe el nombre">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="apellidos">Apellidos <span class="obligatorio">*</span></label>
                <input type="text" id="apellidos" name="apellidos" required maxlength="80" autocomplete="off" data-error="Escribe los apellidos">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" maxlength="100" placeholder="nombre@institucion.edu.mx"
                       data-error="Escribe un correo válido, por ejemplo nombre@institucion.edu.mx">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="activo">Estado</label>
                <select id="activo" name="activo">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>
        </div>

        <div class="ventana-pie">
            <button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>
            <button type="submit" class="btn btn-primario"><span class="icono i-check"></span>Guardar</button>
        </div>
    </form>
</dialog>
<?php endif; ?>

<?php pie(); ?>
