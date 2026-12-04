<?php
// Usuarios: todo lo de esta página está en paginas/usuarios/
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

// Toda la página es solo para administradores
requiere_admin();

$yo = usuario_actual()['id'];

require __DIR__ . '/paginas/usuarios/acciones.php';   // lo que pasa al mandar un formulario (POST)
require __DIR__ . '/paginas/usuarios/consultas.php';  // los datos que se muestran
require __DIR__ . '/paginas/usuarios/vista.php';      // el HTML de la página
