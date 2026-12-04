<?php
// Equipos: el HTML de la página
encabezado('Equipos', 'equipos', 'Registros');
?>

<div class="encabezado aparecer">
    <div>
        <h1>Equipos</h1>
        <p>Inventario de equipo bajo resguardo del departamento</p>
    </div>
    <?php if (es_admin()): ?>
        <button class="btn btn-primario" data-abrir="ventanaEquipo"><span class="icono i-mas"></span>Nuevo equipo</button>
    <?php endif; ?>
</div>

<section class="tarjeta aparecer">
    <div class="herramientas">
        <label class="buscador">
            <span class="icono i-buscar"></span>
            <input type="search" maxlength="60" data-filtro="buscar" placeholder="Buscar por inventario, marca o modelo" data-tabla="tablaEquipos" aria-label="Buscar equipos">
        </label>
        <div class="chips" data-tabla="tablaEquipos">
            <button class="chip activo" data-filtro="todos" aria-pressed="true">Todos</button>
            <button class="chip" data-filtro="disponible" aria-pressed="false">Disponibles</button>
            <button class="chip" data-filtro="prestado" aria-pressed="false">Prestados</button>
            <button class="chip" data-filtro="mantenimiento" aria-pressed="false">Mantenimiento</button>
            <button class="chip" data-filtro="baja" aria-pressed="false">Baja</button>
        </div>
    </div>

    <div class="tabla-caja">
        <table class="tabla" id="tablaEquipos">
            <thead>
                <tr>
                    <th>Inventario</th>
                    <th>Equipo</th>
                    <th>Categoría</th>
                    <th>Estado</th>
                    <th>Condición</th>
                    <th><span class="oculta">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipos as $e): ?>
                    <tr data-estado="<?= strtolower($e['estado']) ?>" data-valores="<?= valores([
                        'accion'         => 'editar',
                        'id_equipo'      => $e['id_equipo'],
                        'num_inventario' => $e['num_inventario'],
                        'descripcion'    => $e['descripcion'],
                        'id_categoria'   => $e['id_categoria'],
                        'marca'          => $e['marca'],
                        'modelo'         => $e['modelo'],
                        'estado'         => $e['estado'],
                        'condicion'      => $e['condicion'],
                        'observaciones'  => $e['observaciones'],
                    ]) ?>">
                        <td data-titulo="Inventario" class="codigo"><?= h($e['num_inventario']) ?></td>
                        <td data-titulo="Equipo">
                            <span class="celda-principal"><?= h($e['descripcion']) ?></span>
                            <span class="celda-sub"><?= h(implode(' · ', array_filter([$e['marca'], $e['modelo']]))) ?></span>
                        </td>
                        <td data-titulo="Categoría"><?= h($e['categoria']) ?></td>
                        <td data-titulo="Estado"><?= etiqueta_estado_equipo($e['estado']) ?></td>
                        <td data-titulo="Condición"><?= h($e['condicion']) ?></td>
                        <td class="acciones"><?php if (es_admin()): ?>
                            <button class="btn-icono" data-abrir="ventanaEquipo" data-titulo="Editar equipo" aria-label="Editar <?= h($e['num_inventario']) ?>"><span class="icono chico i-editar"></span></button>
                            <?php if (!in_array($e['estado'], ['Prestado', 'Baja'], true)): ?>
                                <form action="equipos.php" method="post" style="display: inline">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="accion" value="baja">
                                    <input type="hidden" name="id_equipo" value="<?= $e['id_equipo'] ?>">
                                    <button type="submit" class="btn-icono peligro" aria-label="Dar de baja <?= h($e['num_inventario']) ?>"
                                            data-confirmar="<?= h($e['num_inventario']) ?> quedará con estado Baja. No se borra, para conservar su historial de préstamos."><span class="icono chico i-basura"></span></button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sin-resultados <?= $equipos ? 'oculta' : '' ?>">
                    <td colspan="6">No hay equipos que coincidan con la búsqueda</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="pie-tabla">Mostrando <b data-conteo="tablaEquipos"><?= count($equipos) ?></b> equipos</p>
