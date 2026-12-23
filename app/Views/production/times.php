<?php $isAdmin = current_user()['rol'] === 'administrador'; ?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Tiempos estándar por operación</h1>
        <div class="small-note">Base para estimar horas de trabajo y medir la productividad.</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('production')) ?>">Volver a producción</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h2>Tiempos registrados</h2></div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Operación</th><th>Tiempo estándar</th><th>Muestras</th><th>Prendas por hora</th><th>Estado</th></tr></thead>
                    <tbody>
                    <?php if (!$times): ?>
                        <tr><td colspan="5"><div class="empty-state">Aún no hay tiempos registrados.</div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($times as $t): ?>
                        <tr>
                            <td><strong><?= e($t['operacion']) ?></strong></td>
                            <td><?= e(quantity((float)$t['minutos_estandar'])) ?> min</td>
                            <td><?= (int)$t['muestras'] ?></td>
                            <td><?= e((string)round(60 / max(0.1, (float)$t['minutos_estandar']), 1)) ?></td>
                            <td><span class="status-badge status-success"><?= e(ucfirst($t['estado'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php if ($isAdmin): ?>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h2>Registrar / actualizar tiempo</h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(route('times_save')) ?>" class="row g-2">
                    <?= csrf_field() ?>
                    <div class="col-12">
                        <label class="form-label">Operación</label>
                        <input class="form-control form-control-sm" name="operacion" maxlength="80" list="operaciones" required>
                        <datalist id="operaciones">
                            <?php foreach ($times as $t): ?><option value="<?= e($t['operacion']) ?>"></option><?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Minutos estándar</label>
                        <input class="form-control form-control-sm" name="minutos" type="number" min="0.1" step="0.1" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Muestras</label>
                        <input class="form-control form-control-sm" name="muestras" type="number" min="1" value="10">
                    </div>
                    <div class="col-12 pt-1">
                        <button class="btn btn-primary btn-sm" type="submit">Guardar tiempo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
