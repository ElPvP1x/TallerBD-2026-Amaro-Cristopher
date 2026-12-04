<?php
// Inicio: todo lo de esta página está en paginas/inicio/
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/plantilla.php';

requiere_login();

require __DIR__ . '/paginas/inicio/consultas.php';  // los datos que se muestran
require __DIR__ . '/paginas/inicio/vista.php';      // el HTML de la página