</section>


<?php if (es_admin()): ?>
<!-- ===== Ventana: nuevo / editar equipo ===== -->
<dialog class="ventana" id="ventanaEquipo" aria-labelledby="tituloEquipo">
    <form action="equipos.php" method="post" data-validar>
        <?= campo_csrf() ?>
        <!-- Al editar, JavaScript cambia accion a "editar" y llena id_equipo con data-valores -->
        <input type="hidden" name="accion" value="crear">
        <input type="hidden" name="id_equipo">

        <div class="ventana-cabeza">
            <div>
                <h2 id="tituloEquipo" data-titulo-ventana>Nuevo equipo</h2>
                <p>Los campos con <span class="obligatorio">*</span> son obligatorios</p>
            </div>
            <button type="button" class="btn-icono" data-cerrar aria-label="Cerrar"><span class="icono i-cerrar"></span></button>
        </div>

        <div class="ventana-cuerpo formulario">
            <div class="campo">
                <label for="num_inventario">Número de inventario <span class="obligatorio">*</span></label>
                <input type="text" id="num_inventario" name="num_inventario" required maxlength="30"
                       pattern="[A-Za-z0-9]+([.\-][A-Za-z0-9]+)*" data-filtro="clave" placeholder="LAP-006"
                       data-error="Solo letras, números, punto y guion, por ejemplo LAP-006">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="id_categoria">Categoría <span class="obligatorio">*</span></label>
                <select id="id_categoria" name="id_categoria" required data-error="Elige una categoría">
                    <option value="">Selecciona</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id_categoria'] ?>"><?= h($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="error"></span>
            </div>

            <div class="campo completo">
                <label for="descripcion">Descripción <span class="obligatorio">*</span></label>
                <input type="text" id="descripcion" name="descripcion" required maxlength="150"
                       pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9][A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 .,&amp;()\/#+'\-]*" data-filtro="texto"
                       placeholder="Laptop Dell Latitude 5440" data-error="Escribe una descripción sin signos raros (se permiten . , &amp; ( ) / # + -)">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="marca">Marca</label>
                <input type="text" id="marca" name="marca" maxlength="50" data-filtro="texto"
                       pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9][A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 .,&amp;()\/#+'\-]*" data-error="La marca lleva letras y números, sin signos raros">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="modelo">Modelo</label>
                <input type="text" id="modelo" name="modelo" maxlength="50" data-filtro="texto"
                       pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9][A-Za-zÁÉÍÓÚÜÑáéíóúüñ0-9 .,&amp;()\/#+'\-]*" data-error="El modelo lleva letras y números, sin signos raros">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="estado">Estado <span class="obligatorio">*</span></label>
                <select id="estado" name="estado" required>
                    <option value="Disponible">Disponible</option>
                    <option value="Prestado" disabled>Prestado (lo cambia el préstamo)</option>
                    <option value="Mantenimiento">Mantenimiento</option>
                    <option value="Baja">Baja</option>
                </select>
            </div>

            <div class="campo">
                <span class="etiqueta-campo">Condición <span class="obligatorio">*</span></span>
                <div class="opciones" role="radiogroup" aria-label="Condición del equipo">
                    <label><input type="radio" name="condicion" value="Bueno" checked><span>Bueno</span></label>
                    <label><input type="radio" name="condicion" value="Regular"><span>Regular</span></label>
                    <label><input type="radio" name="condicion" value="Dañado"><span>Dañado</span></label>
                </div>
            </div>

            <div class="campo completo">
                <label for="obs_equipo">Observaciones</label>
                <textarea id="obs_equipo" name="observaciones" maxlength="500" data-filtro="notas" data-contador
                          placeholder="Accesorios, detalles físicos, etc."></textarea>
            </div>
        </div>

        <div class="ventana-pie">
            <button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>
            <button type="submit" class="btn btn-primario"><span class="icono i-check"></span>Guardar equipo</button>
        </div>
    </form>
</dialog>
<?php endif; ?>

<?php pie(); ?>
