<?php
declare(strict_types=1);

final class MovementController extends Controller
{
    public function index(): void
    {
        $this->roleRequired('administrador', 'almacen');
        $type = $this->textParam('tipo', 20);
        $q = $this->textParam('q');
        $from = $this->textParam('desde', 10);
        $to = $this->textParam('hasta', 10);
        $this->view('movements/index', [
            'pageTitle' => 'Movimientos de inventario',
            'movements' => Movement::listFiltered($type, $q, $from, $to),
            'type' => $type,
            'q' => $q,
            'from' => $from,
            'to' => $to,
            'entradas' => Movement::countByType('entrada'),
            'salidas' => Movement::countByType('salida'),
            'ajustes' => Movement::countByType('ajuste'),
        ]);
    }

    public function create(): void
    {
        $this->roleRequired('administrador', 'almacen');
        $this->view('movements/form', [
            'pageTitle' => 'Registrar movimiento',
            'supplies' => Supply::listFiltered(),
            'orders' => Order::listFiltered('en_produccion'),
            'types' => Movement::TYPES,
            'old' => [],
            'errors' => [],
        ]);
    }

    public function save(): void
    {
        $user = $this->roleRequired('administrador', 'almacen');
        $this->postOnly();
        $supplyId = $this->intPost('id_insumo');
        $type = $this->text('tipo', 20);
        $amount = $this->floatPost('cantidad');
        $reason = $this->text('motivo', 150);
        $orderId = $this->intPost('id_pedido');
        $note = $this->text('observacion', 500);
        $errors = [];
        $supply = $supplyId > 0 ? Supply::byId($supplyId) : null;
        if (!$supply) {
            $errors[] = 'Seleccione un insumo válido.';
        }
        if (!in_array($type, Movement::TYPES, true)) {
            $errors[] = 'Seleccione el tipo de movimiento.';
        }
        if ($type !== 'ajuste' && $amount <= 0) {
            $errors[] = 'La cantidad debe ser mayor que cero.';
        }
        if ($reason === '') {
            $errors[] = 'Indique el motivo del movimiento.';
        }
        if ($errors) {
            $this->view('movements/form', [
                'pageTitle' => 'Registrar movimiento',
                'supplies' => Supply::listFiltered(),
                'orders' => Order::listFiltered('en_produccion'),
                'types' => Movement::TYPES,
                'old' => ['id_insumo' => $supplyId, 'tipo' => $type, 'cantidad' => $amount, 'motivo' => $reason, 'id_pedido' => $orderId, 'observacion' => $note],
                'errors' => $errors,
            ]);
            return;
        }
        try {
            Movement::register($supplyId, $type, $amount, $reason, (int)$user['id_usuario'], $orderId > 0 ? $orderId : null, $note);
            audit_event((int)$user['id_usuario'], 'movimiento_inventario', 'movimientos_inventario', null, ['id_insumo' => $supplyId, 'tipo' => $type, 'cantidad' => $amount]);
            flash('success', 'Movimiento registrado y stock actualizado.');
            redirect('movements');
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage());
            redirect('movement_create');
        }
    }
}
