<?php
// Catálogos: el HTML de la página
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
                    <input type="text" name="nombre" required maxlength="100" placeholder="Nombre del departamento" data-filtro="catalogo"
                           pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9][A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 .&amp;\/\-]*"
                           aria-label="Nombre del nuevo departamento" data-error="Escribe el nombre solo con letras, números y . &amp; / -">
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
                    <input type="text" name="nombre" required maxlength="60" placeholder="Nombre de la categoría" data-filtro="catalogo"
                           pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9][A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 .&amp;\/\-]*"
                           aria-label="Nombre de la nueva categoría" data-error="Escribe el nombre solo con letras, números y . &amp; / -">
                    <span class="error"></span>
                    <input type="text" name="descripcion" maxlength="255" data-filtro="notas" placeholder="Descripción (opcional)" aria-label="Descripción de la categoría">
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
