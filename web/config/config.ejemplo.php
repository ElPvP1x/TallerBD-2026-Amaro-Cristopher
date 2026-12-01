<?php
// Copia este archivo como config.php y pon los datos de tu servidor.
// config.php NO se sube a GitHub (está en .gitignore) porque lleva la contraseña de la base.

define('BD_HOST', 'localhost');
define('BD_PUERTO', 3306);
define('BD_NOMBRE', 'prestamos_equipo');
define('BD_USUARIO', 'root');
define('BD_CLAVE', '');

// Zona horaria para que las fechas de PHP coincidan con las de la base
date_default_timezone_set('America/Mexico_City');
