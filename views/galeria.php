<?php

$rootPath = '../';
$pageTitle = 'Galería - Recetas de Angy';
$currentPage = 'galeria';
$extraHead = '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$imagenesGaleria = fetchGallery();
?>

<main>
    <section class="galeria-container">
        <h1 class="galeria-titulo">Galería de Platos</h1>
        <div class="galeria-grid">
            <?php if (empty($imagenesGaleria)): ?>
                <p>No hay imágenes disponibles en este momento.</p>
            <?php else: ?>
                <?php foreach ($imagenesGaleria as $imagen): ?>
                    <a href="<?= htmlspecialchars($rootPath . 'imagenescocina/' . $imagen['imagen'], ENT_QUOTES, 'UTF-8') ?>" class="galeria-item glightbox" data-gallery="galeria" title="<?= htmlspecialchars($imagen['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                        <img src="<?= htmlspecialchars($rootPath . 'imagenescocina/' . $imagen['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($imagen['nombre'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                        <div class="galeria-overlay">
                            <div class="galeria-icon">🔍</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php
$extraScripts = '<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>' .
                '<script>document.addEventListener("DOMContentLoaded", function () { if (typeof GLightbox === "function") { GLightbox({ selector: ".glightbox", autoplayVideos: false, touchNavigation: true, zoomable: true, draggable: true }); } });</script>';
require_once __DIR__ . '/../includes/footer.php';
?>
