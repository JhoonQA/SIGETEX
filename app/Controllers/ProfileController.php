<?php
declare(strict_types=1);

final class ProfileController extends Controller
{
    public function index(): void
    {
        $user = $this->loginRequired();
        $this->view('profile/index', [
            'pageTitle' => 'Mi perfil',
            'account' => User::byId((int)$user['id_usuario']),
            'errors' => [],
            'passwordErrors' => [],
        ]);
    }

    public function save(): void
    {
        $user = $this->loginRequired();
        $this->postOnly();
        $names = $this->text('nombres', 100);
        $surnames = $this->text('apellidos', 100);
        $phone = $this->text('telefono', 30);
        if ($names === '' || $surnames === '') {
            flash('warning', 'Nombres y apellidos son obligatorios.');
            redirect('profile');
        }
        $this->db()->prepare('UPDATE usuarios SET nombres = ?, apellidos = ?, telefono = ? WHERE id_usuario = ?')
            ->execute([$names, $surnames, $phone ?: null, (int)$user['id_usuario']]);
        $_SESSION['user']['nombres'] = $names;
        $_SESSION['user']['apellidos'] = $surnames;
        $_SESSION['user']['nombre_mostrar'] = trim($names . ' ' . $surnames);
        audit_event((int)$user['id_usuario'], 'actualizar_perfil', 'usuarios', (int)$user['id_usuario']);
        flash('success', 'Perfil actualizado.');
        redirect('profile');
    }

    public function password(): void
    {
        $user = $this->loginRequired();
        $this->postOnly();
        $current = (string)($_POST['contrasena_actual'] ?? '');
        $new = (string)($_POST['contrasena_nueva'] ?? '');
        $confirm = (string)($_POST['confirmar_contrasena'] ?? '');
        $account = User::byEmail((string)$user['correo']);
        if (!$account || !password_verify($current, (string)$account['contrasena_hash'])) {
            flash('danger', 'La contraseña actual no es correcta.');
            redirect('profile');
        }
        $error = AuthValidation::validatePassword($new);
        if ($error) {
            flash('warning', $error);
            redirect('profile');
        }
        if ($new !== $confirm) {
            flash('warning', 'La confirmación no coincide con la nueva contraseña.');
            redirect('profile');
        }
        $this->db()->prepare('UPDATE usuarios SET contrasena_hash = ? WHERE id_usuario = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), (int)$user['id_usuario']]);
        audit_event((int)$user['id_usuario'], 'cambiar_contrasena', 'usuarios', (int)$user['id_usuario']);
        flash('success', 'Contraseña actualizada.');
        redirect('profile');
    }
}
