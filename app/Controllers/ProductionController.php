<?php
declare(strict_types=1);

final class ProductionController extends Controller
{
    public function index(): void
    {
        $this->roleRequired('administrador', 'operario');
        $this->view('production/index', [
            'pageTitle' => 'Producción',
            'board' => WorkOrder::board(),
            'load' => WorkOrder::operatorLoad(),
            'operators' => User::operators(),
            'stages' => WorkOrder::STAGES,
            'statuses' => WorkOrder::STATUSES,
            'activeCount' => WorkOrder::countActive(),
            'unassigned' => WorkOrder::unassignedCount(),
            'operatorCount' => WorkOrder::operatorCount(),
            'productivity' => WorkOrder::productivity(),
        ]);
    }

    public function create(): void
    {
        $user = $this->roleRequired('administrador');
        $this->postOnly();
        $orderId = $this->intPost('id_pedido');
        $hours = $this->floatPost('horas_estimadas');
        $stage = $this->text('etapa', 20) ?: 'corte';
        try {
            $id = WorkOrder::createForOrder($orderId, $hours > 0 ? $hours : 2.0, $stage, (int)$user['id_usuario']);
            audit_event((int)$user['id_usuario'], 'crear_orden_trabajo', 'ordenes_trabajo', $id, ['id_pedido' => $orderId]);
            flash('success', 'Orden de trabajo generada.');
            redirect('order_show', ['id' => $orderId]);
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage());
            redirect('order_show', ['id' => $orderId]);
        }
    }

    public function assign(): void
    {
        $user = $this->roleRequired('administrador');
        $this->postOnly();
        $id = $this->intPost('id_orden');
        $operatorId = $this->intPost('id_operario');
        try {
            if ($operatorId <= 0) {
                throw new RuntimeException('Seleccione un operario.');
            }
            WorkOrder::assign($id, $operatorId, (int)$user['id_usuario']);
            notify_user($operatorId, 'produccion', 'Se le asignó una nueva orden de trabajo.', 'ordenes_trabajo', $id);
            flash('success', 'Operario asignado a la orden.');
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage());
        }
        redirect('production');
    }

    public function advance(): void
    {
        $user = $this->roleRequired('administrador', 'operario');
        $this->postOnly();
        $id = $this->intPost('id_orden');
        $stage = $this->text('etapa', 20);
        $status = $this->text('estado', 20);
        $order = WorkOrder::byId($id);
        if (!$order) {
            flash('danger', 'La orden no existe.');
            redirect('production');
        }
        if ($user['rol'] === 'operario' && (int)$order['id_operario'] !== (int)$user['id_usuario']) {
            flash('danger', 'Solo puede actualizar las órdenes que tiene asignadas.');
            redirect('production');
        }
        try {
            WorkOrder::advance($id, $stage, $status, (int)$user['id_usuario']);
            flash('success', 'Orden actualizada.');
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage());
        }
        redirect('production');
    }

    public function times(): void
    {
        $this->roleRequired('administrador', 'operario');
        $this->view('production/times', [
            'pageTitle' => 'Tiempos estándar',
            'times' => WorkOrder::times(),
        ]);
    }

    public function times_save(): void
    {
        $user = $this->roleRequired('administrador');
        $this->postOnly();
        $operation = $this->text('operacion', 80);
        $minutes = $this->floatPost('minutos');
        $samples = $this->intPost('muestras');
        if ($operation === '' || $minutes <= 0) {
            flash('warning', 'Complete la operación y un tiempo mayor que cero.');
            redirect('times');
        }
        WorkOrder::saveTime($operation, $minutes, $samples, (int)$user['id_usuario']);
        flash('success', 'Tiempo estándar registrado.');
        redirect('times');
    }
}
