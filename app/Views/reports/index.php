<?php $user = current_user(); $isAdmin = $user['rol'] === 'administrador'; ?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Reportes e indicadores</h1>
        <div class="small-note">Resumen del taller, exportaciones y respaldos de la información.</div>
    </div>
    <div class="ms-auto d-flex gap-2 flex-wrap">
        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" type="button">Exportar CSV</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= e(route('reports_export', ['tipo' => 'inventario'])) ?>">Inventario</a></li>
                <li><a class="dropdown-item" href="<?= e(route('reports_export', ['tipo' => 'pedidos'])) ?>">Pedidos</a></li>
                <li><a class="dropdown-item" href="<?= e(route('reports_export', ['tipo' => 'produccion'])) ?>">Producción</a></li>
                <li><a class="dropdown-item" href="<?= e(route('reports_export', ['tipo' => 'movimientos'])) ?>">Movimientos</a></li>
                <li><a class="dropdown-item" href="<?= e(route('reports_export', ['tipo' => 'kpi'])) ?>">Indicadores KPI</a></li>
            </ul>
        </div>
        <?php if ($isAdmin): ?>
            <form method="post" action="<?= e(route('backup_create')) ?>" data-confirm="¿Generar un respaldo de la base de datos ahora?">
                <?= csrf_field() ?>
                <button class="btn btn-primary btn-sm" type="submit">Respaldar base de datos</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header"><h2>Tabla comparativa de indicadores</h2><div class="tools"><span class="status-badge status-info">Metas del proyecto</span></div></div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Indicador</th><th>Valor actual</th><th>Meta</th><th>Detalle del cálculo</th></tr></thead>
            <tbody>
            <?php foreach ($kpiRows as $row): ?>
                <tr>
                    <td><strong><?= e($row[0]) ?></strong></td>
                    <td><?= e($row[1]) ?></td>
                    <td><span class="status-badge status-purple"><?= e($row[2]) ?></span></td>
                    <td class="small text-muted"><?= e($row[3]) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-body small-note">
        Los valores actuales se calculan con los datos registrados en el sistema. Las metas provienen del informe del proyecto y
        se verifican con el tablero de indicadores una vez estabilizada la operación.
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h2>Resumen del taller</h2></div>
            <div class="card-body">
                <ul class="list-clean">
                    <li class="d-flex justify-content-between"><span class="small-note">Pedidos abiertos</span><strong><?= (int)$summary['pedidos_abiertos'] ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Cumplimiento de plazos</span><strong><?= e($summary['cumplimiento']['rate']) ?> %</strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Exactitud de inventario</span><strong><?= e($summary['exactitud']['rate']) ?> %</strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Errores de inventario (30 d)</span><strong><?= (int)$summary['errores_mes'] ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Valor del inventario</span><strong><?= e(money($summary['valor_inventario'])) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Facturado (30 d)</span><strong><?= e(money($summary['facturado_mes'])) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Último respaldo</span><strong><?= $summary['ultimo_respaldo'] ? e(format_datetime($summary['ultimo_respaldo']['fecha_respaldo'])) : 'Sin respaldos' ?></strong></li>
                </ul>
            </div>
        </div>
    </div>

    <?php if ($isAdmin): ?>
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><h2>Respaldos de la base de datos</h2><div class="tools"><span class="status-badge status-success">Automático diario recomendado</span></div></div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Fecha y hora</th><th>Archivo</th><th>Tamaño</th><th>Tipo</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                    <?php if (!$backups): ?>
                        <tr><td colspan="6"><div class="empty-state">Todavía no se generaron respaldos.</div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($backups as $b): ?>
                        <tr>
                            <td><?= e(format_datetime($b['fecha_respaldo'])) ?></td>
                            <td class="mono"><?= e($b['nombre_archivo']) ?></td>
                            <td><?= (int)$b['tamano_kb'] ?> KB</td>
                            <td><?= e(ucfirst($b['tipo'])) ?></td>
                            <td><span class="status-badge status-success"><?= e(ucfirst($b['estado'])) ?></span></td>
                            <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('backup_download', ['id' => $b['id_respaldo']])) ?>">Descargar</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if ($isAdmin && $audit): ?>
    <div class="card mt-3">
        <div class="card-header"><h2>Auditoría de operaciones</h2></div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Entidad</th><th>Detalle</th></tr></thead>
                <tbody>
                <?php foreach ($audit as $a): ?>
                    <tr>
                        <td><?= e(format_datetime($a['fecha_accion'])) ?></td>
                        <td><?= e(trim((string)$a['usuario']) ?: 'Sistema') ?></td>
                        <td><?= e($a['accion']) ?></td>
                        <td><?= e($a['entidad']) ?><?= $a['entidad_id'] ? ' #' . (int)$a['entidad_id'] : '' ?></td>
                        <td class="small text-muted"><?= e(text_excerpt($a['detalle'], 70)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
