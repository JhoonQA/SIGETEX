<?php
$user = current_user();
$isAdmin = $user['rol'] === 'administrador';
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Producción</h1>
        <div class="small-note">Órdenes de trabajo, etapas y carga de los operarios.</div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('times')) ?>">Tiempos estándar</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card kpi-card"><div class="card-body py-3"><div class="kpi-label">Órdenes activas</div><div class="kpi-value"><?= (int)$activeCount ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-orange"><div class="card-body py-3"><div class="kpi-label">Sin operario</div><div class="kpi-value"><?= (int)$unassigned ?></div><div class="kpi-hint">requieren asignación</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-purple"><div class="card-body py-3"><div class="kpi-label">Operarios activos</div><div class="kpi-value"><?= (int)$operatorCount ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card kpi-card kpi-blue"><div class="card-body py-3"><div class="kpi-label">Prendas por operario/día</div><div class="kpi-value"><?= e((string)$productivity['per_day']) ?></div><div class="kpi-hint"><?= e(quantity($productivity['prendas'])) ?> prendas terminadas · meta 8</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><h2>Tablero de órdenes de trabajo</h2><div class="tools"><span class="status-badge status-neutral">Actualizado <?= e(date('H:i')) ?></span></div></div>
            <div class="card-body">
                <div class="kanban">
                    <?php
                    $columns = ['pendiente' => 'Pendientes', 'en_proceso' => 'En confección', 'control_calidad' => 'Control de calidad'];
                    foreach ($columns as $key => $label): ?>
                        <div class="kanban-col">
                            <h4><?= e($label) ?> <span><?= count($board[$key] ?? []) ?></span></h4>
                            <?php if (empty($board[$key])): ?>
                                <div class="small-note px-1">Sin órdenes.</div>
                            <?php endif; ?>
                            <?php foreach ($board[$key] as $wo): ?>
                                <?php
                                $mine = (int)$wo['id_operario'] === (int)$user['id_usuario'];
                                $canAdvance = $isAdmin || ($user['rol'] === 'operario' && $mine);
                                ?>
                                <div class="mini-card">
                                    <div class="t"><?= e($wo['codigo']) ?> · <?= e($wo['pedido_codigo']) ?></div>
                                    <div class="d"><?= e($wo['cliente']) ?> · vence <?= e(format_date($wo['fecha_prometida'])) ?></div>
                                    <div class="meta">
                                        <span class="status-badge <?= e(status_class($wo['estado'])) ?>"><?= e(status_label($wo['estado'])) ?></span>
                                        <span class="status-badge status-neutral"><?= e(ucfirst($wo['etapa'])) ?></span>
                                        <span class="status-badge status-purple"><?= $wo['operario'] ? e(trim($wo['operario'])) : 'Sin operario' ?></span>
                                    </div>
                                    <?php if ($isAdmin && !$wo['id_operario'] && $operators): ?>
                                        <form class="d-flex gap-1 mt-2" method="post" action="<?= e(route('production_assign')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_orden" value="<?= (int)$wo['id_orden'] ?>">
                                            <select class="form-select form-select-sm" name="id_operario" required>
                                                <option value="0">Asignar a…</option>
                                                <?php foreach ($operators as $op): ?>
                                                    <option value="<?= (int)$op['id_usuario'] ?>"><?= e($op['nombres'] . ' ' . $op['apellidos']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button class="btn btn-primary btn-sm" type="submit">OK</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($canAdvance): ?>
                                        <details class="mt-2">
                                            <summary class="small-note" style="cursor:pointer">Actualizar avance</summary>
                                            <form class="row g-1 mt-1" method="post" action="<?= e(route('production_advance')) ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_orden" value="<?= (int)$wo['id_orden'] ?>">
                                                <div class="col-6">
                                                    <select class="form-select form-select-sm" name="etapa">
                                                        <?php foreach ($stages as $stage): ?>
                                                            <option value="<?= e($stage) ?>" <?= $wo['etapa'] === $stage ? 'selected' : '' ?>><?= e(ucfirst($stage)) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <select class="form-select form-select-sm" name="estado">
                                                        <?php foreach ($statuses as $status): ?>
                                                            <option value="<?= e($status) ?>" <?= $wo['estado'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-12"><button class="btn btn-soft btn-sm w-100" type="submit">Guardar avance</button></div>
                                            </form>
                                        </details>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2>Carga por operario</h2><div class="tools"><span class="status-badge status-neutral">40 h/semana</span></div></div>
            <div class="card-body">
                <?php if (!$load): ?>
                    <div class="empty-state">No hay operarios registrados.</div>
                <?php endif; ?>
                <?php foreach ($load as $row): ?>
                    <?php
                    $pct = min(100, (int)round((float)$row['horas'] / 40 * 100));
                    $barClass = $pct > 90 ? 'bg-danger' : ($pct > 70 ? 'bg-warning' : 'bg-success');
                    ?>
                    <div class="load-row">
                        <div class="load-name"><?= e($row['nombres'] . ' ' . $row['apellidos']) ?><small><?= e(quantity((float)$row['horas'])) ?> h asignadas · <?= e(ucfirst($row['estado'])) ?></small></div>
                        <div class="progress"><div class="progress-bar <?= e($barClass) ?>" style="width: <?= $pct ?>%"></div></div>
                        <div class="load-pct"><?= $pct ?> %</div>
                    </div>
                <?php endforeach; ?>
                <div class="small-note mt-2">Si un operario supera el 90 % de carga, conviene redistribuir órdenes o evaluar la contratación de personal adicional.</div>
            </div>
        </div>
    </div>
</div>
