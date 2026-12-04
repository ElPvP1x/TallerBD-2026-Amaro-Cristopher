<?php
// Equipos: todo lo de esta página está en paginas/equipos/
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();

require __DIR__ . '/paginas/equipos/acciones.php';   // lo que pasa al mandar un formulario (POST)
require __DIR__ . '/paginas/equipos/consultas.php';  // los datos que se muestran
require __DIR__ . '/paginas/equipos/vista.php';      // el HTML de la página
