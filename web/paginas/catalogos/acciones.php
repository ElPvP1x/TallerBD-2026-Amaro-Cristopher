<?php
// Catálogos: lo que pasa cuando se manda un formulario (POST)

/* =========================================================
   Acciones (POST): agregar y eliminar departamentos y categorías
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';

    try {
        switch ($accion) {
            case 'crear_departamento':
                $nombre = validar_texto(texto('nombre'), 'catalogo', 100, 'El nombre del departamento', true);
                consulta('INSERT INTO departamento (nombre) VALUES (?)', [$nombre]);
                avisar('Departamento ' . $nombre . ' agregado');
                break;

            case 'eliminar_departamento':
                consulta('DELETE FROM departamento WHERE id_departamento = ?', [entero('id')]);
                avisar('Departamento eliminado');
                break;

            case 'crear_categoria':
                $nombre = validar_texto(texto('nombre'), 'catalogo', 60, 'El nombre de la categoría', true);
                $descripcion = validar_texto(texto('descripcion'), 'notas', 255, 'La descripción');
                consulta('INSERT INTO categoria (nombre, descripcion) VALUES (?, ?)', [$nombre, $descripcion]);
                avisar('Categoría ' . $nombre . ' agregada');
                break;

            case 'eliminar_categoria':
                consulta('DELETE FROM categoria WHERE id_categoria = ?', [entero('id')]);
                avisar('Categoría eliminada');
                break;
        }
    } catch (PDOException $e) {
        // PDOException va primero porque también es un tipo de RuntimeException
        $codigo = codigo_error($e);
        if ($codigo === 1062) {
            avisar('Ya existe uno con ese nombre', 'error');
        } elseif ($codigo === 1451) {
            // 1451: la llave foránea con ON DELETE RESTRICT no deja borrar si hay registros que dependen
            avisar('No se puede eliminar porque tiene registros que dependen de él', 'error');
        } else {
            avisar('No se pudo guardar el cambio', 'error');
        }
    } catch (RuntimeException $e) {
        avisar($e->getMessage(), 'error');
    }
    redirigir('catalogos.php');
}
