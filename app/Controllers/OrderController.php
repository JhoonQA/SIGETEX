<?php
declare(strict_types=1);

final class OrderController extends Controller
{
    public function index(): void
    {
        $this->loginRequired();
        $status = $this->textParam('estado', 20);
        $q = $this->textParam('q');
        $this->view('orders/index', [
            'pageTitle' => 'Pedidos y clientes',
            'orders' => Order::listFiltered($status, $q),
            'counts' => Order::countsByStatus(),
            'status' => $status,
            'q' => $q,
            'overdue' => Order::overdue(),
            'billed' => Order::totalBilled(30),
        ]);
    }

    public function create(): void
    {
        $this->roleRequired('administrador', 'vendedor');
        $this->view('orders/form', [
            'pageTitle' => 'Nuevo pedido',
            'customers' => Customer::listAll(),
            'old' => [],
            'errors' => [],
        ]);
    }

    public function show(): void
    {
        $this->loginRequired();
        $order = Order::byId($this->intParam('id'));
        if (!$order) {
            $this->notFound('El pedido solicitado no existe.');
        }
        $stmt = $this->db()->prepare('SELECT * FROM ordenes_trabajo WHERE id_pedido = ? ORDER BY id_orden');
        $stmt->execute([(int)$order['id_pedido']]);
        $this->view('orders/show', [
            'pageTitle' => 'Pedido ' . $order['codigo'],
            'order' => $order,
            'items' => Order::items((int)$order['id_pedido']),
            'workOrders' => $stmt->fetchAll(),
            'transitions' => Order::TRANSITIONS[$order['estado']] ?? [],
        ]);
    }

    public function save(): void
    {
        $user = $this->roleRequired('administrador', 'vendedor');
        $this->postOnly();
        $customerId = $this->intPost('id_cliente');
        $promised = $this->text('fecha_prometida', 10);
        $note = $this->text('observacion', 500);
        $items = [];
        $descriptions = (array)($_POST['descripcion'] ?? []);
        foreach ($descriptions as $i => $description) {
            $description = trim((string)$description);
            $amount = (float)str_replace(',', '.', (string)($_POST['cantidad'][$i] ?? '0'));
            $price = (float)str_replace(',', '.', (string)($_POST['precio_unitario'][$i] ?? '0'));
            if ($description === '' || $amount <= 0) {
                continue;
            }
            $items[] = [
                'descripcion' => mb_substr($description, 0, 150),
                'cantidad' => $amount,
                'talla' => mb_substr(trim((string)($_POST['talla'][$i] ?? '')), 0, 15),
                'color' => mb_substr(trim((string)($_POST['color'][$i] ?? '')), 0, 30),
                'precio_unitario' => max(0.0, $price),
            ];
        }
        $errors = [];
        if ($customerId <= 0 || !Customer::byId($customerId)) {
            $errors[] = 'Seleccione un cliente registrado.';
        }
        if ($promised === '' || !strtotime($promised)) {
            $errors[] = 'Indique la fecha prometida de entrega.';
        }
        if (!$items) {
            $errors[] = 'Registre al menos una prenda con descripción y cantidad.';
        }
        if ($errors) {
            $this->view('orders/form', [
                'pageTitle' => 'Nuevo pedido',
                'customers' => Customer::listAll(),
                'old' => ['id_cliente' => $customerId, 'fecha_prometida' => $promised, 'observacion' => $note, 'items' => $items],
                'errors' => $errors,
            ]);
            return;
        }
        $id = Order::create(['id_cliente' => $customerId, 'fecha_prometida' => $promised, 'observacion' => $note], $items, (int)$user['id_usuario']);
        audit_event((int)$user['id_usuario'], 'crear_pedido', 'pedidos', $id, ['items' => count($items)]);
        flash('success', 'Pedido registrado correctamente.');
        redirect('order_show', ['id' => $id]);
    }

    public function status(): void
    {
        $user = $this->roleRequired('administrador', 'vendedor');
        $this->postOnly();
        $id = $this->intPost('id_pedido');
        $status = $this->text('estado', 20);
        try {
            Order::changeStatus($id, $status, (int)$user['id_usuario']);
            flash('success', 'El pedido pasó a "' . status_label($status) . '".');
        } catch (Throwable $exception) {
            flash('danger', $exception->getMessage());
        }
        redirect('order_show', ['id' => $id]);
    }

    public function customers(): void
    {
        $this->roleRequired('administrador', 'vendedor');
        $edit = $this->intParam('id');
        $this->view('orders/customers', [
            'pageTitle' => 'Clientes',
            'customers' => Customer::listAll($this->textParam('q')),
            'customer' => $edit > 0 ? Customer::byId($edit) : null,
            'q' => $this->textParam('q'),
        ]);
    }

    public function customer_save(): void
    {
        $user = $this->roleRequired('administrador', 'vendedor');
        $this->postOnly();
        $id = $this->intPost('id_cliente');
        $data = [
            'tipo_documento' => $this->text('tipo_documento', 15) ?: 'RUC',
            'numero_documento' => $this->text('numero_documento', 20),
            'razon_social' => $this->text('razon_social', 150),
            'contacto' => $this->text('contacto', 100),
            'telefono' => $this->text('telefono', 30),
            'correo' => mb_strtolower($this->text('correo', 254)),
            'direccion' => $this->text('direccion', 200),
        ];
        if ($data['numero_documento'] === '' || $data['razon_social'] === '') {
            flash('warning', 'El documento y el nombre del cliente son obligatorios.');
            redirect('customers');
        }
        if ($data['correo'] !== '' && AuthValidation::validateEmail($data['correo']) !== null) {
            flash('warning', 'El correo del cliente no es válido.');
            redirect('customers');
        }
        try {
            $savedId = Customer::save($data, $id > 0 ? $id : null);
            audit_event((int)$user['id_usuario'], $id > 0 ? 'editar_cliente' : 'crear_cliente', 'clientes', $savedId);
            flash('success', $id > 0 ? 'Cliente actualizado.' : 'Cliente registrado.');
        } catch (Throwable $exception) {
            flash('danger', str_contains($exception->getMessage(), 'Duplicate')
                ? 'Ya existe un cliente con ese documento.'
                : 'No se pudo guardar el cliente: ' . $exception->getMessage());
        }
        redirect('customers');
    }

    public function customer_toggle(): void
    {
        $user = $this->roleRequired('administrador', 'vendedor');
        $this->postOnly();
        $id = $this->intPost('id_cliente');
        Customer::toggle($id);
        audit_event((int)$user['id_usuario'], 'cambiar_estado_cliente', 'clientes', $id);
        flash('success', 'Estado del cliente actualizado.');
        redirect('customers');
    }
}
