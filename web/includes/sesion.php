<?php
// Sesión del usuario, permisos, protección CSRF, avisos y funciones de apoyo
// Todas las páginas incluyen este archivo primero

require_once __DIR__ . '/bd.php';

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


/* ---------- Protección CSRF ----------
   Cada formulario lleva un código secreto de la sesión. Si alguien intenta mandar
   un formulario desde otra página, no tiene ese código y se rechaza */

function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

function verificar_csrf(): void
{
    if (!hash_equals(token_csrf(), $_POST['csrf'] ?? '')) {
        avisar('La página expiró, intenta de nuevo', 'error');
        redirigir($_SERVER['PHP_SELF']);
    }
}


/* ---------- Avisos de una sola vez (se muestran después de redirigir) ---------- */

function avisar(string $texto, string $tipo = 'ok'): void
{
    $_SESSION['aviso'] = ['texto' => $texto, 'tipo' => $tipo];
}

function tomar_aviso(): ?array
{
    $aviso = $_SESSION['aviso'] ?? null;
    unset($_SESSION['aviso']);
    return $aviso;
}


/* ---------- Funciones de apoyo ---------- */

// Escapa texto antes de imprimirlo en HTML (evita que alguien meta código con un nombre)
function h(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function redirigir(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

// Lee un texto del formulario sin espacios de más; si viene vacío regresa null
function texto(string $campo): ?string
{
    $valor = trim($_POST[$campo] ?? '');
    return $valor === '' ? null : $valor;
}

// Lee un número entero del formulario; si no es válido regresa null
function entero(string $campo): ?int
{
    $valor = filter_var($_POST[$campo] ?? '', FILTER_VALIDATE_INT);
    return $valor === false ? null : $valor;
}

function fecha(?string $valor): string
{
    return $valor ? date('d/m/Y', strtotime($valor)) : '';
}

function hora(?string $valor): string
{
    return $valor ? date('H:i', strtotime($valor)) : '';
}

// Iniciales para el avatar: "Laura Méndez Ortega" -> "LM"
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    $letras = mb_substr($partes[0], 0, 1) . mb_substr($partes[1] ?? '', 0, 1);
    return mb_strtoupper($letras);
}

// Convierte una fila en JSON para data-valores (llena el formulario al editar)
function valores(array $datos): string
{
    return h(json_encode($datos, JSON_UNESCAPED_UNICODE));
}
