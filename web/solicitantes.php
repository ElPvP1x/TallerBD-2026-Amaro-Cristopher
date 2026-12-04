<?php
// Solicitantes: todo lo de esta página está en paginas/solicitantes/
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();

require __DIR__ . '/paginas/solicitantes/acciones.php';   // lo que pasa al mandar un formulario (POST)
require __DIR__ . '/paginas/solicitantes/consultas.php';  // los datos que se muestran
require __DIR__ . '/paginas/solicitantes/vista.php';      // el HTML de la página
