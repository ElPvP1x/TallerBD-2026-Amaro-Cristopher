<?php
// Préstamos: el HTML de la página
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
            <input type="search" maxlength="60" data-filtro="buscar" placeholder="Buscar por equipo, folio o solicitante" data-tabla="tablaPrestamos" aria-label="Buscar préstamos">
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
                       required data-desde-hoy data-hasta-un-anio data-error="Elige una fecha entre hoy y dentro de un año">
                <span class="error"></span>
            </div>

            <div class="campo">
                <span class="etiqueta-campo">Entrega</span>
                <input type="text" value="<?= h(usuario_actual()['nombre']) ?>" readonly aria-label="Encargado que entrega">
            </div>

            <div class="campo completo">
                <label for="obs_prestamo">Observaciones</label>
                <textarea id="obs_prestamo" name="observaciones" maxlength="500" data-filtro="notas" data-contador placeholder="Por ejemplo: se entrega con cargador y funda"></textarea>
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
                <textarea id="obs_devolucion" name="observaciones" maxlength="500" data-filtro="notas" data-contador placeholder="Por ejemplo: la pantalla tiene un rayón"></textarea>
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
