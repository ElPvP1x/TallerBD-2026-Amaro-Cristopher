<?php
// Usuarios: los datos que se muestran en la página

/* =========================================================
   Consulta para mostrar la página
   ========================================================= */

$usuarios = consulta(
    'SELECT id_usuario, nombre_completo, username, rol, activo, fecha_registro
     FROM usuario ORDER BY activo DESC, rol, nombre_completo'
)->fetchAll();
