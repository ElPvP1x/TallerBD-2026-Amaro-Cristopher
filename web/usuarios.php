<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

// Toda la página es solo para administradores
requiere_admin();

$yo = usuario_actual()['id'];


/* =========================================================
   Acciones (POST): agregar, editar y desactivar
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';
    $id = entero('id_usuario');

    // ---------- Desactivar ----------
    if ($accion === 'desactivar') {
        if ($id === $yo) {
            avisar('No puedes desactivar tu propio usuario', 'error');
        } else {
            consulta('UPDATE usuario SET activo = 0 WHERE id_usuario = ?', [$id]);
            avisar('Usuario desactivado, ya no podrá entrar');
        }
        redirigir('usuarios.php');
    }

    // ---------- Agregar o editar ----------
    $nombre = texto('nombre_completo');
    $username = mb_strtolower(texto('username') ?? '');
    $password = $_POST['password'] ?? '';
    $rol = ($_POST['rol'] ?? '') === 'Administrador' ? 'Administrador' : 'Consulta';
    $activo = ($_POST['activo'] ?? '1') === '0' ? 0 : 1;

    if (!$nombre || !preg_match('/^[a-z0-9._]{4,40}$/', $username)) {
        avisar('Revisa el nombre y el usuario (4 a 40 caracteres: minúsculas, números, punto o guion bajo)', 'error');
        redirigir('usuarios.php');
    }
    if (($accion === 'crear' || $password !== '') && mb_strlen($password) < 8) {
        avisar('La contraseña debe tener al menos 8 caracteres', 'error');
        redirigir('usuarios.php');
    }
    // Un administrador no puede quitarse a sí mismo el rol ni desactivarse (se quedaría fuera)
    if ($accion === 'editar' && $id === $yo && ($rol !== 'Administrador' || !$activo)) {
        avisar('No puedes quitarte el rol de administrador ni desactivarte a ti mismo', 'error');
        redirigir('usuarios.php');
    }

    try {
        if ($accion === 'crear') {
            // La contraseña nunca se guarda tal cual: password_hash genera un hash con sal (bcrypt)
            consulta(
                'INSERT INTO usuario (nombre_completo, username, password_hash, rol, activo) VALUES (?, ?, ?, ?, ?)',
                [$nombre, $username, password_hash($password, PASSWORD_DEFAULT), $rol, $activo]
            );
            avisar('Usuario ' . $username . ' creado');
        } elseif ($accion === 'editar') {
            consulta(
                'UPDATE usuario SET nombre_completo = ?, username = ?, rol = ?, activo = ? WHERE id_usuario = ?',
                [$nombre, $username, $rol, $activo, $id]
            );
            // La contraseña solo se cambia si se escribió una nueva
            if ($password !== '') {
                consulta('UPDATE usuario SET password_hash = ? WHERE id_usuario = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
            }
            avisar('Usuario ' . $username . ' actualizado');
        }
    } catch (PDOException $e) {
        avisar(codigo_error($e) === 1062 ? 'El usuario ' . $username . ' ya existe' : 'No se pudo guardar el usuario', 'error');
    }
    redirigir('usuarios.php');
}


/* =========================================================
   Consulta para mostrar la página
   ========================================================= */

$usuarios = consulta(
    'SELECT id_usuario, nombre_completo, username, rol, activo, fecha_registro
     FROM usuario ORDER BY activo DESC, rol, nombre_completo'
)->fetchAll();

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
            <input type="search" placeholder="Buscar por nombre o usuario" data-tabla="tablaUsuarios" aria-label="Buscar usuarios">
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
                <input type="text" id="nombre_completo" name="nombre_completo" required maxlength="120" autocomplete="off"
                       data-error="Escribe el nombre completo">
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="username_nuevo">Usuario <span class="obligatorio">*</span></label>
                <input type="text" id="username_nuevo" name="username" required minlength="4" maxlength="40"
                       pattern="[a-z0-9._]+" autocomplete="off"
                       data-error="De 4 a 40 caracteres: minúsculas, números, punto o guion bajo">
                <span class="ayuda">Minúsculas y sin espacios, por ejemplo lmendez</span>
                <span class="error"></span>
            </div>

            <div class="campo">
                <label for="password_nuevo">Contraseña</label>
                <input type="password" id="password_nuevo" name="password" minlength="8" autocomplete="new-password"
                       data-error="Usa al menos 8 caracteres">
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
