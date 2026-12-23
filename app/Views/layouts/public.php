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
<body class="public-page">
<nav class="public-nav">
    <a class="brand" style="padding:0" href="<?= e(route('home')) ?>">
        <span class="brand-mark">SX</span>
        <span>
            <span class="brand-name" style="color:#1F2430">SIGETEX</span>
            <span class="brand-sub">Gestión de talleres textiles</span>
        </span>
    </a>
    <div class="links">
        <a href="<?= e(route('home')) ?>">Inicio</a>
        <a href="<?= e(route('home')) ?>#modulos">Módulos</a>
        <a href="<?= e(route('home')) ?>#proceso">Proceso</a>
        <?php if (current_user()): ?>
            <a class="btn btn-primary btn-sm" href="<?= e(route('dashboard')) ?>">Ir al panel</a>
        <?php else: ?>
            <a class="btn btn-primary btn-sm" href="<?= e(route('login')) ?>">Acceder</a>
        <?php endif; ?>
    </div>
</nav>
<?php if ($flashes): ?>
    <div style="padding: 12px 40px 0">
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $content ?>
<footer class="public-footer">
    <span>SIGETEX · Sistema Integral de Gestión para Talleres Textiles</span>
    <span>Versión 1.0 · <?= e(date('Y')) ?></span>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
