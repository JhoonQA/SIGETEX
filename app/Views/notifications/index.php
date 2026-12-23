<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Notificaciones</h1>
        <div class="small-note">Avisos del sistema sobre pedidos, producción y almacén.</div>
    </div>
    <form class="ms-auto" method="post" action="<?= e(route('notifications_read_all')) ?>">
        <?= csrf_field() ?>
        <button class="btn btn-outline-secondary btn-sm" type="submit">Marcar todas como leídas</button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (!$items): ?>
            <div class="empty-state">No tiene notificaciones por ahora.</div>
        <?php else: ?>
            <ul class="list-clean px-3">
                <?php foreach ($items as $note): ?>
                    <li class="d-flex gap-3 align-items-start">
                        <span class="dot <?= $note['fecha_lectura'] ? 'dot-teal' : 'dot-orange' ?> mt-2"></span>
                        <div class="flex-grow-1">
                            <div style="font-size:.82rem" class="<?= $note['fecha_lectura'] ? 'text-muted' : 'fw-semibold' ?>"><?= e($note['mensaje']) ?></div>
                            <div class="small-note"><?= e(format_datetime($note['fecha_creacion'])) ?><?= $note['fecha_lectura'] ? ' · leída' : '' ?></div>
                        </div>
                        <?php if (!$note['fecha_lectura']): ?>
                            <form method="post" action="<?= e(route('notification_read')) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_notificacion" value="<?= (int)$note['id_notificacion'] ?>">
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Marcar leída</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
