<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Movimientos de inventario</h1>
        <div class="small-note">Entradas, salidas y ajustes con auditoría de usuario, fecha y hora.</div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <?php if (can_manage_inventory()): ?>
            <a class="btn btn-primary btn-sm" href="<?= e(route('movement_create')) ?>">Registrar movimiento</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card kpi-card"><div class="card-body py-3"><div class="kpi-label">Entradas (30 días)</div><div class="kpi-value"><?= (int)$entradas ?></div></div></div></div>
    <div class="col-md-4"><div class="card kpi-card kpi-orange"><div class="card-body py-3"><div class="kpi-label">Salidas a producción (30 días)</div><div class="kpi-value"><?= (int)$salidas ?></div></div></div></div>
    <div class="col-md-4"><div class="card kpi-card kpi-purple"><div class="card-body py-3"><div class="kpi-label">Ajustes por conteo (30 días)</div><div class="kpi-value"><?= (int)$ajustes ?></div></div></div></div>
</div>

<div class="card">
    <div class="card-header"><h2>Historial de movimientos</h2><div class="tools"><span class="status-badge status-neutral">máx. 500 registros</span></div></div>
    <div class="card-body pb-2">
        <form class="row g-2" method="get" action="index.php">
            <input type="hidden" name="r" value="movements">
            <div class="col-md-2"><select class="form-select" name="tipo">
                <option value="">Todo tipo</option>
                <?php foreach (['entrada', 'salida', 'ajuste'] as $t): ?>
                    <option value="<?= e($t) ?>" <?= $type === $t ? 'selected' : '' ?>><?= e(status_label($t)) ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="col-md-3"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Código o nombre del insumo…"></div>
            <div class="col-md-2"><input class="form-control" type="date" name="desde" value="<?= e($from) ?>"></div>
            <div class="col-md-2"><input class="form-control" type="date" name="hasta" value="<?= e($to) ?>"></div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filtrar</button>
                <a class="btn btn-outline-secondary" href="<?= e(route('movements')) ?>">Limpiar</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Fecha</th><th>Insumo</th><th>Tipo</th><th>Cantidad</th><th>Stock</th><th>Motivo</th><th>Responsable</th><th>Pedido</th></tr></thead>
            <tbody>
            <?php if (!$movements): ?>
                <tr><td colspan="8"><div class="empty-state">No hay movimientos con los filtros aplicados.</div></td></tr>
            <?php endif; ?>
            <?php foreach ($movements as $m): ?>
                <tr>
                    <td><?= e(format_datetime($m['fecha_movimiento'])) ?></td>
                    <td><strong><?= e($m['insumo']) ?></strong><br><small class="mono"><?= e($m['codigo']) ?></small></td>
                    <td><span class="status-badge <?= e(status_class($m['tipo'])) ?>"><?= e(status_label($m['tipo'])) ?></span></td>
                    <td>
                        <?php if ($m['tipo'] === 'ajuste'): ?>
                            <?= e(quantity((float)$m['stock_resultante'] - (float)$m['stock_anterior'], $m['unidad_medida'])) ?>
                        <?php else: ?>
                            <?= e(quantity((float)$m['cantidad'], $m['unidad_medida'])) ?>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= e(quantity((float)$m['stock_anterior'])) ?> → <strong><?= e(quantity((float)$m['stock_resultante'])) ?></strong></td>
                    <td><?= e($m['motivo']) ?></td>
                    <td><?= e(trim($m['nombres'] . ' ' . $m['apellidos'])) ?></td>
                    <td><?= $m['pedido_codigo'] ? e($m['pedido_codigo']) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
