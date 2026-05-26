<?php

$rootPath = '../';
$pageTitle = 'Presupuestos - Recetas de Angy';
$currentPage = 'presupuesto';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/header.php';

$successMessage = '';
$errors = [];
$input = [
    'nombre' => '',
    'apellidos' => '',
    'telefono' => '',
    'email' => '',
    'producto' => '',
    'plazo' => '',
    'extras' => [],
    'condiciones' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input['nombre'] = sanitizeString($_POST['nombre'] ?? '');
    $input['apellidos'] = sanitizeString($_POST['apellidos'] ?? '');
    $input['telefono'] = sanitizeString($_POST['telefono'] ?? '');
    $input['email'] = sanitizeString($_POST['email'] ?? '');
    $input['producto'] = sanitizeString($_POST['producto'] ?? '');
    $input['plazo'] = (int)($_POST['plazo'] ?? 0);
    $input['extras'] = isset($_POST['extras']) ? (array)$_POST['extras'] : [];
    $input['condiciones'] = isset($_POST['condiciones']);

    if ($input['nombre'] === '') {
        $errors['nombre'] = 'El nombre es requerido.';
    }
    if ($input['apellidos'] === '') {
        $errors['apellidos'] = 'Los apellidos son requeridos.';
    }
    if ($input['telefono'] === '') {
        $errors['telefono'] = 'El teléfono es requerido.';
    }
    if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'El email no es válido.';
    }
    if ($input['producto'] === '' || !isset(PRODUCT_PRICES[$input['producto']])) {
        $errors['producto'] = 'Debes seleccionar un producto válido.';
    }
    if ($input['plazo'] < 1) {
        $errors['plazo'] = 'Debes indicar un plazo válido.';
    }
    if (!$input['condiciones']) {
        $errors['condiciones'] = 'Debes aceptar las condiciones de privacidad.';
    }

    if (empty($errors)) {
        $total = calculateBudget($input['producto'], $input['plazo'], $input['extras']);
        $saveData = [
            'nombre' => $input['nombre'],
            'apellidos' => $input['apellidos'],
            'telefono' => $input['telefono'],
            'email' => $input['email'],
            'producto' => $input['producto'],
            'plazo' => $input['plazo'],
            'extras' => implode(', ', $input['extras']),
            'total' => $total,
        ];

        if (saveBudget($saveData)) {
            $successMessage = '¡Presupuesto enviado correctamente! Nos pondremos en contacto contigo pronto.';
            $input = [
                'nombre' => '',
                'apellidos' => '',
                'telefono' => '',
                'email' => '',
                'producto' => '',
                'plazo' => '',
                'extras' => [],
                'condiciones' => false,
            ];
        } else {
            $errors['general'] = 'Ocurrió un error al guardar el presupuesto. Intenta de nuevo más tarde.';
        }
    }
}
?>

<main>
    <section class="form-section">
        <div class="section-container">
            <h2>Solicita tu Presupuesto</h2>
            <?php if ($successMessage): ?>
                <div class="success-message"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <?php if (!empty($errors['general'])): ?>
                <div class="error-message"><?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <div class="form-container">
                <form id="formPresupuesto" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
                    <fieldset>
                        <legend>1. Datos de Contacto</legend>
                        <div class="form-group">
                            <label for="nombre">Nombre *</label>
                            <input type="text" name="nombre" id="nombre" maxlength="15" required value="<?= htmlspecialchars($input['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="error-message" id="error-nombre"><?= $errors['nombre'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="apellidos">Apellidos *</label>
                            <input type="text" name="apellidos" id="apellidos" maxlength="40" required value="<?= htmlspecialchars($input['apellidos'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="error-message" id="error-apellidos"><?= $errors['apellidos'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono de Contacto *</label>
                            <input type="tel" name="telefono" id="telefono" maxlength="9" required value="<?= htmlspecialchars($input['telefono'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="error-message" id="error-telefono"><?= $errors['telefono'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="email">Correo Electrónico *</label>
                            <input type="email" name="email" id="email" required value="<?= htmlspecialchars($input['email'], ENT_QUOTES, 'UTF-8') ?>">
                            <span class="error-message" id="error-email"><?= $errors['email'] ?? '' ?></span>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>2. Configurar Presupuesto</legend>
                        <div class="form-group">
                            <label for="producto">Producto *</label>
                            <select name="producto" id="producto" required>
                                <option value="">-- Selecciona un producto --</option>
                                <option value="ceviche" <?= $input['producto'] === 'ceviche' ? 'selected' : '' ?>>Ceviche Colombiano - 8€</option>
                                <option value="hinojos" <?= $input['producto'] === 'hinojos' ? 'selected' : '' ?>>Hinojos con Salsa de Naranja - 10€</option>
                                <option value="paella" <?= $input['producto'] === 'paella' ? 'selected' : '' ?>>Paella de Mariscos - 30€</option>
                            </select>
                            <span class="error-message"><?= $errors['producto'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="plazo">Plazo de Entrega (días) *</label>
                            <input type="number" name="plazo" id="plazo" min="1" required value="<?= htmlspecialchars((string)$input['plazo'], ENT_QUOTES, 'UTF-8') ?>">
                            <small>Descuento: -5% si > 10 días, -10% si > 20 días</small>
                            <span class="error-message"><?= $errors['plazo'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label>Extras (selecciona los que desees) *</label>
                            <div class="checkbox-group">
                                <div>
                                    <input type="checkbox" name="extras[]" id="extra-entrega" value="entrega" data-price="5" <?= in_array('entrega', $input['extras'], true) ? 'checked' : '' ?>>
                                    <label for="extra-entrega">Entrega a domicilio (+5€)</label>
                                </div>
                                <div>
                                    <input type="checkbox" name="extras[]" id="extra-embalaje" value="embalaje" data-price="3" <?= in_array('embalaje', $input['extras'], true) ? 'checked' : '' ?>>
                                    <label for="extra-embalaje">Embalaje Premium (+3€)</label>
                                </div>
                                <div>
                                    <input type="checkbox" name="extras[]" id="extra-dedicatoria" value="dedicatoria" data-price="2" <?= in_array('dedicatoria', $input['extras'], true) ? 'checked' : '' ?>>
                                    <label for="extra-dedicatoria">Dedicatoria Personalizada (+2€)</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group presupuesto-display">
                            <label>Presupuesto Final:</label>
                            <div class="presupuesto-value" id="presupuesto">0€</div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>3. Condiciones y Envío</legend>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" name="condiciones" id="condiciones" <?= $input['condiciones'] ? 'checked' : '' ?> required>
                                <label for="condiciones">He leído y acepto la <a href="#" title="Ver Política de Privacidad">Política de Privacidad</a> *</label>
                            </div>
                            <span class="error-message" id="error-condiciones"><?= $errors['condiciones'] ?? '' ?></span>
                        </div>
                        <div class="form-group form-buttons">
                            <button type="submit" class="btn-submit">Enviar Presupuesto</button>
                            <button type="reset" class="btn-reset">Limpiar Formulario</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </section>
</main>

<?php
$extraScripts = '<script src="' . $rootPath . 'js/scriptpresupuesto.js"></script>';
require_once __DIR__ . '/../includes/footer.php';
?>
