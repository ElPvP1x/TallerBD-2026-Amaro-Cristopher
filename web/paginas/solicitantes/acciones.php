<?php
// Solicitantes: lo que pasa cuando se manda un formulario (POST)

/* =========================================================
   Acciones (POST): agregar y editar
   (los solicitantes no se borran, se marcan como inactivos)
   ========================================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requiere_admin();
    verificar_csrf();

    $accion = $_POST['accion'] ?? '';

    try {
        $numero = validar_texto(mb_strtoupper(texto('numero_institucional') ?? ''), 'clave', 20, 'El número institucional', true);
        $nombre = validar_texto(texto('nombre'), 'nombre', 60, 'El nombre', true);
        $apellidos = validar_texto(texto('apellidos'), 'nombre', 80, 'Los apellidos', true);
        $correo = texto('correo');
        if ($correo !== null) {
            $correo = mb_strtolower($correo);
            if (mb_strlen($correo) > 100) {
                throw new RuntimeException('El correo no puede pasar de 100 caracteres');
            }
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('El correo no es válido');
            }
        }
    } catch (RuntimeException $e) {
        avisar($e->getMessage(), 'error');
        redirigir('solicitantes.php');
    }
    $idDepartamento = entero('id_departamento');
    $activo = ($_POST['activo'] ?? '1') === '0' ? 0 : 1;

    if (!$idDepartamento) {
        avisar('Revisa los campos obligatorios del solicitante', 'error');
        redirigir('solicitantes.php');
    }
    if ($correo !== null && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        avisar('El correo no es válido', 'error');
        redirigir('solicitantes.php');
    }

    try {
        if ($accion === 'crear') {
            consulta(
                'INSERT INTO solicitante (numero_institucional, nombre, apellidos, id_departamento, correo, activo)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$numero, $nombre, $apellidos, $idDepartamento, $correo, $activo]
            );
            avisar('Solicitante ' . $nombre . ' agregado');
        } elseif ($accion === 'editar') {
            consulta(
                'UPDATE solicitante
                 SET numero_institucional = ?, nombre = ?, apellidos = ?, id_departamento = ?, correo = ?, activo = ?
                 WHERE id_solicitante = ?',
                [$numero, $nombre, $apellidos, $idDepartamento, $correo, $activo, entero('id_solicitante')]
            );
            avisar('Solicitante ' . $nombre . ' actualizado');
        }
    } catch (PDOException $e) {
        avisar(codigo_error($e) === 1062 ? 'Ya existe un solicitante con el número ' . $numero : 'No se pudo guardar el solicitante', 'error');
    }
    redirigir('solicitantes.php');
}
