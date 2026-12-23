<?php $me = current_user(); ?>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Usuarios y roles</h1>
        <div class="small-note">Cuentas del personal del taller y sus permisos.</div>
    </div>
    <div class="ms-auto d-flex gap-2">
        <form class="d-flex gap-2" method="get" action="index.php">
            <input type="hidden" name="r" value="users">
            <input class="form-control form-control-sm" type="search" name="q" value="<?= e($q) ?>" placeholder="Correo o nombre…">
            <button class="btn btn-outline-secondary btn-sm" type="submit">Buscar</button>
        </form>
        <a class="btn btn-primary btn-sm" href="<?= e(route('user_create')) ?>">Nuevo usuario</a>
    </div>
</div>

<div class="card">
    <div class="card-header"><h2>Cuentas registradas</h2><div class="tools"><span class="status-badge status-neutral">4 roles: administrador, vendedor, almacén, operario</span></div></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Usuario</th><th>Correo</th><th>Rol</th><th>Teléfono</th><th>Estado</th><th>Último acceso</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= e($u['nombres'] . ' ' . $u['apellidos']) ?></strong><br><small>Alta: <?= e(format_date($u['fecha_registro'])) ?></small></td>
                    <td><?= e($u['correo']) ?></td>
                    <td><span class="status-badge status-purple"><?= e(role_label($u['rol'])) ?></span></td>
                    <td><?= e($u['telefono'] ?: '—') ?></td>
                    <td><span class="status-badge <?= $u['estado'] === 'activo' ? 'status-success' : 'status-neutral' ?>"><?= e(ucfirst($u['estado'])) ?></span></td>
                    <td><?= e($u['ultimo_acceso'] ? format_datetime($u['ultimo_acceso']) : 'Nunca') ?></td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a class="btn btn-outline-secondary btn-sm" href="<?= e(route('user_edit', ['id' => $u['id_usuario']])) ?>">Editar</a>
                            <?php if ((int)$u['id_usuario'] !== (int)$me['id_usuario']): ?>
                                <form method="post" action="<?= e(route('user_toggle')) ?>" data-confirm="¿Cambiar el estado de este usuario?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_usuario" value="<?= (int)$u['id_usuario'] ?>">
                                    <button class="btn btn-outline-secondary btn-sm" type="submit"><?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
