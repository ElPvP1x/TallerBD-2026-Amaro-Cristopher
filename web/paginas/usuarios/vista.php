<?php
// Usuarios: el HTML de la página
encabezado('Usuarios', 'usuarios', 'Administración');
?>

<div class="encabezado aparecer">
    <div>
        <h1>Usuarios</h1>
        <p>Encargados que usan el sistema. Solo los administradores pueden modificar registros</p>
    </div>
    <button class="btn btn-primario" data-abrir="ventanaUsuario"><span class="icono i-mas"></span>Nuevo usuario</button>
</div>

<section class="tarjeta aparecer">
    <div class="herramientas">
        <label class="buscador">
            <span class="icono i-buscar"></span>
            <input type="search" maxlength="60" data-filtro="buscar" placeholder="Buscar por nombre o usuario" data-tabla="tablaUsuarios" aria-label="Buscar usuarios">
        </label>
        <div class="chips" data-tabla="tablaUsuarios">
            <button class="chip activo" data-filtro="todos" aria-pressed="true">Todos</button>
            <button class="chip" data-filtro="administrador" aria-pressed="false">Administradores</button>
            <button class="chip" data-filtro="consulta" aria-pressed="false">Consulta</button>
        </div>
    </div>

    <div class="tabla-caja">
        <table class="tabla" id="tablaUsuarios">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registro</th>
                    <th><span class="oculta">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <!-- data-valores no lleva la contraseña: al editar el campo queda vacío -->
                    <tr data-estado="<?= strtolower($u['rol']) ?>" data-valores="<?= valores([
                        'accion'          => 'editar',
                        'id_usuario'      => $u['id_usuario'],
                        'nombre_completo' => $u['nombre_completo'],
                        'username'        => $u['username'],
                        'rol'             => $u['rol'],
                        'activo'          => $u['activo'],
                    ]) ?>">
                        <td data-titulo="Usuario">
                            <div class="persona">
                                <span class="avatar"><?= h(iniciales($u['nombre_completo'])) ?></span>
                                <div>
                                    <span class="celda-principal"><?= h($u['nombre_completo']) ?><?= $u['id_usuario'] == $yo ? ' (tú)' : '' ?></span>
                                    <span class="celda-sub codigo"><?= h($u['username']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td data-titulo="Rol"><span class="etiqueta <?= $u['rol'] === 'Administrador' ? 'azul' : 'gris' ?>"><?= h($u['rol']) ?></span></td>
                        <td data-titulo="Estado"><?= $u['activo'] ? '<span class="etiqueta verde">Activo</span>' : '<span class="etiqueta gris">Inactivo</span>' ?></td>
                        <td data-titulo="Registro"><?= fecha($u['fecha_registro']) ?></td>
                        <td class="acciones">
                            <button class="btn-icono" data-abrir="ventanaUsuario" data-titulo="Editar usuario" aria-label="Editar a <?= h($u['username']) ?>"><span class="icono chico i-editar"></span></button>
                            <?php if ($u['activo'] && $u['id_usuario'] != $yo): ?>
                                <form action="usuarios.php" method="post" style="display: inline">
                                    <?= campo_csrf() ?>
                                    <input type="hidden" name="accion" value="desactivar">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                                    <button type="submit" class="btn-icono peligro" aria-label="Desactivar a <?= h($u['username']) ?>"
                                            data-confirmar="<?= h($u['username']) ?> ya no podrá entrar al sistema. Sus préstamos registrados se conservan."><span class="icono chico i-basura"></span></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr class="sin-resultados oculta">
                    <td colspan="5">No hay usuarios que coincidan con la búsqueda</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="pie-tabla">Mostrando <b data-conteo="tablaUsuarios"><?= count($usuarios) ?></b> usuarios</p>
</section>


<!-- ===== Ventana: nuevo / editar usuario ===== -->
<dialog class="ventana" id="ventanaUsuario" aria-labelledby="tituloUsuario">
    <form action="usuarios.php" method="post" data-validar>
        <?= campo_csrf() ?>
        <input type="hidden" name="accion" value="crear">
        <input type="hidden" name="id_usuario">

        <div class="ventana-cabeza">
            <div>
                <h2 id="tituloUsuario" data-titulo-ventana>Nuevo usuario</h2>
                <p>La contraseña se guarda cifrada (hash), nunca en texto normal</p>
            </div>
            <button type="button" class="btn-icono" data-cerrar aria-label="Cerrar"><span class="icono i-cerrar"></span></button>
        </div>

        <div class="ventana-cuerpo formulario">
            <div class="campo completo">
                <label for="nombre_completo">Nombre completo <span class="obligatorio">*</span></label>
                <input type="text" id="nombre_completo" name="nombre_completo" required maxlength="120" autocomplete="off" data-filtro="nombre"
                       pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ .'\-]*"
                       data-error="Escribe el nombre completo solo con letras">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="username_nuevo">Usuario <span class="obligatorio">*</span></label>
                <input type="text" id="username_nuevo" name="username" required minlength="4" maxlength="40"
                       pattern="[a-z0-9._]+" data-filtro="usuario" autocomplete="off"
                       data-error="De 4 a 40 caracteres: minúsculas, números, punto o guion bajo">
                <span class="ayuda">Minúsculas y sin espacios, por ejemplo lmendez</span>
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="password_nuevo">Contraseña</label>
                <input type="password" id="password_nuevo" name="password" minlength="8" maxlength="72" autocomplete="new-password"
                       data-error="Usa de 8 a 72 caracteres">
                <span class="ayuda">Obligatoria al crear. Al editar, déjala vacía para no cambiarla</span>
                <span class="error"></span>
            </div>

            <div class="campo">
                <span class="etiqueta-campo">Rol <span class="obligatorio">*</span></span>
                <div class="opciones" role="radiogroup" aria-label="Rol del usuario">
                    <label><input type="radio" name="rol" value="Administrador"><span>Administrador</span></label>
                    <label><input type="radio" name="rol" value="Consulta" checked><span>Consulta</span></label>
                </div>
            </div>

            <div class="campo">
                <label for="activo_usuario">Estado</label>
                <select id="activo_usuario" name="activo">
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>
        </div>

        <div class="ventana-pie">
            <button type="button" class="btn btn-secundario" data-cerrar>Cancelar</button>
            <button type="submit" class="btn btn-primario"><span class="icono i-check"></span>Guardar usuario</button>
        </div>
    </form>
</dialog>

<?php pie(); ?>
