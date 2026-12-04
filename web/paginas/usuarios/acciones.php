<?php
// Usuarios: lo que pasa cuando se manda un formulario (POST)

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
    $password = $_POST['password'] ?? '';
    $rol = ($_POST['rol'] ?? '') === 'Administrador' ? 'Administrador' : 'Consulta';
    $activo = ($_POST['activo'] ?? '1') === '0' ? 0 : 1;

    try {
        $nombre = validar_texto(texto('nombre_completo'), 'nombre', 120, 'El nombre completo', true);
        $username = validar_texto(mb_strtolower(texto('username') ?? ''), 'usuario', 40, 'El usuario', true, 4);
        // bcrypt solo lee los primeros 72 bytes de la contraseña, por eso se limita
        if (($accion === 'crear' || $password !== '') && (mb_strlen($password) < 8 || strlen($password) > 72)) {
            throw new RuntimeException('La contraseña debe tener de 8 a 72 caracteres');
        }
    } catch (RuntimeException $e) {
        avisar($e->getMessage(), 'error');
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
