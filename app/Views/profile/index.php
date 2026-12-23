<?php $user = current_user(); ?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Mi perfil</h1>
        <div class="small-note">Datos de la cuenta y seguridad de acceso.</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2>Datos personales</h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(route('profile_save')) ?>" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label class="form-label">Nombres</label>
                        <input class="form-control" name="nombres" maxlength="100" required value="<?= e($account['nombres']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Apellidos</label>
                        <input class="form-control" name="apellidos" maxlength="100" required value="<?= e($account['apellidos']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input class="form-control" name="telefono" maxlength="30" value="<?= e((string)$account['telefono']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo (no editable)</label>
                        <input class="form-control" value="<?= e($account['correo']) ?>" disabled>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Guardar datos</button>
                    </div>
                </form>
                <div class="divider"></div>
                <ul class="list-clean">
                    <li class="d-flex justify-content-between"><span class="small-note">Rol</span><span class="status-badge status-purple"><?= e(role_label($account['rol'])) ?></span></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Estado</span><span class="status-badge <?= $account['estado'] === 'activo' ? 'status-success' : 'status-neutral' ?>"><?= e(ucfirst($account['estado'])) ?></span></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Fecha de alta</span><strong><?= e(format_date($account['fecha_registro'])) ?></strong></li>
                    <li class="d-flex justify-content-between"><span class="small-note">Último acceso</span><strong><?= e($account['ultimo_acceso'] ? format_datetime($account['ultimo_acceso']) : 'Nunca') ?></strong></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h2>Cambiar contraseña</h2></div>
            <div class="card-body">
                <form method="post" action="<?= e(route('password_save')) ?>" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-12">
                        <label class="form-label">Contraseña actual</label>
                        <input class="form-control" type="password" name="contrasena_actual" maxlength="72" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nueva contraseña</label>
                        <input class="form-control" type="password" name="contrasena_nueva" maxlength="72" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmar nueva contraseña</label>
                        <input class="form-control" type="password" name="confirmar_contrasena" maxlength="72" required>
                    </div>
                    <div class="col-12">
                        <div class="small-note mb-2">Mínimo 12 caracteres, con mayúscula, minúscula y número.</div>
                        <button class="btn btn-primary" type="submit">Actualizar contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
