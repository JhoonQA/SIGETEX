<?php
$user = current_user();
$compliance = $summary['cumplimiento'];
$accuracy = $summary['exactitud'];
$states = $summary['pedidos_estado'];
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Bienvenido, <?= e(profile_name()) ?></h1>
        <div class="small-note">Resumen del taller · <?= e(ucfirst(month_label((int)date('n')))) ?> <?= e(date('Y')) ?> · rol: <?= e(role_label((string)$user['rol'])) ?></div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <?php if (can_manage_orders()): ?><a class="btn btn-primary btn-sm" href="<?= e(route('order_create')) ?>">Nuevo pedido</a><?php endif; ?>
        <?php if (can_manage_inventory()): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('movement_create')) ?>">Registrar movimiento</a><?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-6 col-xl-3"><div class="card kpi-card"><div class="card-body">
        <div class="kpi-label">Cumplimiento de plazos</div>
        <div class="kpi-value"><?= e($compliance['rate']) ?> %</div>
        <div class="kpi-hint"><?= (int)$compliance['on_time'] ?> de <?= (int)$compliance['total'] ?> pedidos entregados a tiempo · meta 95 %</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-purple"><div class="card-body">
        <div class="kpi-label">Exactitud de inventario</div>
        <div class="kpi-value"><?= e($accuracy['rate']) ?> %</div>
        <div class="kpi-hint"><?= (int)$accuracy['exact'] ?> de <?= (int)$accuracy['total'] ?> insumos exactos en el último conteo · meta 97 %</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-orange"><div class="card-body">
        <div class="kpi-label">Errores de inventario</div>
        <div class="kpi-value"><?= (int)$summary['errores_mes'] ?> <span class="fs-6 text-muted fw-normal">/ 30 días</span></div>
        <div class="kpi-hint">ajustes con diferencia · meta ≤ 10</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-red"><div class="card-body">
        <div class="kpi-label">Stock en riesgo</div>
        <div class="kpi-value"><?= (int)$summary['stock_critico'] ?> <span class="fs-6 text-muted fw-normal">crítico</span></div>
        <div class="kpi-hint"><?= (int)$summary['stock_bajo'] ?> insumos bajo mínimo · <?= (int)$summary['insumos'] ?> registrados</div>
    </div></div></div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6 col-xl-3"><div class="card"><div class="card-body py-3">
        <div class="kpi-label">Pedidos abiertos</div>
        <div class="fs-4 fw-bold"><?= (int)$summary['pedidos_abiertos'] ?></div>
        <div class="kpi-hint"><?= (int)$states['en_produccion'] ?> en producción · <?= (int)$states['pendiente'] ?> pendientes · <?= (int)$states['listo'] ?> listos</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card"><div class="card-body py-3">
        <div class="kpi-label">Órdenes activas</div>
        <div class="fs-4 fw-bold"><?= (int)$summary['ordenes_activas'] ?></div>
        <div class="kpi-hint"><?= (int)$summary['ordenes_sin_operario'] ?> sin operario asignado</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card"><div class="card-body py-3">
        <div class="kpi-label">Carga promedio de operarios</div>
        <div class="fs-4 fw-bold"><?= (int)$summary['carga_promedio'] ?> %</div>
        <div class="kpi-hint"><?= (int)$summary['operarios'] ?> operarios · capacidad 40 h/semana</div>
    </div></div></div>
    <div class="col-6 col-xl-3"><div class="card"><div class="card-body py-3">
        <div class="kpi-label">Valor del inventario</div>
        <div class="fs-4 fw-bold"><?= e(money($summary['valor_inventario'])) ?></div>
        <div class="kpi-hint"><?= (int)$summary['clientes'] ?> clientes · facturado 30 días: <?= e(money($summary['facturado_mes'])) ?></div>
    </div></div></div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><h2>Cumplimiento de plazos por semana</h2></div>
            <div class="card-body">
                <?php foreach ($weekly as $week): ?>
                    <div class="load-row">
                        <div class="load-name"><?= e($week['label']) ?><small><?= (int)$week['total'] ?> entregas</small></div>
                        <div class="progress"><div class="progress-bar" role="progressbar"
                            style="width: <?= (int)($week['rate'] ?? 0) ?>%; background: var(--sx-teal)"
                            aria-valuenow="<?= (int)($week['rate'] ?? 0) ?>" aria-valuemin="0" aria-valuemax="100"></div></div>
                        <div class="load-pct"><?= $week['rate'] === null ? '—' : (int)$week['rate'] . ' %' ?></div>
                    </div>
                <?php endforeach; ?>
                <div class="small-note mt-2">Un pedido cuenta como puntual si se entregó antes de su fecha prometida.</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2>Alertas de stock</h2><div class="tools"><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('inventory')) ?>?bajo=1">Ver inventario</a></div></div>
            <div class="card-body p-0">
                <?php if (!$lowStock): ?>
                    <div class="empty-state">Sin alertas: todos los insumos están por encima del mínimo.</div>
                <?php else: ?>
                    <ul class="list-clean px-3">
                        <?php foreach (array_slice($lowStock, 0, 5) as $item): ?>
                            <?php $state = stock_status((float)$item['stock_actual'], (float)$item['stock_minimo']); ?>
                            <li class="d-flex align-items-center gap-2">
                                <span class="dot <?= $state['class'] === 'status-danger' ? 'dot-red' : 'dot-orange' ?>"></span>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold" style="font-size:.8rem"><?= e($item['nombre']) ?></div>
                                    <div class="small-note"><?= e($item['codigo']) ?> · quedan <?= e(quantity((float)$item['stock_actual'], $item['unidad_medida'])) ?></div>
                                </div>
                                <span class="status-badge <?= e($state['class']) ?>"><?= e($state['label']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card h-100">
            <div class="card-header"><h2>Notificaciones</h2><div class="tools"><a class="small-note" href="<?= e(route('notifications')) ?>">Ver todas</a></div></div>
            <div class="card-body p-0">
                <?php if (!$notifications): ?>
                    <div class="empty-state">No tiene notificaciones por ahora.</div>
                <?php else: ?>
                    <ul class="list-clean px-3">
                        <?php foreach ($notifications as $note): ?>
                            <li>
                                <div style="font-size:.76rem"><?= e(text_excerpt($note['mensaje'], 90)) ?></div>
                                <div class="small-note"><?= e(format_datetime($note['fecha_creacion'])) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($board): ?>
<div class="section-title">Producción de la semana</div>
<div class="card">
    <div class="card-header">
        <h2>Tablero de órdenes</h2>
        <div class="tools"><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('production')) ?>">Abrir producción</a></div>
    </div>
    <div class="card-body">
        <div class="kanban">
            <?php
            $columns = ['pendiente' => 'Pendientes', 'en_proceso' => 'En confección', 'control_calidad' => 'Control de calidad'];
            foreach ($columns as $key => $label): ?>
                <div class="kanban-col">
                    <h4><?= e($label) ?> <span><?= count($board[$key] ?? []) ?></span></h4>
                    <?php if (empty($board[$key])): ?>
                        <div class="small-note px-1">Sin órdenes.</div>
                    <?php else: ?>
                        <?php foreach (array_slice($board[$key], 0, 3) as $wo): ?>
                            <div class="mini-card">
                                <div class="t"><?= e($wo['codigo']) ?> · <?= e($wo['pedido_codigo']) ?></div>
                                <div class="d"><?= e($wo['cliente']) ?> · vence <?= e(format_date($wo['fecha_prometida'])) ?></div>
                                <div class="meta">
                                    <span class="status-badge <?= e(status_class($wo['estado'])) ?>"><?= e(status_label($wo['estado'])) ?></span>
                                    <span class="status-badge status-neutral"><?= e(ucfirst($wo['etapa'])) ?></span>
                                    <span class="status-badge status-purple"><?= $wo['operario'] ? e(trim($wo['operario'])) : 'Sin operario' ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($recentMovements): ?>
<div class="section-title">Últimos movimientos de inventario</div>
<div class="card">
    <div class="card-header"><h2>Movimientos recientes</h2>
        <div class="tools"><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('movements')) ?>">Ver todos</a></div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Fecha</th><th>Insumo</th><th>Tipo</th><th>Cantidad</th><th>Stock resultante</th><th>Responsable</th><th>Pedido</th></tr></thead>
            <tbody>
            <?php foreach ($recentMovements as $m): ?>
                <tr>
                    <td><?= e(format_datetime($m['fecha_movimiento'])) ?></td>
                    <td><strong><?= e($m['insumo']) ?></strong><br><small class="mono"><?= e($m['codigo']) ?></small></td>
                    <td><span class="status-badge <?= e(status_class($m['tipo'])) ?>"><?= e(status_label($m['tipo'])) ?></span></td>
                    <td><?= e(quantity((float)$m['cantidad'], $m['unidad_medida'])) ?></td>
                    <td><?= e(quantity((float)$m['stock_resultante'], $m['unidad_medida'])) ?></td>
                    <td><?= e(trim($m['nombres'] . ' ' . $m['apellidos'])) ?></td>
                    <td><?= $m['pedido_codigo'] ? e($m['pedido_codigo']) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
