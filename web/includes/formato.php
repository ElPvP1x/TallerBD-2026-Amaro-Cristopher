<?php
// Formato de fechas, horas y nombres para mostrarlos en pantalla

function fecha(?string $valor): string
{
    return $valor ? date('d/m/Y', strtotime($valor)) : '';
}

function hora(?string $valor): string
{
    return $valor ? date('H:i', strtotime($valor)) : '';
}

// Iniciales para el avatar: "Laura Méndez Ortega" -> "LM"
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre));
    $letras = mb_substr($partes[0], 0, 1) . mb_substr($partes[1] ?? '', 0, 1);
    return mb_strtoupper($letras);
}
