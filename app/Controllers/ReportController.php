<?php
declare(strict_types=1);

final class ReportController extends Controller
{
    public function index(): void
    {
        $user = $this->roleRequired('administrador', 'vendedor', 'almacen');
        $this->view('reports/index', [
            'pageTitle' => 'Reportes',
            'summary' => Indicator::summary(),
            'kpiRows' => Indicator::kpiRows(),
            'backups' => $user['rol'] === 'administrador' ? Backup::listRecent(10) : [],
            'audit' => $user['rol'] === 'administrador' ? $this->recentAudit() : [],
        ]);
    }

    public function export(): void
    {
        $this->roleRequired('administrador', 'vendedor', 'almacen');
        $type = $this->textParam('tipo', 20);
        $stamp = date('Ymd_His');
        match ($type) {
            'inventario' => $this->exportInventory($stamp),
            'pedidos' => $this->exportOrders($stamp),
            'produccion' => $this->exportProduction($stamp),
            'movimientos' => $this->exportMovements($stamp),
            'kpi' => $this->exportKpi($stamp),
            default => $this->notFound('La exportación solicitada no existe.'),
        };
    }

    private function exportInventory(string $stamp): never
    {
        $rows = [];
        foreach (Supply::listFiltered() as $s) {
            $rows[] = [$s['codigo'], $s['nombre'], $s['categoria'], $s['ubicacion_codigo'] ?? '—',
                $s['stock_actual'], $s['unidad_medida'], $s['stock_minimo'], $s['costo_unitario'],
                (float)$s['stock_actual'] * (float)$s['costo_unitario'], $s['estado']];
        }
        export_csv('inventario_' . $stamp . '.csv',
            ['Código', 'Insumo', 'Categoría', 'Ubicación', 'Stock', 'Unidad', 'Mínimo', 'Costo unitario', 'Valor', 'Estado'],
            $rows);
    }

    private function exportOrders(string $stamp): never
    {
        $rows = [];
        foreach (Order::listFiltered() as $o) {
            $rows[] = [$o['codigo'], $o['cliente'], format_date($o['fecha_pedido']),
                format_date($o['fecha_prometida']), $o['fecha_entrega'] ? format_date($o['fecha_entrega']) : '—',
                $o['estado'], $o['items'], $o['prendas'], number_format((float)$o['total'], 2, '.', '')];
        }
        export_csv('pedidos_' . $stamp . '.csv',
            ['Código', 'Cliente', 'Fecha del pedido', 'Fecha prometida', 'Fecha de entrega', 'Estado', 'Líneas', 'Prendas', 'Total'],
            $rows);
    }

    private function exportProduction(string $stamp): never
    {
        $rows = [];
        foreach (WorkOrder::listActive() as $o) {
            $rows[] = [$o['codigo'], $o['pedido_codigo'], $o['cliente'], $o['etapa'], $o['estado'],
                $o['operario'] ?? 'Sin asignar', $o['horas_estimadas'],
                $o['fecha_inicio'] ? format_datetime($o['fecha_inicio']) : '—',
                $o['fecha_fin'] ? format_datetime($o['fecha_fin']) : '—'];
        }
        export_csv('produccion_' . $stamp . '.csv',
            ['Orden', 'Pedido', 'Cliente', 'Etapa', 'Estado', 'Operario', 'Horas estimadas', 'Inicio', 'Fin'],
            $rows);
    }

    private function exportMovements(string $stamp): never
    {
        $rows = [];
        foreach (Movement::listFiltered() as $m) {
            $rows[] = [format_datetime($m['fecha_movimiento']), $m['codigo'], $m['insumo'], $m['tipo'],
                $m['cantidad'], $m['stock_anterior'], $m['stock_resultante'], $m['motivo'],
                trim($m['nombres'] . ' ' . $m['apellidos']), $m['pedido_codigo'] ?? '—'];
        }
        export_csv('movimientos_' . $stamp . '.csv',
            ['Fecha', 'Código', 'Insumo', 'Tipo', 'Cantidad', 'Stock anterior', 'Stock resultante', 'Motivo', 'Responsable', 'Pedido'],
            $rows);
    }

    private function exportKpi(string $stamp): never
    {
        $rows = [];
        foreach (Indicator::kpiRows() as $row) {
            $rows[] = $row;
        }
        export_csv('indicadores_' . $stamp . '.csv', ['Indicador', 'Valor actual', 'Meta', 'Detalle'], $rows);
    }

    public function backup(): void
    {
        $user = $this->roleRequired('administrador');
        $this->postOnly();
        try {
            $record = Backup::run((int)$user['id_usuario']);
            audit_event((int)$user['id_usuario'], 'respaldo_bd', 'respaldos', $record['id_respaldo'], $record);
            flash('success', 'Respaldo generado: ' . $record['nombre_archivo'] . ' (' . $record['tamano_kb'] . ' KB).');
        } catch (Throwable $exception) {
            flash('danger', 'No se pudo generar el respaldo: ' . $exception->getMessage());
        }
        redirect('reports');
    }

    public function backup_download(): void
    {
        $this->roleRequired('administrador');
        $id = $this->intParam('id');
        $stmt = $this->db()->prepare('SELECT * FROM respaldos WHERE id_respaldo = ? LIMIT 1');
        $stmt->execute([$id]);
        $record = $stmt->fetch();
        if (!$record) {
            $this->notFound('El respaldo solicitado no existe.');
        }
        $path = realpath(Backup::storagePath() . '/' . basename((string)$record['nombre_archivo']));
        $base = realpath(Backup::storagePath());
        if (!$path || !$base || !str_starts_with($path, $base) || !is_file($path)) {
            $this->notFound('El archivo del respaldo no se encuentra en el servidor.');
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($path) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    private function recentAudit(int $limit = 12): array
    {
        $limit = max(1, min(50, $limit));
        return $this->db()->query('SELECT h.*, CONCAT(COALESCE(u.nombres, \'\'), \' \', COALESCE(u.apellidos, \'\')) AS usuario
            FROM historial_auditoria h LEFT JOIN usuarios u ON u.id_usuario = h.id_usuario
            ORDER BY h.fecha_accion DESC LIMIT ' . $limit)->fetchAll();
    }
}
