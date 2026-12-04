<?php
// Inicio de sesión: lo que pasa cuando se manda el formulario (POST)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();

    // Se recortan los largos (la columna es de 40 y bcrypt solo lee 72 bytes) para no procesar textos enormes
    $username = mb_substr(trim($_POST['username'] ?? ''), 0, 40);
    $password = substr($_POST['password'] ?? '', 0, 72);

    // Consulta preparada: el ? se reemplaza por el usuario sin que pueda alterar el SQL
    $usuario = consulta(
        'SELECT id_usuario, nombre_completo, username, password_hash, rol, activo
         FROM usuario WHERE username = ?',
        [$username]
    )->fetch();

    // password_verify compara la contraseña escrita con el hash guardado
    if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
        $error = 'Usuario o contraseña incorrectos';
    } elseif (!$usuario['activo']) {
        $error = 'Tu usuario está desactivado, habla con un administrador';
    } else {
        // Nuevo id de sesión al entrar, para que nadie pueda reutilizar uno anterior
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'       => (int) $usuario['id_usuario'],
            'nombre'   => $usuario['nombre_completo'],
            'username' => $usuario['username'],
            'rol'      => $usuario['rol'],
        ];
        redirigir('index.php');
    }
}
