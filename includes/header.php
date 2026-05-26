<?php

$rootPath = $rootPath ?? '';
$pageTitle = $pageTitle ?? 'Recetas de Angy';
$currentPage = $currentPage ?? '';
$extraHead = $extraHead ?? '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$userLoggedIn = $_SESSION['user'] ?? null;

function navItem(string $href, string $label, string $pageKey): void
{
    global $currentPage, $rootPath;
    $activeClass = $currentPage === $pageKey ? ' active' : '';
    $href = $rootPath . ltrim($href, '/');
    echo sprintf('<li><a href="%s" class="nav-link%s">%s</a></li>', htmlspecialchars($href, ENT_QUOTES, 'UTF-8'), $activeClass, $label);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= $rootPath ?>css/estilos.css">
    <?= $extraHead ?>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="navbar-container">
                <div class="logo">
                    <h1>Recetas de Angy</h1>
                </div>
                <ul class="nav-menu">
                    <?php navItem('/index.php', 'Inicio', 'index'); ?>
                    <?php navItem('/noticias.php', 'Noticias', 'noticias'); ?>
                    <?php if (!$userLoggedIn): ?>
                        <?php navItem('/registro.php', 'Registro', 'registro'); ?>
                        <?php navItem('/login.php', 'Login', 'login'); ?>
                        <?php navItem('/views/productos.php', 'Productos', 'productos'); ?>
                        <?php navItem('/views/galeria.php', 'Galería', 'galeria'); ?>
                        <?php navItem('/views/presupuesto.php', 'Presupuestos', 'presupuesto'); ?>
                        <?php navItem('/views/contacto.php', 'Contacto', 'contacto'); ?>
                    <?php elseif (($userLoggedIn['rol'] ?? '') === 'user'): ?>
                        <?php navItem('/citaciones.php', 'Citaciones', 'citaciones'); ?>
                        <?php navItem('/perfil.php', 'Perfil', 'perfil'); ?>
                        <?php navItem('/logout.php', 'Cerrar sesión', ''); ?>
                    <?php else: ?>
                        <?php navItem('/usuarios-administracion.php', 'Usuarios administración', 'usuarios-administracion'); ?>
                        <?php navItem('/citas-administracion.php', 'Citaciones administración', 'citas-administracion'); ?>
                        <?php navItem('/noticias-administracion.php', 'Noticias administración', 'noticias-administracion'); ?>
                        <?php navItem('/perfil.php', 'Perfil', 'perfil'); ?>
                        <?php navItem('/logout.php', 'Cerrar sesión', ''); ?>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
