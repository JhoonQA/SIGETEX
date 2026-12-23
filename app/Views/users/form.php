<?php $editing = $account !== null; ?>
<div class="d-flex align-items-center gap-2 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1"><?= $editing ? 'Editar usuario' : 'Nuevo usuario' ?></h1>
        <div class="small-note"><?= $editing ? 'Cuenta de ' . e($account['nombres'] . ' ' . $account['apellidos']) : 'La contraseña debe tener al menos 12 caracteres, con mayúscula, minúscula y número.' ?></div>
    </div>
    <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(route('users')) ?>">Volver</a>
</div>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width: 760px">
    <div class="card-body">
        <form method="post" action="<?= e(route('user_save')) ?>" class="row g-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id_usuario" value="<?= $editing ? (int)$account['id_usuario'] : 0 ?>">
            <div class="col-md-6">
                <label class="form-label">Nombres</label>
                <input class="form-control" name="nombres" maxlength="100" required value="<?= e($editing ? $account['nombres'] : '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos</label>
                <input class="form-control" name="apellidos" maxlength="100" required value="<?= e($editing ? $account['apellidos'] : '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo</label>
                <input class="form-control" type="email" name="correo" maxlength="254" required value="<?= e($editing ? $account['correo'] : '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input class="form-control" name="telefono" maxlength="30" value="<?= e($editing ? (string)$account['telefono'] : '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Rol</label>
                <select class="form-select" name="rol" required>
                    <?php foreach (['administrador', 'vendedor', 'almacen', 'operario'] as $role): ?>
                        <option value="<?= e($role) ?>" <?= $editing && $account['rol'] === $role ? 'selected' : '' ?>><?= e(role_label($role)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Contraseña <?= $editing ? '(dejar vacío para mantener)' : '' ?></label>
                <div class="input-group">
                    <input class="form-control" type="password" name="contrasena" id="contrasena" maxlength="72" <?= $editing ? '' : 'required' ?>>
                    <button class="btn btn-outline-secondary" type="button" data-password-toggle="contrasena">Ver</button>
                </div>
            </div>
            <div class="col-12 d-flex gap-2 pt-1">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear usuario' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(route('users')) ?>">Cancelar</a>
            </div>
        </form>
    </div>
</div>
