<?php
declare(strict_types=1);

final class InventoryController extends Controller
{
    public function index(): void
    {
        $this->loginRequired();
        $q = $this->textParam('q');
        $category = $this->intParam('categoria');
        $location = $this->intParam('ubicacion');
        $lowOnly = ($_GET['bajo'] ?? '') === '1';
        $this->view('inventory/index', [
            'pageTitle' => 'Inventario',
            'supplies' => Supply::listFiltered($q, $category, $location, $lowOnly),
            'categories' => Supply::categories(),
            'locations' => Supply::locations(),
            'q' => $q,
            'category' => $category,
            'location' => $location,
            'lowOnly' => $lowOnly,
            'countAll' => Supply::countAll(),
            'countLow' => Supply::countLow(),
            'countCritical' => Supply::countCritical(),
            'value' => Supply::stockValue(),
            'accuracy' => Count::exactitud(),
        ]);
    }

    public function create(): void
    {
        $this->roleRequired('administrador', 'almacen');
        $this->view('inventory/form', [
            'pageTitle' => 'Nuevo insumo',
            'supply' => null,
            'categories' => Supply::categories(),
            'locations' => Supply::locations(),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function edit(): void
    {
        $this->roleRequired('administrador', 'almacen');
        $supply = Supply::byId($this->intParam('id'));
        if (!$supply) {
            $this->notFound('El insumo solicitado no existe.');
        }
        $this->view('inventory/form', [
            'pageTitle' => 'Editar insumo',
            'supply' => $supply,
            'categories' => Supply::categories(),
            'locations' => Supply::locations(),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function save(): void
    {
        $user = $this->roleRequired('administrador', 'almacen');
        $this->postOnly();
        $id = $this->intPost('id_insumo');
        $data = [
            'nombre' => $this->text('nombre', 120),
            'id_categoria' => $this->intPost('id_categoria'),
            'id_ubicacion' => $this->intPost('id_ubicacion'),
            'unidad_medida' => $this->text('unidad_medida', 20),
            'stock_actual' => $this->floatPost('stock_actual'),
            'stock_minimo' => $this->floatPost('stock_minimo'),
            'costo_unitario' => $this->floatPost('costo_unitario'),
        ];
        $errors = [];
        if ($data['nombre'] === '') {
            $errors[] = 'Indique el nombre del insumo.';
        }
        if ($data['id_categoria'] <= 0) {
            $errors[] = 'Seleccione una categoría.';
        }
        if ($data['unidad_medida'] === '') {
            $errors[] = 'Indique la unidad de medida (metros, conos, unidades…).';
        }
        if ($errors) {
            $this->view('inventory/form', [
                'pageTitle' => $id > 0 ? 'Editar insumo' : 'Nuevo insumo',
                'supply' => $id > 0 ? Supply::byId($id) : null,
                'categories' => Supply::categories(),
                'locations' => Supply::locations(),
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }
        if ($id > 0) {
            Supply::update($id, $data);
            audit_event((int)$user['id_usuario'], 'editar_insumo', 'insumos', $id, ['nombre' => $data['nombre']]);
            flash('success', 'Insumo actualizado.');
        } else {
            $newId = Supply::create($data);
            audit_event((int)$user['id_usuario'], 'crear_insumo', 'insumos', $newId, ['nombre' => $data['nombre']]);
            flash('success', 'Insumo registrado con su código interno.');
        }
        redirect('inventory');
    }

    public function toggle(): void
    {
        $user = $this->roleRequired('administrador', 'almacen');
        $this->postOnly();
        $id = $this->intPost('id_insumo');
        Supply::toggle($id);
        audit_event((int)$user['id_usuario'], 'cambiar_estado_insumo', 'insumos', $id);
        flash('success', 'Estado del insumo actualizado.');
        redirect('inventory');
    }

    public function label(): void
    {
        $this->loginRequired();
        $supply = Supply::byId($this->intParam('id'));
        if (!$supply) {
            $this->notFound('El insumo solicitado no existe.');
        }
        $this->view('labels/index', ['pageTitle' => 'Etiqueta', 'supplies' => [$supply]], 'print');
    }

    public function labels(): void
    {
        $this->loginRequired();
        $this->view('labels/index', ['pageTitle' => 'Etiquetas QR', 'supplies' => Supply::listFiltered('', 0, 0, false)], 'print');
    }

    public function conteo(): void
    {
        $this->roleRequired('administrador', 'almacen');
        $this->view('inventory/conteo', [
            'pageTitle' => 'Conteo de inventario',
            'supplies' => Count::pendingList(),
            'recent' => Count::recent(12),
            'accuracy' => Count::exactitud(),
        ]);
    }

    public function conteo_save(): void
    {
        $user = $this->roleRequired('administrador', 'almacen');
        $this->postOnly();
        $physical = [];
        foreach ((array)($_POST['fisico'] ?? []) as $id => $value) {
            $value = trim((string)$value);
            if ($value !== '' && is_numeric(str_replace(',', '.', $value))) {
                $physical[(int)$id] = (float)str_replace(',', '.', $value);
            }
        }
        if (!$physical) {
            flash('warning', 'Ingrese al menos un conteo físico.');
            redirect('conteo');
        }
        try {
            $result = Count::registerBulk($physical, (int)$user['id_usuario']);
            audit_event((int)$user['id_usuario'], 'conteo_inventario', 'conteos_inventario', null, $result);
            flash('success', 'Conteo registrado: ' . $result['contados'] . ' insumos y ' . $result['diferencias'] . ' diferencias ajustadas.');
        } catch (Throwable $exception) {
            flash('danger', 'No se pudo registrar el conteo: ' . $exception->getMessage());
        }
        redirect('conteo');
    }
}
