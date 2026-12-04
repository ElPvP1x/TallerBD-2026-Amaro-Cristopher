<?php
// Inicio de sesión: el HTML de la página. Se arma con tres piezas:
//   escena.php      el dibujo del mostrador (capas SVG)
//   portada.php     barra superior y texto de la portada
//   formulario.php  el cuadro de usuario y contraseña
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Préstamos de equipo</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 32 32%27%3E%3Crect width=%2732%27 height=%2732%27 rx=%278%27 fill=%27%234338ca%27/%3E%3Crect x=%278%27 y=%279%27 width=%2716%27 height=%2710%27 rx=%271.5%27 fill=%27none%27 stroke=%27white%27 stroke-width=%272%27/%3E%3Cpath d=%27M6 23h20%27 stroke=%27white%27 stroke-width=%272%27 stroke-linecap=%27round%27/%3E%3C/svg%3E">
    <?= hojas_estilo() ?>
    <script>try { if (localStorage.getItem('tema') === 'oscuro') document.documentElement.dataset.tema = 'oscuro'; } catch (e) {}</script>
</head>
<body>
    <div class="login" data-abrir="<?= ($error || $username !== '') ? '1' : '0' ?>">
        <div class="recorrido">
            <div class="escena-fija">

<?php require __DIR__ . '/escena.php'; ?>

<?php require __DIR__ . '/portada.php'; ?>

<?php require __DIR__ . '/formulario.php'; ?>

            </div>
        </div>
    </div>

    <?= scripts() ?>
</body>
</html>
