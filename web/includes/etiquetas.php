<?php
// Etiquetas de color (HTML) para mostrar estados

// Etiqueta de color para el estado de un equipo
function etiqueta_estado_equipo(string $estado): string
{
    $colores = ['Disponible' => 'verde', 'Prestado' => 'azul', 'Mantenimiento' => 'ambar', 'Baja' => 'gris'];
    return '<span class="etiqueta ' . ($colores[$estado] ?? 'gris') . '">' . h($estado) . '</span>';
}
