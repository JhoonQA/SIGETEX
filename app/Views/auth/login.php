<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="auth-card">
    <div class="auth-card-heading">
        <span class="eyebrow">Acceso del personal del taller</span>
        <h1>Inicie sesión en SIGETEX</h1>
        <p>Gestione el inventario, los pedidos y la producción del taller desde un solo espacio.</p>
    </div>
    <form class="auth-form" method="post" action="<?= e(route('login')) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="correo">Correo</label>
            <input class="form-control form-control-lg" type="email" id="correo" name="correo"
                   value="<?= e($oldEmail) ?>" autocomplete="email" maxlength="254" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="contrasena">Contraseña</label>
            <div style="position:relative">
                <input class="form-control form-control-lg" type="password" id="contrasena"
                       name="contrasena" autocomplete="current-password" maxlength="72" required
                       style="padding-right:48px">
                <button class="btn btn-sm position-absolute" type="button"
                        data-password-toggle="contrasena" aria-label="Mostrar contraseña"
                        aria-pressed="false"
                        style="right:5px;top:50%;transform:translateY(-50%);border:0;background:transparent">
                    Ver
                </button>
            </div>
        </div>
        <div class="auth-form-meta">
            <span>Solo cuentas activas del taller.</span>
            <span>Sesión con validación CSRF.</span>
        </div>
        <button class="btn btn-primary w-100 auth-submit" type="submit">Ingresar al sistema</button>
    </form>

    <div class="demo-box">
        <strong>Acceso de demostración</strong><br>
        Administración: <code>admin@sigetex.test</code><br>
        Vendedor: <code>vendedor@sigetex.test</code> · Almacén: <code>almacen@sigetex.test</code><br>
        Operario: <code>operario1@sigetex.test</code><br>
        Contraseña: <code>Sigetex2026!</code>
    </div>
</div>
<p class="text-center small-note mt-3">¿Olvidó su contraseña? Contacte con la administración del taller.</p>
