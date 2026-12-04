<?php
// Hojas de estilo y scripts que cargan todas las páginas, en el orden en que deben cargarse.
// Cada archivo es una parte del diseño o del comportamiento. Para agregar uno nuevo:
// crear el archivo en css/ o js/ y escribir su nombre en la lista de abajo.

const HOJAS_ESTILO = [
    '01_variables',        // colores y medidas (también el modo oscuro)
    '02_base',             // reglas generales de la página
    '03_iconos',           // los iconos
    '04_estructura',       // menú lateral y barra de arriba
    '05_botones',
    '06_tarjetas',         // tarjetas y resumen del inicio
    '07_etiquetas',        // etiquetas de estado
    '08_buscador',         // buscador y filtros
    '09_tablas',
    '10_formularios',
    '11_ventanas',         // ventanas emergentes (dialog)
    '12_avisos',           // avisos flotantes
    '13_animacion_entrada',
    '14_login',            // portada e inicio de sesión
    '15_responsivo',       // celular y tablet (siempre al final)
];

const SCRIPTS = [
    '01_tema',             // modo claro / oscuro
    '02_menu',             // menú lateral en celular
    '03_avisos',           // avisos flotantes
    '04_animaciones',      // animaciones al cargar
    '05_tablas',           // buscador y filtros de las tablas
    '06_ventanas',         // ventanas emergentes
    '07_confirmar',        // confirmar antes de borrar o dar de baja
    '08_validacion',       // validación y filtros de los formularios
    '09_login',            // portada e inicio de sesión
];

// Fecha de última modificación del archivo: se agrega a la dirección (?v=...) para que el navegador
// baje la versión nueva cada vez que se edita el CSS o el JS, sin tener que borrar la caché
function version_archivo(string $ruta): int
{
    return (int) @filemtime(__DIR__ . '/../' . $ruta);
}

function hojas_estilo(): string
{
    $html = [];
    foreach (HOJAS_ESTILO as $nombre) {
        $html[] = '<link rel="stylesheet" href="css/' . $nombre . '.css?v=' . version_archivo('css/' . $nombre . '.css') . '">';
    }
    return implode("\n    ", $html);
}

function scripts(): string
{
    $html = [];
    foreach (SCRIPTS as $nombre) {
        $html[] = '<script src="js/' . $nombre . '.js?v=' . version_archivo('js/' . $nombre . '.js') . '"></script>';
    }
    return implode("\n    ", $html);
}
