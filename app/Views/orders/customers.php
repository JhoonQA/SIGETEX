<?php
$editing = $customer !== null;
?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Clientes</h1>
        <div class="small-note">Cartera digital de clientes del taller.</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('orders')) ?>">Volver a pedidos</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h2>Clientes registrados</h2>
                <div class="tools">
                    <form class="d-flex gap-2" method="get" action="index.php">
                        <input type="hidden" name="r" value="customers">
                        <input class="form-control form-control-sm" type="search" name="q" value="<?= e($q) ?>" placeholder="Razón social o documento…">
                        <button class="btn btn-outline-secondary btn-sm" type="submit">Buscar</button>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Cliente</th><th>Documento</th><th>Contacto</th><th>Pedidos</th><th>Facturado</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                    <?php if (!$customers): ?>
                        <tr><td colspan="7"><div class="empty-state">No hay clientes registrados.</div></td></tr>
                    <?php endif; ?>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td><strong><?= e($c['razon_social']) ?></strong><br><small><?= e($c['direccion'] ?: '') ?></small></td>
                            <td class="mono"><?= e($c['tipo_documento'] . ' ' . $c['numero_documento']) ?></td>
                            <td><small><?= e($c['contacto'] ?: '—') ?><br><?= e($c['telefono'] ?: '') ?> <?= e($c['correo'] ? '· ' . $c['correo'] : '') ?></small></td>
                            <td><?= (int)$c['pedidos'] ?></td>
                            <td><?= e(money((float)$c['facturado'])) ?></td>
                            <td><span class="status-badge <?= $c['estado'] === 'activo' ? 'status-success' : 'status-neutral' ?>"><?= e(ucfirst($c['estado'])) ?></span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('customers', ['id' => $c['id_cliente']])) ?>">Editar</a>
                                    <form method="post" action="<?= e(route('customer_toggle')) ?>" data-confirm="¿Cambiar el estado del cliente?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id_cliente" value="<?= (int)$c['id_cliente'] ?>">
                                        <button class="btn btn-outline-secondary btn-sm" type="submit"><?= $c['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h2><?= $editing ? 'Editar cliente' : 'Nuevo cliente' ?></h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(route('customer_save')) ?>" class="row g-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_cliente" value="<?= $editing ? (int)$customer['id_cliente'] : 0 ?>">
                    <div class="col-5">
                        <label class="form-label">Documento</label>
                        <select class="form-select form-select-sm" name="tipo_documento">
                            <?php foreach (['RUC', 'DNI', 'CE'] as $tipo): ?>
                                <option value="<?= e($tipo) ?>" <?= $editing && $customer['tipo_documento'] === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-7">
                        <label class="form-label">Número</label>
                        <input class="form-control form-control-sm" name="numero_documento" maxlength="20" value="<?= e($editing ? $customer['numero_documento'] : '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Razón social</label>
                        <input class="form-control form-control-sm" name="razon_social" maxlength="150" value="<?= e($editing ? $customer['razon_social'] : '') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Persona de contacto</label>
                        <input class="form-control form-control-sm" name="contacto" maxlength="100" value="<?= e($editing ? (string)$customer['contacto'] : '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Teléfono</label>
                        <input class="form-control form-control-sm" name="telefono" maxlength="30" value="<?= e($editing ? (string)$customer['telefono'] : '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Correo</label>
                        <input class="form-control form-control-sm" type="email" name="correo" maxlength="254" value="<?= e($editing ? (string)$customer['correo'] : '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Dirección</label>
                        <input class="form-control form-control-sm" name="direccion" maxlength="200" value="<?= e($editing ? (string)$customer['direccion'] : '') ?>">
                    </div>
                    <div class="col-12 d-flex gap-2 pt-1">
                        <button class="btn btn-primary btn-sm" type="submit"><?= $editing ? 'Guardar cambios' : 'Registrar cliente' ?></button>
                        <?php if ($editing): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(route('customers')) ?>">Cancelar</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
