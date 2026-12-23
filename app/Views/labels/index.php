<div class="labels-sheet">
    <?php foreach ($supplies as $item): ?>
        <div class="label-card">
            <div class="code"><?= e($item['codigo']) ?></div>
            <div data-qr="<?= e($item['codigo']) ?>"></div>
            <div class="name"><?= e($item['nombre']) ?></div>
            <div class="meta"><?= e($item['unidad_medida']) ?> · <?= e($item['ubicacion_codigo'] ?? 'sin ubicación') ?></div>
        </div>
    <?php endforeach; ?>
</div>
<?php if (!$supplies): ?>
    <p class="text-center">No hay insumos para imprimir.</p>
<?php endif; ?>
