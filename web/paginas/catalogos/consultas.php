<?php
// Catálogos: los datos que se muestran en la página

/* =========================================================
   Consultas: cada catálogo con cuántos registros lo usan
   (LEFT JOIN + GROUP BY para que también salgan los que tienen 0)
   ========================================================= */

$departamentos = consulta(
    'SELECT d.id_departamento, d.nombre, COUNT(s.id_solicitante) AS total
     FROM departamento d
     LEFT JOIN solicitante s ON s.id_departamento = d.id_departamento
     GROUP BY d.id_departamento, d.nombre
     ORDER BY d.nombre'
)->fetchAll();

$categorias = consulta(
    'SELECT c.id_categoria, c.nombre, c.descripcion, COUNT(e.id_equipo) AS total
     FROM categoria c
     LEFT JOIN equipo e ON e.id_categoria = c.id_categoria
     GROUP BY c.id_categoria, c.nombre, c.descripcion
     ORDER BY c.nombre'
)->fetchAll();
