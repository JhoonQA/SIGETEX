<?php
$value = static fn(string $key, string $default = ''): string => (string)($old[$key] ?? $default);
?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Registrar movimiento</h1>
        <div class="small-note">La entrada suma stock, la salida lo descuenta y el ajuste fija el stock al valor contado.</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('movements')) ?>">Volver</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 760px">
    <div class="card-body">
        <form method="post" action="<?= e(route('movement_save')) ?>" class="row g-3">
            <?= csrf_field() ?>
            <div class="col-md-7">
                <label class="form-label" for="id_insumo">Insumo</label>
                <select class="form-select" id="id_insumo" name="id_insumo" required>
                    <option value="0">Seleccione un insumo…</option>
                    <?php foreach ($supplies as $item): ?>
                        <option value="<?= (int)$item['id_insumo'] ?>" <?= (int)$value('id_insumo') === (int)$item['id_insumo'] ? 'selected' : '' ?>>
                            <?= e($item['codigo'] . ' · ' . $item['nombre'] . ' (' . quantity((float)$item['stock_actual'], $item['unidad_medida']) . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="tipo">Tipo de movimiento</label>
                <select class="form-select" id="tipo" name="tipo" required>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= e($t) ?>" <?= $value('tipo') === $t ? 'selected' : '' ?>><?= e(status_label($t)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="cantidad">Cantidad</label>
                <input class="form-control" id="cantidad" name="cantidad" type="number" step="0.01" min="0" value="<?= e($value('cantidad', '0')) ?>" required>
                <div class="small-note">En un ajuste, ingrese el stock físico contado.</div>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="motivo">Motivo</label>
                <input class="form-control" id="motivo" name="motivo" maxlength="150" value="<?= e($value('motivo')) ?>" placeholder="Compra a proveedor, consumo en OP-0001, conteo cíclico…" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="id_pedido">Pedido asociado (opcional)</label>
                <select class="form-select" id="id_pedido" name="id_pedido">
                    <option value="0">Sin pedido</option>
                    <?php foreach ($orders as $o): ?>
                        <option value="<?= (int)$o['id_pedido'] ?>" <?= (int)$value('id_pedido') === (int)$o['id_pedido'] ? 'selected' : '' ?>><?= e($o['codigo'] . ' · ' . $o['cliente']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="observacion">Observación</label>
                <textarea class="form-control" id="observacion" name="observacion" rows="2" maxlength="500" placeholder="N.º de factura, lote, detalle del conteo…"><?= e($value('observacion')) ?></textarea>
            </div>
            <div class="col-12 d-flex gap-2 pt-1">
                <button class="btn btn-primary" type="submit">Registrar movimiento</button>
                <a class="btn btn-outline-secondary" href="<?= e(route('movements')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
