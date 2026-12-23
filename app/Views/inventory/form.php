<?php
$editing = $supply !== null;
$value = static function (string $key, string $default = '') use ($old, $supply): string {
    if (array_key_exists($key, $old)) {
        return (string)$old[$key];
    }
    return $supply !== null ? (string)($supply[$key] ?? $default) : $default;
};
?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1"><?= $editing ? 'Editar insumo' : 'Nuevo insumo' ?></h1>
        <div class="small-note"><?= $editing ? 'Código ' . e($supply['codigo']) . ' · el stock se modifica con movimientos y conteos.' : 'El código interno INS-### se genera automáticamente al guardar.' ?></div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('inventory')) ?>">Volver al inventario</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 820px">
    <div class="card-body">
        <form method="post" action="<?= e(route('inventory_save')) ?>" class="row g-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id_insumo" value="<?= $editing ? (int)$supply['id_insumo'] : 0 ?>">
            <div class="col-md-8">
                <label class="form-label" for="nombre">Nombre del insumo o producto</label>
                <input class="form-control" id="nombre" name="nombre" maxlength="120" required value="<?= e($value('nombre')) ?>" placeholder="Ej.: Tela drill azul">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="unidad_medida">Unidad de medida</label>
                <input class="form-control" id="unidad_medida" name="unidad_medida" maxlength="20" required value="<?= e($value('unidad_medida')) ?>" placeholder="metros, conos, unidades…">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="id_categoria">Categoría</label>
                <select class="form-select" id="id_categoria" name="id_categoria" required>
                    <option value="0">Seleccione…</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id_categoria'] ?>" <?= (int)$value('id_categoria') === (int)$c['id_categoria'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="id_ubicacion">Ubicación en el almacén</label>
                <select class="form-select" id="id_ubicacion" name="id_ubicacion">
                    <option value="0">Sin ubicación</option>
                    <?php foreach ($locations as $l): ?>
                        <option value="<?= (int)$l['id_ubicacion'] ?>" <?= (int)$value('id_ubicacion') === (int)$l['id_ubicacion'] ? 'selected' : '' ?>><?= e($l['codigo'] . ' · ' . $l['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if (!$editing): ?>
                <div class="col-md-4">
                    <label class="form-label" for="stock_actual">Stock inicial</label>
                    <input class="form-control" id="stock_actual" name="stock_actual" type="number" min="0" step="0.01" value="<?= e($value('stock_actual', '0')) ?>">
                </div>
            <?php endif; ?>
            <div class="col-md-4">
                <label class="form-label" for="stock_minimo">Stock mínimo (alerta)</label>
                <input class="form-control" id="stock_minimo" name="stock_minimo" type="number" min="0" step="0.01" value="<?= e($value('stock_minimo', '0')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="costo_unitario">Costo unitario (S/)</label>
                <input class="form-control" id="costo_unitario" name="costo_unitario" type="number" min="0" step="0.01" value="<?= e($value('costo_unitario', '0')) ?>">
            </div>
            <div class="col-12 d-flex gap-2 pt-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Guardar cambios' : 'Registrar insumo' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(route('inventory')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
