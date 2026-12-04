<?php
// Inicio de sesión: todo lo de esta página está en paginas/login/
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/recursos.php';

// Si ya inició sesión, no tiene caso volver a mostrar el login
if (usuario_actual()) {
    redirigir('index.php');
}

$error = null;
$username = '';

require __DIR__ . '/paginas/login/acciones.php';  // lo que pasa al mandar el formulario (POST)
require __DIR__ . '/paginas/login/vista.php';      // el HTML de la página
