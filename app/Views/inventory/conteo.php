<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Conteo cíclico de inventario</h1>
        <div class="small-note">Registre el stock físico contado. Si hay diferencias, el sistema genera un ajuste auditado.</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('inventory')) ?>">Volver al inventario</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h2>Conteo físico del almacén</h2>
                <div class="tools"><span class="status-badge status-info">Exactitud actual: <?= e($accuracy['rate']) ?> %</span></div>
            </div>
            <form method="post" action="<?= e(route('conteo_save')) ?>">
                <?= csrf_field() ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead><tr><th>Código</th><th>Insumo</th><th>Ubicación</th><th>Stock en sistema</th><th style="width:150px">Stock físico</th></tr></thead>
                        <tbody>
                        <?php foreach ($supplies as $item): ?>
                            <tr>
                                <td class="mono"><?= e($item['codigo']) ?></td>
                                <td><?= e($item['nombre']) ?></td>
                                <td><?= e($item['ubicacion_codigo'] ?? '—') ?></td>
                                <td><?= e(quantity((float)$item['stock_actual'], $item['unidad_medida'])) ?></td>
                                <td><input class="form-control form-control-sm" type="number" step="0.01" min="0"
                                           name="fisico[<?= (int)$item['id_insumo'] ?>]" placeholder="—"></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-body d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Registrar conteo</button>
                    <span class="small-note align-self-center">Deje vacío el insumo que no se contó. Solo se procesan los valores ingresados.</span>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h2>Últimos conteos</h2></div>
            <div class="card-body p-0">
                <?php if (!$recent): ?>
                    <div class="empty-state">Todavía no se registraron conteos.</div>
                <?php else: ?>
                    <ul class="list-clean px-3">
                        <?php foreach ($recent as $c): ?>
                            <li>
                                <div class="d-flex justify-content-between gap-2">
                                    <span class="fw-semibold" style="font-size:.78rem"><?= e($c['codigo']) ?> · <?= e($c['insumo']) ?></span>
                                    <?php if ((float)$c['diferencia'] === 0.0): ?>
                                        <span class="status-badge status-success">Sin diferencia</span>
                                    <?php else: ?>
                                        <span class="status-badge status-danger">Dif. <?= e(quantity((float)$c['diferencia'])) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="small-note">Sistema <?= e(quantity((float)$c['stock_sistema'])) ?> · físico <?= e(quantity((float)$c['stock_fisico'])) ?> ·
                                    <?= e(trim($c['nombres'] . ' ' . $c['apellidos'])) ?> · <?= e(format_datetime($c['fecha_conteo'])) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
