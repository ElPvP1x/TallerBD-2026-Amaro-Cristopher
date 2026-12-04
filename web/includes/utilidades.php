<?php
// Funciones de apoyo para escribir HTML y redirigir

// Escapa texto antes de imprimirlo en HTML (evita que alguien meta código con un nombre)
function h(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function redirigir(string $pagina): void
{
    header('Location: ' . $pagina);
    exit;
}

// Convierte una fila en JSON para data-valores (llena el formulario al editar)
function valores(array $datos): string
{
    return h(json_encode($datos, JSON_UNESCAPED_UNICODE));
}
