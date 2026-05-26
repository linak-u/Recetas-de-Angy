<?php

$rootPath = '../';
$pageTitle = 'Productos - Recetas de Angy';
$currentPage = 'productos';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$productos = fetchProducts();
?>

<main>
    <section class="gallery-section">
        <div class="section-container">
            <h2>Productos</h2>
            <div class="gallery-grid">
                <?php if (empty($productos)): ?>
                    <p>No hay productos disponibles en este momento.</p>
                <?php else: ?>
                    <?php foreach ($productos as $producto): ?>
                        <article class="gallery-item">
                            <img src="<?= htmlspecialchars($rootPath . 'imagenescocina/' . $producto['imagen'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($producto['alt_text'] ?? $producto['nombre'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            <h3><?= htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($producto['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><strong><?= number_format((float)$producto['precio'], 2, ',', '.') ?>€</strong></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
