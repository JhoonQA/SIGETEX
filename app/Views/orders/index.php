<?php $canManage = can_manage_orders(); ?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Pedidos</h1>
        <div class="small-note">Registro y seguimiento de los pedidos de prendas del taller.</div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('customers')) ?>">Clientes</a>
        <?php if ($canManage): ?>
            <a class="btn btn-primary btn-sm" href="<?= e(route('order_create')) ?>">Nuevo pedido</a>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mb-3">
    <?php foreach ($counts as $estado => $total): ?>
        <a class="text-decoration-none" href="<?= e(route('orders', ['estado' => $estado])) ?>">
            <span class="status-badge <?= e(status_class($estado)) ?>"><?= e(status_label($estado)) ?>: <?= (int)$total ?></span>
        </a>
    <?php endforeach; ?>
    <span class="status-badge status-purple">Facturado 30 días: <?= e(money($billed)) ?></span>
</div>

<?php if ($overdue): ?>
    <div class="alert alert-warning">
        <strong><?= count($overdue) ?> pedido(s) con fecha prometida vencida:</strong>
        <?= e(implode(' · ', array_map(static fn($o) => $o['codigo'] . ' (' . $o['cliente'] . ')', array_slice($overdue, 0, 5)))) ?>
        <?php if (count($overdue) > 5): ?> y más…<?php endif; ?>
        <a class="ms-2" href="<?= e(route('production')) ?>">Ver producción</a>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h2>Listado de pedidos</h2>
        <div class="tools">
            <form class="d-flex gap-2" method="get" action="index.php">
                <input type="hidden" name="r" value="orders">
                <input class="form-control form-control-sm" type="search" name="q" value="<?= e($q) ?>" placeholder="Código o cliente…" style="min-width:220px">
                <button class="btn btn-outline-secondary btn-sm" type="submit">Buscar</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Código</th><th>Cliente</th><th>Fecha del pedido</th><th>Fecha prometida</th><th>Prendas</th><th>Estado</th><th class="text-end">Total</th><th></th></tr></thead>
            <tbody>
            <?php if (!$orders): ?>
                <tr><td colspan="8"><div class="empty-state">No hay pedidos registrados con los filtros aplicados.</div></td></tr>
            <?php endif; ?>
            <?php foreach ($orders as $o): ?>
                <?php $late = in_array($o['estado'], ['pendiente', 'en_produccion', 'listo'], true) && strtotime((string)$o['fecha_prometida']) < time(); ?>
                <tr>
                    <td class="mono"><?= e($o['codigo']) ?></td>
                    <td><strong><?= e($o['cliente']) ?></strong><br><small><?= (int)$o['items'] ?> línea(s)</small></td>
                    <td><?= e(format_date($o['fecha_pedido'])) ?></td>
                    <td>
                        <?= e(format_date($o['fecha_prometida'])) ?>
                        <?php if ($late): ?><span class="status-badge status-danger ms-1">Vencido</span><?php endif; ?>
                    </td>
                    <td><?= (int)$o['prendas'] ?></td>
                    <td><span class="status-badge <?= e(status_class($o['estado'])) ?>"><?= e(status_label($o['estado'])) ?></span></td>
                    <td class="text-end"><?= e(money((float)$o['total'])) ?></td>
                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('order_show', ['id' => $o['id_pedido']])) ?>">Ver</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
