<div class="card">
    <div class="card-body text-center py-5">
        <div class="feature-icon mx-auto" style="width:52px;height:52px;font-size:1.1rem">!</div>
        <h1 class="h5 fw-bold mt-3"><?= e($pageTitle ?? 'No fue posible completar la operación') ?></h1>
        <p class="text-muted mb-4"><?= e($message ?? 'Ocurrió un inconveniente inesperado.') ?></p>
        <div class="d-flex gap-2 justify-content-center">
            <a class="btn btn-primary" href="<?= e(route('home')) ?>">Volver al inicio</a>
            <?php if (current_user()): ?>
                <a class="btn btn-outline-secondary" href="<?= e(route('dashboard')) ?>">Ir al panel</a>
            <?php endif; ?>
        </div>
    </div>
</div>
