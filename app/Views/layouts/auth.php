<?php
$flashes = consume_flash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · SIGETEX</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="auth-page">
<div class="auth-shell">
    <a class="brand brand-auth" href="<?= e(route('home')) ?>" aria-label="SIGETEX, inicio">
        <span class="brand-mark">SX</span>
        <span>
            <span class="brand-name">SIGETEX</span>
            <span class="brand-sub">Gestión de talleres textiles</span>
        </span>
    </a>
    <?php if ($flashes): ?>
        <div class="auth-flash">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?= $content ?>
    <p class="auth-footnote">SIGETEX · Sistema Integral de Gestión para Talleres Textiles · Uso interno del taller</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
