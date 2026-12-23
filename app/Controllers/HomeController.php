<?php
declare(strict_types=1);

final class HomeController extends Controller
{
    public function index(): void
    {
        $summary = null;
        try {
            $summary = [
                'pedidos' => Order::openCount(),
                'insumos' => Supply::countAll(),
                'stock_bajo' => Supply::countLow(),
                'clientes' => Customer::count(),
            ];
        } catch (Throwable $exception) {
            $summary = null;
        }
        $this->view('home/index', [
            'pageTitle' => 'Inicio',
            'summary' => $summary,
        ], 'public');
    }
}
