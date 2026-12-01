<?php
// Parte de arriba y de abajo que comparten todas las páginas internas
// (cabecera, menú lateral, barra superior, scripts y avisos)

function encabezado(string $titulo, string $seccion, string $grupo): void
{
    $usuario = usuario_actual();

    // El número rojo junto a "Préstamos" en el menú
    $vencidos = consulta(
        'SELECT COUNT(*) FROM prestamo
         WHERE fecha_devolucion_real IS NULL AND fecha_devolucion_prevista < CURDATE()'
    )->fetchColumn();

    $menu = [
        'General' => [
            'inicio'    => ['index.php', 'i-inicio', 'Inicio'],
            'prestamos' => ['prestamos.php', 'i-prestamo', 'Préstamos'],
        ],
        'Registros' => [
            'equipos'      => ['equipos.php', 'i-equipo', 'Equipos'],
            'solicitantes' => ['solicitantes.php', 'i-personas', 'Solicitantes'],
            'catalogos'    => ['catalogos.php', 'i-catalogo', 'Catálogos'],
        ],
    ];
    if (es_admin()) {
        $menu['Administración'] = ['usuarios' => ['usuarios.php', 'i-escudo', 'Usuarios']];
    }
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($titulo) ?> · Préstamos de equipo</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 32 32%27%3E%3Crect width=%2732%27 height=%2732%27 rx=%278%27 fill=%27%234338ca%27/%3E%3Crect x=%278%27 y=%279%27 width=%2716%27 height=%2710%27 rx=%271.5%27 fill=%27none%27 stroke=%27white%27 stroke-width=%272%27/%3E%3Cpath d=%27M6 23h20%27 stroke=%27white%27 stroke-width=%272%27 stroke-linecap=%27round%27/%3E%3C/svg%3E">
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Aplica el modo oscuro antes de dibujar la página para que no parpadee -->
    <script>try { if (localStorage.getItem('tema') === 'oscuro') document.documentElement.dataset.tema = 'oscuro'; } catch (e) {}</script>
</head>
<body>
    <div class="velo" id="velo"></div>

    <div class="app">

        <aside class="lateral">
            <div class="marca">
                <span class="marca-logo"><span class="icono i-equipo"></span></span>
                <div>
                    <p class="marca-titulo">Préstamos de equipo</p>
                    <p class="marca-sub">Soporte y Servicios Tecnológicos</p>
                </div>
            </div>

            <?php foreach ($menu as $nombreGrupo => $enlaces): ?>
                <p class="menu-titulo"><?= h($nombreGrupo) ?></p>
                <nav class="menu" aria-label="<?= h($nombreGrupo) ?>">
                    <?php foreach ($enlaces as $clave => [$archivo, $icono, $texto]): ?>
                        <a href="<?= $archivo ?>" <?= $clave === $seccion ? 'class="activo" aria-current="page"' : '' ?>>
                            <span class="icono <?= $icono ?>"></span><?= h($texto) ?>
                            <?php if ($clave === 'prestamos' && $vencidos > 0): ?>
                                <span class="contador" title="Préstamos vencidos"><?= $vencidos ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endforeach; ?>

            <div class="perfil">
                <span class="avatar"><?= h(iniciales($usuario['nombre'])) ?></span>
                <div class="perfil-datos">
                    <p class="perfil-nombre"><?= h($usuario['nombre']) ?></p>
                    <p class="perfil-rol"><?= h($usuario['rol']) ?></p>
                </div>
                <a href="salir.php" class="btn-icono" title="Cerrar sesión" aria-label="Cerrar sesión"><span class="icono i-salir"></span></a>
            </div>
        </aside>

        <div class="principal">
            <header class="barra">
                <button class="btn-icono btn-menu" id="btnMenu" aria-label="Abrir menú" aria-expanded="false"><span class="icono i-menu"></span></button>
                <p class="ruta"><?= h($grupo) ?> / <b><?= h($titulo) ?></b></p>
                <div class="barra-acciones">
                    <button class="btn-icono tema" aria-label="Cambiar entre modo claro y oscuro"><span class="icono i-luna"></span><span class="icono i-sol"></span></button>
                </div>
            </header>

            <main class="contenido">
    <?php
}

function pie(): void
{
    $aviso = tomar_aviso();
    ?>
            </main>
        </div>
    </div>

    <?php if ($aviso): ?>
        <!-- app.js muestra este aviso al cargar la página -->
        <div hidden data-aviso="<?= h($aviso['texto']) ?>" data-aviso-tipo="<?= h($aviso['tipo']) ?>"></div>
    <?php endif; ?>

    <script src="js/app.js"></script>
</body>
</html>
    <?php
}

// Etiqueta de color para el estado de un equipo
function etiqueta_estado_equipo(string $estado): string
{
    $colores = ['Disponible' => 'verde', 'Prestado' => 'azul', 'Mantenimiento' => 'ambar', 'Baja' => 'gris'];
    return '<span class="etiqueta ' . ($colores[$estado] ?? 'gris') . '">' . h($estado) . '</span>';
}
