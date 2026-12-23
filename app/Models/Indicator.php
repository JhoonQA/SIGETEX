<?php
declare(strict_types=1);

/**
 * Indicadores del taller para el panel de control y los reportes.
 */
final class Indicator
{
    public static function summary(): array
    {
        $compliance = Order::compliance();
        $accuracy = Count::exactitud();
        $productivity = WorkOrder::productivity();
        $load = WorkOrder::operatorLoad();
        $loadAverage = 0.0;
        if ($load) {
            $sum = array_sum(array_map(static fn($row) => (float)$row['horas'], $load));
            $loadAverage = round($sum / count($load) / 40 * 100, 0);
        }
        $lastBackup = Backup::lastSuccessful();
        return [
            'pedidos_abiertos' => Order::openCount(),
            'pedidos_estado' => Order::countsByStatus(),
            'cumplimiento' => $compliance,
            'exactitud' => $accuracy,
            'errores_mes' => Movement::adjustmentsWithDifference(30),
            'stock_bajo' => Supply::countLow(),
            'stock_critico' => Supply::countCritical(),
            'insumos' => Supply::countAll(),
            'valor_inventario' => Supply::stockValue(),
            'carga_promedio' => $loadAverage,
            'operarios' => WorkOrder::operatorCount(),
            'productividad' => $productivity,
            'ordenes_activas' => WorkOrder::countActive(),
            'ordenes_sin_operario' => WorkOrder::unassignedCount(),
            'ultimo_respaldo' => $lastBackup,
            'clientes' => Customer::count(),
            'facturado_mes' => Order::totalBilled(30),
        ];
    }

    /**
     * Filas para la tabla comparativa de KPI del informe.
     */
    public static function kpiRows(): array
    {
        $summary = self::summary();
        $rows = [
            ['Cumplimiento de plazos de entrega', $summary['cumplimiento']['rate'] . ' %', '95 %', $summary['cumplimiento']['on_time'] . ' de ' . $summary['cumplimiento']['total'] . ' pedidos entregados a tiempo'],
            ['Exactitud de inventario', $summary['exactitud']['rate'] . ' %', '97 %', $summary['exactitud']['exact'] . ' de ' . $summary['exactitud']['total'] . ' insumos con el último conteo exacto'],
            ['Errores de inventario por mes', (string)$summary['errores_mes'], '≤ 10', 'Ajustes con diferencia en los últimos 30 días'],
            ['Prendas por operario y día', (string)$summary['productividad']['per_day'], '8', $summary['productividad']['prendas'] . ' prendas terminadas · ' . $summary['productividad']['operarios'] . ' operarios'],
            ['Carga promedio de operarios', $summary['carga_promedio'] . ' %', '≤ 85 %', 'Horas estimadas activas sobre 40 h semanales'],
        ];
        return $rows;
    }
}
