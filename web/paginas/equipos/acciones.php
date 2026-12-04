<?php
// Equipos: lo que pasa cuando se manda un formulario (POST)

/* =========================================================
   Acciones (POST): agregar, editar y dar de baja
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';

    // ---------- Dar de baja (baja lógica: no se borra, se cambia el estado) ----------
    if ($accion === 'baja') {
        $id = entero('id_equipo');
        $cambio = consulta(
            "UPDATE equipo SET estado = 'Baja' WHERE id_equipo = ? AND estado <> 'Prestado'",
            [$id]
        );
        // rowCount dice cuántas filas cambiaron: 0 si estaba prestado o no existe
        if ($cambio->rowCount() === 1) {
            avisar('Equipo dado de baja');
        } else {
            avisar('No se puede dar de baja un equipo prestado', 'error');
        }
        redirigir('equipos.php');
    }

    // ---------- Agregar o editar ----------
    if ($accion === 'crear' || $accion === 'editar') {
        try {
            $datos = [
                'num_inventario' => validar_texto(mb_strtoupper(texto('num_inventario') ?? ''), 'clave', 30, 'El número de inventario', true),
                'descripcion'    => validar_texto(texto('descripcion'), 'texto', 150, 'La descripción', true),
                'id_categoria'   => entero('id_categoria'),
                'marca'          => validar_texto(texto('marca'), 'texto', 50, 'La marca'),
                'modelo'         => validar_texto(texto('modelo'), 'texto', 50, 'El modelo'),
                'condicion'      => $_POST['condicion'] ?? '',
                'observaciones'  => validar_texto(texto('observaciones'), 'notas', 500, 'Las observaciones'),
            ];
        } catch (RuntimeException $e) {
            avisar($e->getMessage(), 'error');
            redirigir('equipos.php');
        }
        $estado = $_POST['estado'] ?? 'Disponible';

        if (!$datos['id_categoria'] || !in_array($datos['condicion'], ['Bueno', 'Regular', 'Dañado'], true)) {
            avisar('Revisa los campos obligatorios del equipo', 'error');
            redirigir('equipos.php');
        }
        // "Prestado" solo lo pone el registro de préstamo, no se elige a mano
        if (!in_array($estado, ['Disponible', 'Mantenimiento', 'Baja'], true)) {
            $estado = 'Disponible';
        }

        try {
            if ($accion === 'crear') {
                consulta(
                    'INSERT INTO equipo (num_inventario, descripcion, id_categoria, marca, modelo, estado, condicion, observaciones)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$datos['num_inventario'], $datos['descripcion'], $datos['id_categoria'], $datos['marca'],
                     $datos['modelo'], $estado, $datos['condicion'], $datos['observaciones']]
                );
                avisar('Equipo ' . $datos['num_inventario'] . ' agregado');
            } else {
                $id = entero('id_equipo');
                // Si el equipo está prestado, su estado no se cambia desde aquí (IF en el UPDATE)
                consulta(
                    "UPDATE equipo
                     SET num_inventario = ?, descripcion = ?, id_categoria = ?, marca = ?, modelo = ?,
                         estado = IF(estado = 'Prestado', 'Prestado', ?), condicion = ?, observaciones = ?
                     WHERE id_equipo = ?",
                    [$datos['num_inventario'], $datos['descripcion'], $datos['id_categoria'], $datos['marca'],
                     $datos['modelo'], $estado, $datos['condicion'], $datos['observaciones'], $id]
                );
                avisar('Equipo ' . $datos['num_inventario'] . ' actualizado');
            }
        } catch (PDOException $e) {
            // 1062: el número de inventario es UNIQUE
            avisar(codigo_error($e) === 1062 ? 'Ya existe un equipo con el número ' . $datos['num_inventario'] : 'No se pudo guardar el equipo', 'error');
        }
        redirigir('equipos.php');
    }

    redirigir('equipos.php');
}
