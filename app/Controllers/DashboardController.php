<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->loginRequired();
        $summary = Indicator::summary();
        $board = in_array($user['rol'], ['administrador', 'operario'], true) ? WorkOrder::board() : [];
        $recentMovements = in_array($user['rol'], ['administrador', 'almacen'], true) ? Movement::recent(6) : [];
        $notifications = Notification::listFor((int)$user['id_usuario'], 6);
        $this->view('dashboard/index', [
            'pageTitle' => 'Panel de control',
            'summary' => $summary,
            'board' => $board,
            'recentMovements' => $recentMovements,
            'notifications' => $notifications,
            'lowStock' => Supply::lowStock(),
            'weekly' => Order::weeklyCompliance(4),
        ]);
    }
}
