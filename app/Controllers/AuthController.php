<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->user()) {
            redirect('dashboard');
        }
        $errors = [];
        $email = '';
        if ($this->isPost()) {
            $this->postOnly();
            $email = mb_strtolower($this->text('correo', 254));
            $password = (string)($_POST['contrasena'] ?? '');
            $emailError = AuthValidation::validateEmail($email);
            $passwordError = AuthValidation::validatePasswordForLogin($password);
            if ($emailError) {
                $errors[] = $emailError;
            }
            if ($passwordError) {
                $errors[] = $passwordError;
            }
            if (!$errors) {
                $user = User::byEmail($email);
                if (!$user || !password_verify($password, (string)$user['contrasena_hash'])) {
                    $errors[] = 'No se pudo iniciar sesión con esas credenciales.';
                } elseif ($user['estado'] !== 'activo') {
                    $errors[] = 'La cuenta no está activa. Contacte con la administración del taller.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id_usuario' => (int)$user['id_usuario'],
                        'correo' => $user['correo'],
                        'rol' => $user['rol'],
                        'nombres' => $user['nombres'],
                        'apellidos' => $user['apellidos'],
                        'estado' => $user['estado'],
                        'nombre_mostrar' => User::displayName($user),
                        'fecha_registro' => $user['fecha_registro'] ?? null,
                    ];
                    User::touchAccess((int)$user['id_usuario']);
                    audit_event((int)$user['id_usuario'], 'inicio_sesion', 'usuarios', (int)$user['id_usuario']);
                    flash('success', 'Sesión iniciada correctamente.');
                    redirect('dashboard');
                }
            }
        }
        $this->view('auth/login', [
            'pageTitle' => 'Iniciar sesión',
            'errors' => $errors,
            'oldEmail' => $email,
        ], 'auth');
    }

    public function logout(): void
    {
        $this->postOnly();
        $user = $this->user();
        if ($user) {
            audit_event((int)$user['id_usuario'], 'cerrar_sesion', 'usuarios', (int)$user['id_usuario']);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: index.php?r=login');
        exit;
    }
}
