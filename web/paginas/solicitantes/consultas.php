<?php
// Solicitantes: los datos que se muestran en la página

/* =========================================================
   Consultas para mostrar la página
   ========================================================= */

// JOIN con departamento y LEFT JOIN con un resumen de sus préstamos activos
// (LEFT JOIN para que también salgan los que no tienen préstamos)
$solicitantes = consulta(
    'SELECT s.*, d.nombre AS departamento,
            COALESCE(p.activos, 0) AS activos,
            COALESCE(p.vencidos, 0) AS vencidos
     FROM solicitante s
     JOIN departamento d ON d.id_departamento = s.id_departamento
     LEFT JOIN (
         SELECT id_solicitante,
                COUNT(*) AS activos,
                SUM(fecha_devolucion_prevista < CURDATE()) AS vencidos
         FROM prestamo
         WHERE fecha_devolucion_real IS NULL
         GROUP BY id_solicitante
     ) p ON p.id_solicitante = s.id_solicitante
     ORDER BY s.activo DESC, s.nombre, s.apellidos'
)->fetchAll();

$departamentos = consulta('SELECT id_departamento, nombre FROM departamento ORDER BY nombre')->fetchAll();
