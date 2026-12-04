<?php
// Sesión del usuario y permisos. Todas las páginas incluyen este archivo primero;
// él mismo carga el resto de las piezas comunes:
//   bd.php          conexión a MariaDB y consulta()
//   utilidades.php  h(), redirigir(), valores()
//   avisos.php      avisar() y tomar_aviso()
//   csrf.php        protección de los formularios
//   validacion.php  texto(), entero(), validar_texto()
//   formato.php     fecha(), hora(), iniciales()

require_once __DIR__ . '/bd.php';
require_once __DIR__ . '/utilidades.php';
require_once __DIR__ . '/avisos.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/validacion.php';
require_once __DIR__ . '/formato.php';

session_start([
    'cookie_httponly' => true,     // JavaScript no puede leer la cookie de sesión
    'cookie_samesite' => 'Lax',
]);


/* ---------- Usuario y permisos ---------- */

function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function es_admin(): bool
{
    return (usuario_actual()['rol'] ?? '') === 'Administrador';
}

// Si no hay sesión iniciada, manda al login
// En cada página se vuelve a leer el usuario de la base, así si un administrador
// lo desactiva o le cambia el rol, el cambio aplica de inmediato
function requiere_login(): void
{
    $usuario = usuario_actual();
    if (!$usuario) {
        redirigir('login.php');
    }

    $fila = consulta(
        'SELECT id_usuario, nombre_completo, rol FROM usuario WHERE id_usuario = ? AND activo = 1',
        [$usuario['id']]
    )->fetch();

    if (!$fila) {
        $_SESSION = [];
        session_destroy();
        redirigir('login.php');
    }

    $_SESSION['usuario']['nombre'] = $fila['nombre_completo'];
    $_SESSION['usuario']['rol'] = $fila['rol'];
}

// Solo los administradores pueden modificar registros
function requiere_admin(): void
{
    requiere_login();
    if (!es_admin()) {
        avisar('Tu usuario es de consulta, no puede modificar registros', 'error');
        redirigir('index.php');
    }
}
