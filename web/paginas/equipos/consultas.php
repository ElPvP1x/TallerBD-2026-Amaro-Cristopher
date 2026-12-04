<?php
// Equipos: los datos que se muestran en la página

/* =========================================================
   Consultas para mostrar la página
   ========================================================= */

$equipos = consulta(
    'SELECT e.*, c.nombre AS categoria
     FROM equipo e
     JOIN categoria c ON c.id_categoria = e.id_categoria
     ORDER BY e.num_inventario'
)->fetchAll();

$categorias = consulta('SELECT id_categoria, nombre FROM categoria ORDER BY nombre')->fetchAll();
