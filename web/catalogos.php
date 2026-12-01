<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();


/* =========================================================
   Acciones (POST): agregar y eliminar departamentos y categorías
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';

    try {
        switch ($accion) {
            case 'crear_departamento':
                $nombre = texto('nombre');
                if (!$nombre) throw new RuntimeException('Escribe el nombre del departamento');
                consulta('INSERT INTO departamento (nombre) VALUES (?)', [$nombre]);
                avisar('Departamento ' . $nombre . ' agregado');
                break;

            case 'eliminar_departamento':
                consulta('DELETE FROM departamento WHERE id_departamento = ?', [entero('id')]);
                avisar('Departamento eliminado');
                break;

            case 'crear_categoria':
                $nombre = texto('nombre');
                if (!$nombre) throw new RuntimeException('Escribe el nombre de la categoría');
                consulta('INSERT INTO categoria (nombre, descripcion) VALUES (?, ?)', [$nombre, texto('descripcion')]);
                avisar('Categoría ' . $nombre . ' agregada');
                break;

            case 'eliminar_categoria':
                consulta('DELETE FROM categoria WHERE id_categoria = ?', [entero('id')]);
                avisar('Categoría eliminada');
                break;
        }
    } catch (PDOException $e) {
        // PDOException va primero porque también es un tipo de RuntimeException
        $codigo = codigo_error($e);
        if ($codigo === 1062) {
            avisar('Ya existe uno con ese nombre', 'error');
        } elseif ($codigo === 1451) {
            // 1451: la llave foránea con ON DELETE RESTRICT no deja borrar si hay registros que dependen
            avisar('No se puede eliminar porque tiene registros que dependen de él', 'error');
        } else {
            avisar('No se pudo guardar el cambio', 'error');
        }
    } catch (RuntimeException $e) {
        avisar($e->getMessage(), 'error');
    }
    redirigir('catalogos.php');
}


/* =========================================================
   Consultas: cada catálogo con cuántos registros lo usan
   (LEFT JOIN + GROUP BY para que también salgan los que tienen 0)
   ========================================================= */

$departamentos = consulta(
    'SELECT d.id_departamento, d.nombre, COUNT(s.id_solicitante) AS total
     FROM departamento d
     LEFT JOIN solicitante s ON s.id_departamento = d.id_departamento
     GROUP BY d.id_departamento, d.nombre
     ORDER BY d.nombre'
)->fetchAll();

$categorias = consulta(
    'SELECT c.id_categoria, c.nombre, c.descripcion, COUNT(e.id_equipo) AS total
     FROM categoria c
     LEFT JOIN equipo e ON e.id_categoria = c.id_categoria
     GROUP BY c.id_categoria, c.nombre, c.descripcion
     ORDER BY c.nombre'
)->fetchAll();

encabezado('Catálogos', 'catalogos', 'Registros');

// Botón de eliminar: desactivado si el registro ya se usa (la base de datos tampoco lo dejaría)
function boton_eliminar(string $accion, int $id, string $nombre, int $total, string $queTiene): string
{
    if (!es_admin()) {
        return '';
    }
    if ($total > 0) {
        return '<button class="btn-icono" disabled title="No se puede eliminar porque tiene ' . $queTiene . ' registrados (ON DELETE RESTRICT)" aria-label="' . h($nombre) . ' no se puede eliminar"><span class="icono chico i-basura"></span></button>';
    }
    return '<form action="catalogos.php" method="post" style="display: inline">'
        . campo_csrf()
        . '<input type="hidden" name="accion" value="' . $accion . '">'
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="btn-icono peligro" data-confirmar="Se eliminará ' . h($nombre) . '." aria-label="Eliminar ' . h($nombre) . '"><span class="icono chico i-basura"></span></button>'
        . '</form>';
}
?>

<div class="encabezado aparecer">
    <div>
        <h1>Catálogos</h1>
        <p>Departamentos y categorías que se eligen en los demás formularios</p>
    </div>
</div>

<div class="dos-iguales">

    <!-- ===== Departamentos ===== -->
    <section class="tarjeta aparecer">
        <div class="tarjeta-cabeza">
            <div>
                <h2>Departamentos</h2>
                <p>Áreas a las que pertenecen los solicitantes</p>
            </div>
        </div>

        <?php if (es_admin()): ?>
            <form class="agregar-rapido" action="catalogos.php" method="post" data-validar>
                <?= campo_csrf() ?>
                <input type="hidden" name="accion" value="crear_departamento">
                <div class="campo">
                    <input type="text" name="nombre" required maxlength="100" placeholder="Nombre del departamento"
                           aria-label="Nombre del nuevo departamento" data-error="Escribe el nombre del departamento">
                    <span class="error"></span>
                </div>
                <button type="submit" class="btn btn-primario"><span class="icono i-mas"></span>Agregar</button>
            </form>
        <?php endif; ?>

        <div class="tabla-caja">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Solicitantes</th>
                        <th><span class="oculta">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departamentos as $d): ?>
                        <tr>
                            <td data-titulo="Nombre" class="celda-principal"><?= h($d['nombre']) ?></td>
                            <td data-titulo="Solicitantes"><?= $d['total'] ?></td>
                            <td class="acciones"><?= boton_eliminar('eliminar_departamento', $d['id_departamento'], $d['nombre'], $d['total'], 'solicitantes') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ===== Categorías ===== -->
    <section class="tarjeta aparecer">
        <div class="tarjeta-cabeza">
            <div>
                <h2>Categorías</h2>
                <p>Tipos de equipo del inventario</p>
            </div>
        </div>

        <?php if (es_admin()): ?>
            <form class="agregar-rapido" action="catalogos.php" method="post" data-validar>
                <?= campo_csrf() ?>
                <input type="hidden" name="accion" value="crear_categoria">
                <div class="campo">
                    <input type="text" name="nombre" required maxlength="60" placeholder="Nombre de la categoría"
                           aria-label="Nombre de la nueva categoría" data-error="Escribe el nombre de la categoría">
                    <span class="error"></span>
                    <input type="text" name="descripcion" maxlength="255" placeholder="Descripción (opcional)" aria-label="Descripción de la categoría">
                </div>
                <button type="submit" class="btn btn-primario"><span class="icono i-mas"></span>Agregar</button>
            </form>
        <?php endif; ?>

        <div class="tabla-caja">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Equipos</th>
                        <th><span class="oculta">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $c): ?>
                        <tr>
                            <td data-titulo="Nombre"><span class="celda-principal"><?= h($c['nombre']) ?></span><span class="celda-sub"><?= h($c['descripcion']) ?></span></td>
                            <td data-titulo="Equipos"><?= $c['total'] ?></td>
                            <td class="acciones"><?= boton_eliminar('eliminar_categoria', $c['id_categoria'], $c['nombre'], $c['total'], 'equipos') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php pie(); ?>
