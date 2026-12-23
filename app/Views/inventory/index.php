<?php $canManage = can_manage_inventory(); ?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Inventario de insumos y productos</h1>
        <div class="small-note">Existencias, ubicaciones y estado de stock del taller.</div>
    </div>
    <div class="ms-auto d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('inventory_labels')) ?>" target="_blank">Etiquetas QR</a>
        <?php if ($canManage): ?>
            <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('conteo')) ?>">Conteo cíclico</a>
            <a class="btn btn-primary btn-sm" href="<?= e(route('inventory_create')) ?>">Nuevo insumo</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg"><div class="card kpi-card"><div class="card-body py-3"><div class="kpi-label">Insumos activos</div><div class="kpi-value"><?= (int)$countAll ?></div></div></div></div>
    <div class="col-6 col-lg"><div class="card kpi-card kpi-orange"><div class="card-body py-3"><div class="kpi-label">Bajo mínimo</div><div class="kpi-value"><?= (int)$countLow ?></div></div></div></div>
    <div class="col-6 col-lg"><div class="card kpi-card kpi-red"><div class="card-body py-3"><div class="kpi-label">Críticos</div><div class="kpi-value"><?= (int)$countCritical ?></div></div></div></div>
    <div class="col-6 col-lg"><div class="card kpi-card kpi-blue"><div class="card-body py-3"><div class="kpi-label">Valor del inventario</div><div class="kpi-value" style="font-size:1.25rem"><?= e(money($value)) ?></div></div></div></div>
    <div class="col-6 col-lg"><div class="card kpi-card kpi-purple"><div class="card-body py-3"><div class="kpi-label">Exactitud</div><div class="kpi-value"><?= e($accuracy['rate']) ?> %</div></div></div></div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Existencias registradas</h2>
        <div class="tools"><span class="status-badge status-warning"><?= (int)$countLow ?> bajo mínimo</span></div>
    </div>
    <div class="card-body pb-2">
        <form class="row g-2" method="get" action="index.php">
            <input type="hidden" name="r" value="inventory">
            <div class="col-md-4"><input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscar por código o nombre…"></div>
            <div class="col-md-3"><select class="form-select" name="categoria">
                <option value="0">Todas las categorías</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id_categoria'] ?>" <?= $category === (int)$c['id_categoria'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="col-md-3"><select class="form-select" name="ubicacion">
                <option value="0">Todas las ubicaciones</option>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= (int)$l['id_ubicacion'] ?>" <?= $location === (int)$l['id_ubicacion'] ? 'selected' : '' ?>><?= e($l['codigo'] . ' · ' . $l['nombre']) ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100" type="submit">Filtrar</button>
                <a class="btn btn-outline-secondary" href="<?= e(route('inventory')) ?>">Limpiar</a>
            </div>
            <div class="col-12"><div class="form-check">
                <input class="form-check-input" type="checkbox" name="bajo" value="1" id="bajo" <?= $lowOnly ? 'checked' : '' ?>>
                <label class="form-check-label small-note" for="bajo">Mostrar solo insumos por debajo del stock mínimo</label>
            </div></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Código</th><th>Insumo</th><th>Categoría</th><th>Ubicación</th><th>Stock</th><th>Mínimo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php if (!$supplies): ?>
                <tr><td colspan="8"><div class="empty-state">No se encontraron insumos con los filtros aplicados.</div></td></tr>
            <?php endif; ?>
            <?php foreach ($supplies as $item): ?>
                <?php
                $state = stock_status((float)$item['stock_actual'], (float)$item['stock_minimo']);
                $ratio = $item['stock_minimo'] > 0 ? min(100, (float)$item['stock_actual'] * 100 / (float)$item['stock_minimo']) : 100;
                $barClass = $state['class'] === 'status-danger' ? 'crit' : ($state['class'] === 'status-warning' ? 'warn' : '');
                ?>
                <tr>
                    <td class="mono"><?= e($item['codigo']) ?></td>
                    <td><strong><?= e($item['nombre']) ?></strong><br><small><?= e($item['estado'] === 'activo' ? 'Activo' : 'Inactivo') ?> · <?= e($item['unidad_medida']) ?></small></td>
                    <td><?= e($item['categoria']) ?></td>
                    <td><?= e($item['ubicacion_codigo'] ?? '—') ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="stock-bar"><span class="<?= e($barClass) ?>" style="width: <?= (int)$ratio ?>%"></span></div>
                            <?= e(quantity((float)$item['stock_actual'])) ?>
                        </div>
                    </td>
                    <td><?= e(quantity((float)$item['stock_minimo'])) ?></td>
                    <td><span class="status-badge <?= e($state['class']) ?>"><?= e($state['label']) ?></span></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                            <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('inventory_label', ['id' => $item['id_insumo']])) ?>" target="_blank">Etiqueta</a>
                            <?php if ($canManage): ?>
                                <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('inventory_edit', ['id' => $item['id_insumo']])) ?>">Editar</a>
                                <form method="post" action="<?= e(route('inventory_toggle')) ?>" class="d-inline"
                                      data-confirm="¿Cambiar el estado de este insumo?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_insumo" value="<?= (int)$item['id_insumo'] ?>">
                                    <button class="btn btn-outline-secondary btn-sm" type="submit"><?= $item['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
