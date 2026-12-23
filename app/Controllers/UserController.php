<?php
declare(strict_types=1);

final class UserController extends Controller
{
    public function index(): void
    {
        $this->roleRequired('administrador');
        $this->view('users/index', [
            'pageTitle' => 'Usuarios y roles',
            'users' => User::listAll($this->textParam('q')),
            'q' => $this->textParam('q'),
        ]);
    }

    public function create(): void
    {
        $this->roleRequired('administrador');
        $this->view('users/form', [
            'pageTitle' => 'Nuevo usuario',
            'account' => null,
            'errors' => [],
        ]);
    }

    public function edit(): void
    {
        $this->roleRequired('administrador');
        $account = User::byId($this->intParam('id'));
        if (!$account) {
            $this->notFound('El usuario solicitado no existe.');
        }
        $this->view('users/form', [
            'pageTitle' => 'Editar usuario',
            'account' => $account,
            'errors' => [],
        ]);
    }

    public function save(): void
    {
        $admin = $this->roleRequired('administrador');
        $this->postOnly();
        $id = $this->intPost('id_usuario');
        $role = $this->text('rol', 20);
        $email = mb_strtolower($this->text('correo', 254));
        $names = $this->text('nombres', 100);
        $surnames = $this->text('apellidos', 100);
        $phone = $this->text('telefono', 30);
        $password = (string)($_POST['contrasena'] ?? '');
        $errors = [];
        if (User::roleId($role) === null) {
            $errors[] = 'Seleccione un rol válido.';
        }
        $emailError = AuthValidation::validateEmail($email);
        if ($emailError) {
            $errors[] = $emailError;
        }
        if ($names === '' || $surnames === '') {
            $errors[] = 'Complete nombres y apellidos.';
        }
        $existing = User::byEmail($email);
        if ($existing && (int)$existing['id_usuario'] !== $id) {
            $errors[] = 'Ya existe un usuario con ese correo.';
        }
        if ($id === 0 || $password !== '') {
            $passwordError = AuthValidation::validatePassword($password);
            if ($passwordError) {
                $errors[] = $passwordError;
            }
        }
        if ($errors) {
            $this->view('users/form', [
                'pageTitle' => $id > 0 ? 'Editar usuario' : 'Nuevo usuario',
                'account' => $id > 0 ? User::byId($id) : null,
                'errors' => $errors,
            ]);
            return;
        }
        $data = [
            'id_rol' => User::roleId($role),
            'correo' => $email,
            'nombres' => $names,
            'apellidos' => $surnames,
            'telefono' => $phone,
            'contrasena_hash' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null,
        ];
        $savedId = User::save($data, $id > 0 ? $id : null);
        audit_event((int)$admin['id_usuario'], $id > 0 ? 'editar_usuario' : 'crear_usuario', 'usuarios', $savedId, ['rol' => $role]);
        flash('success', $id > 0 ? 'Usuario actualizado.' : 'Usuario creado.');
        redirect('users');
    }

    public function toggle(): void
    {
        $admin = $this->roleRequired('administrador');
        $this->postOnly();
        $id = $this->intPost('id_usuario');
        if ($id === (int)$admin['id_usuario']) {
            flash('warning', 'No puede desactivar su propia cuenta.');
            redirect('users');
        }
        User::toggle($id);
        audit_event((int)$admin['id_usuario'], 'cambiar_estado_usuario', 'usuarios', $id);
        flash('success', 'Estado del usuario actualizado.');
        redirect('users');
    }
}
