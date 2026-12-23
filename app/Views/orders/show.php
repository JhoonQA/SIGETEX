<?php
$user = current_user();
$canManage = can_manage_orders();
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Pedido <?= e($order['codigo']) ?></h1>
        <div class="small-note">Registrado el <?= e(format_datetime($order['fecha_pedido'])) ?> por <?= e(trim($order['vendedor_nombres'] . ' ' . $order['vendedor_apellidos'])) ?></div>
    </div>
    <span class="status-badge ms-2 <?= e(status_class($order['estado'])) ?>"><?= e(status_label($order['estado'])) ?></span>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('orders')) ?>">Volver a pedidos</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h2>Detalle del pedido</h2><div class="tools"><span class="status-badge status-purple">Total: <?= e(money((float)$order['total'])) ?></span></div></div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Prenda</th><th>Cantidad</th><th>Talla</th><th>Color</th><th class="text-end">Precio unit.</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['descripcion']) ?></td>
                            <td><?= e(quantity((float)$item['cantidad'])) ?></td>
                            <td><?= e($item['talla'] ?: '—') ?></td>
                            <td><?= e($item['color'] ?: '—') ?></td>
                            <td class="text-end"><?= e(money((float)$item['precio_unitario'])) ?></td>
                            <td class="text-end"><?= e(money((float)$item['subtotal'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-md-6"><strong>Cliente:</strong> <?= e($order['cliente']) ?> · <?= e($order['numero_documento']) ?></div>
                    <div class="col-md-3"><strong>Contacto:</strong> <?= e($order['contacto'] ?: '—') ?></div>
                    <div class="col-md-3"><strong>Teléfono:</strong> <?= e($order['cliente_telefono'] ?: '—') ?></div>
                    <div class="col-md-6 mt-2"><strong>Fecha prometida:</strong> <?= e(format_date($order['fecha_prometida'])) ?></div>
                    <div class="col-md-6 mt-2"><strong>Fecha de entrega:</strong> <?= e(format_date($order['fecha_entrega'])) ?></div>
                    <?php if ($order['observacion']): ?>
                        <div class="col-12 mt-2"><strong>Observación:</strong> <?= e($order['observacion']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Órdenes de producción</h2></div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Orden</th><th>Etapa</th><th>Estado</th><th>Horas est.</th><th>Inicio</th><th>Fin</th></tr></thead>
                    <tbody>
                    <?php if (!$workOrders): ?>
                        <tr><td colspan="6"><div class="empty-state">Aún no se generaron órdenes de trabajo para este pedido.</div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($workOrders as $wo): ?>
                        <tr>
                            <td class="mono"><?= e($wo['codigo']) ?></td>
                            <td><?= e(ucfirst($wo['etapa'])) ?></td>
                            <td><span class="status-badge <?= e(status_class($wo['estado'])) ?>"><?= e(status_label($wo['estado'])) ?></span></td>
                            <td><?= e(quantity((float)$wo['horas_estimadas'])) ?> h</td>
                            <td><?= e(format_date($wo['fecha_inicio'])) ?></td>
                            <td><?= e(format_date($wo['fecha_fin'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($user['rol'] === 'administrador' && $order['estado'] !== 'anulado'): ?>
                <div class="card-body border-top">
                    <form method="post" action="<?= e(route('production_create')) ?>" class="row g-2 align-items-end">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_pedido" value="<?= (int)$order['id_pedido'] ?>">
                        <div class="col-md-3"><label class="form-label">Horas estimadas</label><input class="form-control form-control-sm" type="number" name="horas_estimadas" min="0.5" step="0.5" value="4"></div>
                        <div class="col-md-3"><label class="form-label">Etapa inicial</label>
                            <select class="form-select form-select-sm" name="etapa">
                                <option value="corte">Corte</option>
                                <option value="confeccion">Confección</option>
                                <option value="acabado">Acabado</option>
                            </select>
                        </div>
                        <div class="col-md-4"><button class="btn btn-primary btn-sm" type="submit">Generar orden de trabajo</button></div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h2>Estado del pedido</h2></div>
            <div class="card-body">
                <?php if (!$transitions): ?>
                    <p class="small-note mb-0">El pedido está en un estado final (<?= e(status_label($order['estado'])) ?>). No admite más cambios.</p>
                <?php elseif (!$canManage): ?>
                    <p class="small-note mb-0">Su rol no permite cambiar el estado del pedido.</p>
                <?php else: ?>
                    <form method="post" action="<?= e(route('order_status')) ?>" class="d-flex flex-column gap-2"
                          data-confirm="¿Cambiar el estado del pedido?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_pedido" value="<?= (int)$order['id_pedido'] ?>">
                        <label class="form-label mb-0">Pasar a:</label>
                        <select class="form-select form-select-sm" name="estado">
                            <?php foreach ($transitions as $next): ?>
                                <option value="<?= e($next) ?>"><?= e(status_label($next)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-primary btn-sm" type="submit">Actualizar estado</button>
                    </form>
                    <div class="small-note mt-2">
                        <?php if ($order['estado'] === 'listo'): ?>
                            Al pasar a <em>Entregado</em> se registra la fecha de entrega para el indicador de cumplimiento.
                        <?php elseif ($order['estado'] === 'pendiente'): ?>
                            Al pasar a <em>En producción</em> el pedido entra al tablero de producción.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Resumen</h2></div>
            <div class="card-body">
                <ul class="list-clean">
                    <li class="d-flex justify-content-between"><span class="small-note">Prendas</span><strong><?= e(quantity(array_sum(array_map(static fn($i) => (float)$i['cantidad'], $items)))) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Líneas</span><strong><?= count($items) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Total</span><strong><?= e(money((float)$order['total'])) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Días para la fecha prometida</span><strong><?= e((string)(days_between(date('Y-m-d'), $order['fecha_prometida']) ?? 0)) ?></strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>
