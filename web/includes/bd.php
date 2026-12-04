<?php
// Conexión a MariaDB con PDO
// Se crea una sola vez por página y se reutiliza con bd()

require_once __DIR__ . '/../config/config.php';

function bd(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $dsn = 'mysql:host=' . BD_HOST . ';port=' . BD_PUERTO . ';dbname=' . BD_NOMBRE . ';charset=utf8mb4';

        $conexion = new PDO($dsn, BD_USUARIO, BD_CLAVE, [
            // Si una consulta falla, PDO lanza una excepción en lugar de regresar false sin avisar
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Cada fila llega como arreglo con el nombre de la columna: $fila['nombre']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Consultas preparadas reales: los datos viajan separados del SQL (evita inyección SQL)
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $conexion;
}

// Atajo para consultas con parámetros: consulta('SELECT ... WHERE id = ?', [$id])
function consulta(string $sql, array $parametros = []): PDOStatement
{
    $sentencia = bd()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia;
}

// Código de error de MariaDB dentro de una PDOException (1062 = duplicado, 1451 = tiene registros que dependen)
function codigo_error(PDOException $e): int
{
    return (int) ($e->errorInfo[1] ?? 0);
}

// Mensaje para mostrar al usuario cuando falla la base de datos.
// Los errores que lanzan a propósito los procedimientos y triggers (SQLSTATE 45000)
// ya traen un texto pensado para el usuario; cualquier otro error se oculta.
function mensaje_bd(PDOException $e, string $generico): string
{
    if (($e->errorInfo[0] ?? '') === '45000' && !empty($e->errorInfo[2])) {
        return (string) $e->errorInfo[2];
    }
    return $generico;
}
