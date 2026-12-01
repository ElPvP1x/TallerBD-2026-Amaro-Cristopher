<?php
require_once __DIR__ . '/includes/sesion.php';

// Si ya inició sesión, no tiene caso volver a mostrar el login
if (usuario_actual()) {
    redirigir('index.php');
}

$error = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Préstamos de equipo</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 32 32%27%3E%3Crect width=%2732%27 height=%2732%27 rx=%278%27 fill=%27%234338ca%27/%3E%3Crect x=%278%27 y=%279%27 width=%2716%27 height=%2710%27 rx=%271.5%27 fill=%27none%27 stroke=%27white%27 stroke-width=%272%27/%3E%3Cpath d=%27M6 23h20%27 stroke=%27white%27 stroke-width=%272%27 stroke-linecap=%27round%27/%3E%3C/svg%3E">
    <link rel="stylesheet" href="css/estilos.css">
    <script>try { if (localStorage.getItem('tema') === 'oscuro') document.documentElement.dataset.tema = 'oscuro'; } catch (e) {}</script>
</head>
<body>
    <div class="login">

        <!-- Lado izquierdo: presentación del sistema -->
        <section class="login-arte">
            <div class="marca">
                <span class="marca-logo"><span class="icono i-equipo"></span></span>
                <div>
                    <p class="marca-titulo">Préstamos de equipo</p>
                    <p class="marca-sub">Soporte y Servicios Tecnológicos</p>
                </div>
            </div>

            <div>
                <h1>Sabe siempre dónde está cada equipo</h1>
                <p>Registra préstamos y devoluciones, consulta qué está disponible y entérate a tiempo de los préstamos vencidos.</p>
                <div class="login-puntos">
                    <span><span class="icono chico i-check"></span>Un préstamo activo por equipo</span>
                    <span><span class="icono chico i-check"></span>Historial completo</span>
                    <span><span class="icono chico i-check"></span>Avisos de vencimiento</span>
                </div>
            </div>

            <p class="login-pie">Taller de Base de Datos 2026</p>
        </section>

        <!-- Lado derecho: formulario -->
        <section class="login-forma">
            <div class="login-caja aparecer">
                <h2>Iniciar sesión</h2>
                <p>Entra con tu usuario de encargado</p>

                <form action="login.php" method="post" data-validar>
                    <?= campo_csrf() ?>

                    <?php if ($error): ?>
                        <div class="alerta" role="alert"><span class="icono i-alerta"></span><?= h($error) ?></div>
                    <?php endif; ?>

                    <div class="campo">
                        <label for="username">Usuario</label>
                        <div class="con-icono">
                            <span class="icono i-usuario"></span>
                            <input type="text" id="username" name="username" autocomplete="username" value="<?= h($username) ?>"
                                   required maxlength="40" data-error="Escribe tu usuario" <?= $username === '' ? 'autofocus' : '' ?>>
                        </div>
                        <span class="error"></span>
                    </div>

                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <div class="con-icono">
                            <span class="icono i-candado"></span>
                            <input type="password" id="password" name="password" autocomplete="current-password"
                                   required data-error="Escribe tu contraseña" <?= $username !== '' ? 'autofocus' : '' ?>>
                        </div>
                        <span class="error"></span>
                    </div>

                    <button type="submit" class="btn btn-primario">Entrar</button>
                </form>

                <p class="login-nota">¿Olvidaste tu contraseña? Pídele a un administrador que la restablezca</p>
            </div>
        </section>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
