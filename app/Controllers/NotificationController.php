<?php
declare(strict_types=1);

final class NotificationController extends Controller
{
    public function index(): void
    {
        $user = $this->loginRequired();
        $this->view('notifications/index', [
            'pageTitle' => 'Notificaciones',
            'items' => Notification::listFor((int)$user['id_usuario']),
        ]);
    }

    public function read(): void
    {
        $user = $this->loginRequired();
        $this->postOnly();
        Notification::markRead($this->intPost('id_notificacion'), (int)$user['id_usuario']);
        redirect('notifications');
    }

    public function read_all(): void
    {
        $user = $this->loginRequired();
        $this->postOnly();
        Notification::markAll((int)$user['id_usuario']);
        flash('success', 'Todas las notificaciones se marcaron como leídas.');
        redirect('notifications');
    }
}
