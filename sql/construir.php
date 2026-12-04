<?php
// CONSTRUIR: junta los archivos .sql de las carpetas numeradas (00_base ... 04_triggers)
// en UN solo archivo, base_datos.sql, listo para importar en phpMyAdmin o con mysql.
//
// Uso (desde la carpeta sql):   php construir.php
//
// El orden es el de los nombres: primero las carpetas (00, 01, 02...) y dentro de cada una
// los archivos por su nombre. Por eso las tablas llevan número (cada una incluye sus datos de prueba): una tabla que
// depende de otra (llave foránea) debe tener un número mayor.
// NO se incluye 05_pruebas (son solo ejemplos).
//
// base_datos.sql se GENERA con este programa: no se edita a mano. Se edita el archivo de la
// tabla, procedimiento o trigger que corresponda y se vuelve a ejecutar php construir.php

$salida = __DIR__ . '/base_datos.sql';
$partes = ["-- ARCHIVO GENERADO por sql/construir.php: NO editar a mano.\n"
         . "-- Para cambiar algo, edite el archivo de su carpeta (01_tablas, 03_procedimientos...) y ejecute: php construir.php\n"];
$total = 0;

$carpetas = array_filter(scandir(__DIR__), fn($c) => is_dir(__DIR__ . '/' . $c) && preg_match('/^0[0-4]_/', $c));
sort($carpetas);

foreach ($carpetas as $carpeta) {
    $archivos = array_filter(scandir(__DIR__ . '/' . $carpeta), fn($a) => str_ends_with($a, '.sql'));
    sort($archivos);
    foreach ($archivos as $archivo) {
        $texto = rtrim(str_replace("\r\n", "\n", file_get_contents(__DIR__ . "/$carpeta/$archivo")));
        $partes[] = "-- ====== $carpeta/$archivo ======\n$texto\n";
        $total++;
    }
}

file_put_contents($salida, implode("\n", $partes));
echo "Listo: $total archivos juntados en base_datos.sql\n";
