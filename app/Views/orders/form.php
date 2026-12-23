<?php
$items = $old['items'] ?? [];
if (!$items) {
    $items = [['descripcion' => '', 'cantidad' => '', 'talla' => '', 'color' => '', 'precio_unitario' => '']];
}
?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Nuevo pedido</h1>
        <div class="small-note">El código P-#### se genera automáticamente al guardar.</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('orders')) ?>">Volver</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(route('order_save')) ?>">
    <?= csrf_field() ?>
    <div class="card mb-3">
        <div class="card-header"><h2>Datos del pedido</h2></div>
        <div class="card-body row g-3">
            <div class="col-md-5">
                <label class="form-label" for="id_cliente">Cliente</label>
                <select class="form-select" id="id_cliente" name="id_cliente" required>
                    <option value="0">Seleccione un cliente…</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= (int)$c['id_cliente'] ?>" <?= (int)($old['id_cliente'] ?? 0) === (int)$c['id_cliente'] ? 'selected' : '' ?>>
                            <?= e($c['razon_social'] . ' · ' . $c['numero_documento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="small-note mt-1">¿Cliente nuevo? <a href="<?= e(route('customers')) ?>">Regístrelo aquí</a>.</div>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="fecha_prometida">Fecha prometida</label>
                <input class="form-control" type="date" id="fecha_prometida" name="fecha_prometida"
                       value="<?= e($old['fecha_prometida'] ?? date('Y-m-d', strtotime('+7 days'))) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="observacion">Observación</label>
                <input class="form-control" id="observacion" name="observacion" maxlength="500" value="<?= e($old['observacion'] ?? '') ?>" placeholder="Detalles de la solicitud…">
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h2>Prendas solicitadas</h2>
            <div class="tools"><button class="btn btn-outline-secondary btn-sm" type="button" id="addItem">Agregar prenda</button></div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th style="min-width:230px">Descripción de la prenda</th><th>Cantidad</th><th>Talla</th><th>Color</th><th>Precio unitario (S/)</th></tr></thead>
                <tbody id="orderItems">
                <?php foreach ($items as $item): ?>
                    <tr class="item-row">
                        <td><input class="form-control form-control-sm" name="descripcion[]" maxlength="150" value="<?= e((string)$item['descripcion']) ?>" placeholder="Ej.: Mandil de laboratorio"></td>
                        <td><input class="form-control form-control-sm" name="cantidad[]" type="number" min="0" step="1" value="<?= e((string)$item['cantidad']) ?>"></td>
                        <td><input class="form-control form-control-sm" name="talla[]" maxlength="15" value="<?= e((string)$item['talla']) ?>" placeholder="M"></td>
                        <td><input class="form-control form-control-sm" name="color[]" maxlength="30" value="<?= e((string)$item['color']) ?>" placeholder="Blanco"></td>
                        <td><input class="form-control form-control-sm" name="precio_unitario[]" type="number" min="0" step="0.01" value="<?= e((string)$item['precio_unitario']) ?>"></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex gap-2">
            <button class="btn btn-primary" type="submit">Registrar pedido</button>
            <a class="btn btn-outline-secondary" href="<?= e(route('orders')) ?>">Cancelar</a>
        </div>
    </div>
</form>
