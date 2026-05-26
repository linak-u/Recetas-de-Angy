<?php

$rootPath = '../';
$pageTitle = 'Contacto - Recetas de Angy';
$currentPage = 'contacto';
$extraHead = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">';
require_once __DIR__ . '/../includes/header.php';
?>

<main>
    <section class="contact-section">
        <div class="section-container">
            <h2>Ubicación y Contacto</h2>
            <div class="contact-container">
                <div id="map"></div>
                <div class="contact-info">
                    <h3>Información de Contacto</h3>
                    <p><strong>Dirección:</strong><br>Caminito del Ing. Acosta 2<br>29001 Málaga, España</p>
                    <p><strong>Teléfono:</strong><br><a href="tel:+34951234567">+34 951 234 567</a></p>
                    <p><strong>Email:</strong><br><a href="mailto:info@recetasdeangy.es">info@recetasdeangy.es</a></p>
                    <p><strong>Horario de Atención:</strong><br>Lunes a Viernes: 9:00 - 19:00<br>Sábados: 10:00 - 14:00<br>Domingos: Cerrado</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
$extraScripts = '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin></script>' .
                '<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>' .
                '<script src="' . $rootPath . 'js/scriptmap.js"></script>';
require_once __DIR__ . '/../includes/footer.php';
?>
