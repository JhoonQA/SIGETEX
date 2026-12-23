<?php
$user = current_user();
$route = (string)($_GET['r'] ?? 'dashboard');
$flashes = consume_flash();
$role = (string)($user['rol'] ?? '');
$unread = 0;
if ($user) {
    try {
        $unread = Notification::unreadCount((int)$user['id_usuario']);
    } catch (Throwable $exception) {
        $unread = 0;
    }
}
$active = static function (array $names) use ($route): string {
    return in_array($route, $names, true) ? 'active' : '';
};
$initial = mb_strtoupper(mb_substr(profile_name(), 0, 1));
$roleTitle = match ($role) {
    'administrador' => 'GESTIÓN DEL TALLER',
    'vendedor' => 'COMERCIAL Y CLIENTES',
    'almacen' => 'ALMACÉN E INVENTARIO',
    'operario' => 'PRODUCCIÓN',
    default => 'MI ESPACIO',
};
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= e($pageTitle) ?> · SIGETEX</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="appSidebar">
        <a class="brand" href="<?= e(route('dashboard')) ?>" aria-label="SIGETEX, panel">
            <span class="brand-mark">SX</span>
            <span>
                <span class="brand-name">SIGETEX</span>
                <span class="brand-sub">Gestión de talleres textiles</span>
            </span>
        </a>

        <div class="sidebar-section-label"><?= e($roleTitle) ?></div>
        <nav class="sidebar-nav" aria-label="Navegación principal">
            <a class="nav-item <?= $active(['dashboard']) ?>" href="<?= e(route('dashboard')) ?>">
                <span class="nav-icon nav-grid" aria-hidden="true"></span> Panel de control
            </a>
            <a class="nav-item <?= $active(['inventory', 'inventory_create', 'inventory_edit']) ?>" href="<?= e(route('inventory')) ?>">
                <span class="nav-icon" aria-hidden="true"></span> Inventario
            </a>
            <?php if (in_array($role, ['administrador', 'almacen'], true)): ?>
                <a class="nav-item <?= $active(['movements', 'movement_create']) ?>" href="<?= e(route('movements')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Movimientos
                </a>
                <a class="nav-item <?= $active(['conteo']) ?>" href="<?= e(route('conteo')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Conteo de inventario
                </a>
            <?php endif; ?>
            <?php if (in_array($role, ['administrador', 'vendedor'], true)): ?>
                <a class="nav-item <?= $active(['orders', 'order_create', 'order_show']) ?>" href="<?= e(route('orders')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Pedidos
                </a>
                <a class="nav-item <?= $active(['customers']) ?>" href="<?= e(route('customers')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Clientes
                </a>
            <?php endif; ?>
            <?php if (in_array($role, ['administrador', 'operario'], true)): ?>
                <a class="nav-item <?= $active(['production']) ?>" href="<?= e(route('production')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Producción
                </a>
                <a class="nav-item <?= $active(['times']) ?>" href="<?= e(route('times')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Tiempos estándar
                </a>
            <?php endif; ?>
            <?php if (in_array($role, ['administrador', 'vendedor', 'almacen'], true)): ?>
                <a class="nav-item <?= $active(['reports']) ?>" href="<?= e(route('reports')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Reportes
                </a>
            <?php endif; ?>
            <?php if ($role === 'administrador'): ?>
                <a class="nav-item <?= $active(['users', 'user_create', 'user_edit']) ?>" href="<?= e(route('users')) ?>">
                    <span class="nav-icon" aria-hidden="true"></span> Usuarios y roles
                </a>
            <?php endif; ?>
            <a class="nav-item <?= $active(['notifications']) ?>" href="<?= e(route('notifications')) ?>">
                <span class="nav-icon" aria-hidden="true"></span> Notificaciones
                <?php if ($unread > 0): ?><span class="nav-count"><?= $unread > 99 ? '99+' : (int)$unread ?></span><?php endif; ?>
            </a>
            <a class="nav-item <?= $active(['profile']) ?>" href="<?= e(route('profile')) ?>">
                <span class="nav-icon" aria-hidden="true"></span> Mi perfil
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-support-title"><?= e(role_label($role)) ?> · <?= e(profile_name()) ?></div>
            <p>SIGETEX integra inventario, pedidos, producción e indicadores del taller.</p>
            <span class="sidebar-version">SIGETEX · Versión 1.0 · <?= e(date('Y')) ?></span>
        </div>
    </aside>

    <div class="app-main">
        <header class="topbar">
            <button type="button" class="sidebar-toggle" data-sidebar-toggle aria-label="Abrir menú de navegación">
                <span></span><span></span><span></span>
            </button>
            <div class="topbar-context">
                <span class="topbar-eyebrow"><?= e(role_label($role)) ?> · SIGETEX</span>
                <span class="topbar-title"><?= e($pageTitle) ?></span>
            </div>
            <div class="topbar-actions">
                <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('home')) ?>">Sitio público</a>
                <a class="user-chip" href="<?= e(route('profile')) ?>">
                    <span class="user-avatar"><?= e($initial) ?></span>
                    <span class="user-chip-text">
                        <strong><?= e(profile_name()) ?></strong>
                        <small><?= e(role_label($role)) ?></small>
                    </span>
                </a>
                <form class="logout-form" method="post" action="<?= e(route('logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Salir</button>
                </form>
            </div>
        </header>

        <main class="content-wrap">
            <?php if ($flashes): ?>
                <div class="flash-stack">
                    <?php foreach ($flashes as $flash): ?>
                        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show app-alert" data-auto-dismiss role="alert">
                            <?= e($flash['message']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?= $content ?>
            <footer class="app-footer">
                <span>SIGETEX · Sistema Integral de Gestión para Talleres Textiles</span>
                <span>Versión 1.0 · <?= e(date('Y')) ?> · Ejecución local</span>
            </footer>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
