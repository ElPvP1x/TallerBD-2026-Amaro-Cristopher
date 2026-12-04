<?php
// Préstamos: los datos que se muestran en la página

/* =========================================================
   Consultas para mostrar la página
   ========================================================= */

// Todos los préstamos con sus datos relacionados (JOIN de 5 tablas)
// El estado se calcula en SQL comparando con la fecha de hoy
$prestamos = consulta(
    "SELECT p.id_prestamo, p.fecha_prestamo, p.fecha_devolucion_prevista, p.fecha_devolucion_real,
            p.condicion_devolucion,
            e.num_inventario, e.descripcion,
            s.nombre, s.apellidos,
            d.nombre AS departamento,
            ue.nombre_completo AS entrego,
            CASE
                WHEN p.fecha_devolucion_real IS NOT NULL THEN 'devuelto'
                WHEN p.fecha_devolucion_prevista < CURDATE() THEN 'vencido'
                WHEN p.fecha_devolucion_prevista = CURDATE() THEN 'hoy'
                ELSE 'activo'
            END AS situacion
     FROM prestamo p
     JOIN equipo e       ON e.id_equipo = p.id_equipo
     JOIN solicitante s  ON s.id_solicitante = p.id_solicitante
     JOIN departamento d ON d.id_departamento = s.id_departamento
     JOIN usuario ue     ON ue.id_usuario = p.id_usuario_entrega
     ORDER BY p.fecha_devolucion_real IS NOT NULL, p.fecha_prestamo DESC"
)->fetchAll();

// Para el formulario: solo equipos disponibles, agrupados por categoría
$disponibles = [];
foreach (consulta(
    "SELECT e.id_equipo, e.num_inventario, e.descripcion, c.nombre AS categoria
     FROM equipo e JOIN categoria c ON c.id_categoria = e.id_categoria
     WHERE e.estado = 'Disponible'
     ORDER BY c.nombre, e.num_inventario"
) as $fila) {
    $disponibles[$fila['categoria']][] = $fila;
}

$solicitantes = consulta(
    'SELECT id_solicitante, numero_institucional, nombre, apellidos
     FROM solicitante WHERE activo = 1 ORDER BY nombre, apellidos'
)->fetchAll();

$etiquetas = [
    'activo'   => '<span class="etiqueta azul">Activo</span>',
    'hoy'      => '<span class="etiqueta ambar">Vence hoy</span>',
    'vencido'  => '<span class="etiqueta rojo">Vencido</span>',
    'devuelto' => '<span class="etiqueta gris">Devuelto</span>',
];
