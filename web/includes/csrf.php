<?php
// Protección CSRF: cada formulario lleva un código secreto de la sesión.
// Si alguien intenta mandar un formulario desde otra página, no tiene ese código y se rechaza.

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
