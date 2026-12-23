<?php
declare(strict_types=1);

/**
 * Órdenes de trabajo de producción y carga de operarios.
 */
final class WorkOrder
{
    public const STAGES = ['corte', 'confeccion', 'acabado'];
    public const STATUSES = ['pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso', 'terminada'];
    public const ACTIVE = ['pendiente', 'en_proceso', 'control_calidad', 'conforme', 'reproceso'];

    public static function listActive(): array
    {
        return db_conn()->query('SELECT o.*, p.codigo AS pedido_codigo, p.fecha_prometida, c.razon_social AS cliente,
                CONCAT(COALESCE(u.nombres, \'\'), \' \', COALESCE(u.apellidos, \'\')) AS operario
            FROM ordenes_trabajo o
            JOIN pedidos p ON p.id_pedido = o.id_pedido
            JOIN clientes c ON c.id_cliente = p.id_cliente
            LEFT JOIN usuarios u ON u.id_usuario = o.id_operario
            ORDER BY FIELD(o.estado, \'pendiente\',\'en_proceso\',\'control_calidad\',\'conforme\',\'reproceso\',\'terminada\'), o.fecha_creacion DESC')->fetchAll();
    }

    public static function board(): array
    {
        $board = ['pendiente' => [], 'en_proceso' => [], 'control_calidad' => [], 'terminada' => []];
        foreach (self::listActive() as $row) {
            $key = match ($row['estado']) {
                'pendiente' => 'pendiente',
                'en_proceso', 'reproceso' => 'en_proceso',
                'control_calidad', 'conforme' => 'control_calidad',
                'terminada' => 'terminada',
                default => 'pendiente',
            };
            $board[$key][] = $row;
        }
        return $board;
    }

    public static function byId(int $id): ?array
    {
        $stmt = db_conn()->prepare('SELECT o.*, p.codigo AS pedido_codigo, p.fecha_prometida, c.razon_social AS cliente
            FROM ordenes_trabajo o JOIN pedidos p ON p.id_pedido = o.id_pedido JOIN clientes c ON c.id_cliente = p.id_cliente
            WHERE o.id_orden = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function createForOrder(int $orderId, float $hours, string $stage, int $userId): int
    {
        $order = Order::byId($orderId);
        if (!$order) {
            throw new RuntimeException('El pedido no existe.');
        }
        if (!in_array($stage, self::STAGES, true)) {
            $stage = 'corte';
        }
        $pdo = db_conn();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO ordenes_trabajo (codigo, id_pedido, etapa, estado, horas_estimadas, observacion) VALUES (?, ?, ?, \'pendiente\', ?, ?)');
            $stmt->execute(['TEMP', $orderId, $stage, max(0.5, $hours), 'Orden generada desde el pedido ' . $order['codigo']]);
            $id = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE ordenes_trabajo SET codigo = ? WHERE id_orden = ?')->execute([CodeGenerator::workOrder($id), $id]);
            if ($order['estado'] === 'pendiente') {
                $pdo->prepare("UPDATE pedidos SET estado = 'en_produccion' WHERE id_pedido = ?")->execute([$orderId]);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function assign(int $id, int $operatorId, int $userId): void
    {
        $order = self::byId($id);
        if (!$order) {
            throw new RuntimeException('La orden no existe.');
        }
        if (!in_array($order['estado'], ['pendiente', 'en_proceso', 'reproceso'], true)) {
            throw new RuntimeException('Solo se puede asignar operario a órdenes pendientes o en proceso.');
        }
        db_conn()->prepare("UPDATE ordenes_trabajo SET id_operario = ?, estado = 'en_proceso', fecha_inicio = COALESCE(fecha_inicio, NOW()) WHERE id_orden = ?")
            ->execute([$operatorId, $id]);
        audit_event($userId, 'asignar_operario', 'ordenes_trabajo', $id, ['id_operario' => $operatorId]);
    }

    public static function advance(int $id, string $stage, string $status, int $userId): void
    {
        if (!in_array($stage, self::STAGES, true) || !in_array($status, self::STATUSES, true)) {
            throw new RuntimeException('Etapa o estado no válido.');
        }
        $order = self::byId($id);
        if (!$order) {
            throw new RuntimeException('La orden no existe.');
        }
        $pdo = db_conn();
        $pdo->beginTransaction();
        try {
            if ($status === 'terminada') {
                $pdo->prepare('UPDATE ordenes_trabajo SET etapa = ?, estado = ?, fecha_fin = NOW() WHERE id_orden = ?')
                    ->execute([$stage, $status, $id]);
                $pending = $pdo->prepare("SELECT COUNT(*) FROM ordenes_trabajo WHERE id_pedido = ? AND estado <> 'terminada'");
                $pending->execute([(int)$order['id_pedido']]);
                if ((int)$pending->fetchColumn() === 0) {
                    $pdo->prepare("UPDATE pedidos SET estado = 'listo' WHERE id_pedido = ? AND estado = 'en_produccion'")->execute([(int)$order['id_pedido']]);
                }
            } else {
                $pdo->prepare('UPDATE ordenes_trabajo SET etapa = ?, estado = ? WHERE id_orden = ?')->execute([$stage, $status, $id]);
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        audit_event($userId, 'avance_orden', 'ordenes_trabajo', $id, ['etapa' => $stage, 'estado' => $status]);
    }

    /**
     * Carga semanal por operario (horas estimadas activas sobre 40 h).
     */
    public static function operatorLoad(): array
    {
        return db_conn()->query("SELECT u.id_usuario, u.nombres, u.apellidos, u.estado,
                COALESCE(SUM(CASE WHEN o.estado IN ('pendiente','en_proceso','control_calidad','conforme','reproceso') THEN o.horas_estimadas ELSE 0 END), 0) AS horas
            FROM usuarios u
            JOIN roles r ON r.id_rol = u.id_rol AND r.nombre = 'operario'
            LEFT JOIN ordenes_trabajo o ON o.id_operario = u.id_usuario
            GROUP BY u.id_usuario, u.nombres, u.apellidos, u.estado
            ORDER BY horas DESC")->fetchAll();
    }

    public static function unassignedCount(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM ordenes_trabajo WHERE id_operario IS NULL AND estado IN ('pendiente','reproceso')")->fetchColumn();
    }

    public static function countActive(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM ordenes_trabajo WHERE estado IN ('pendiente','en_proceso','control_calidad','conforme','reproceso')")->fetchColumn();
    }

    public static function times(): array
    {
        return db_conn()->query('SELECT * FROM tiempos_operacion WHERE estado = \'activo\' ORDER BY operacion')->fetchAll();
    }

    public static function saveTime(string $operacion, float $minutes, int $samples, int $userId): void
    {
        $stmt = db_conn()->prepare('INSERT INTO tiempos_operacion (operacion, minutos_estandar, muestras) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE minutos_estandar = VALUES(minutos_estandar), muestras = VALUES(muestras)');
        $stmt->execute([$operacion, $minutes, $samples]);
        audit_event($userId, 'tiempo_estandar', 'tiempos_operacion', null, ['operacion' => $operacion, 'minutos' => $minutes]);
    }

    /**
     * Prendas terminadas por operario en los últimos días.
     */
    public static function productivity(int $days = 30): array
    {
        $stmt = db_conn()->prepare("SELECT COALESCE(SUM(d.cantidad), 0) AS prendas
            FROM ordenes_trabajo o
            JOIN pedido_detalle d ON d.id_pedido = o.id_pedido
            WHERE o.estado = 'terminada' AND o.fecha_fin >= (NOW() - INTERVAL ? DAY)");
        $stmt->execute([$days]);
        $garments = (float)$stmt->fetchColumn();
        $operators = max(1, self::operatorCount());
        return ['prendas' => $garments, 'operarios' => $operators, 'per_day' => round($garments / $operators / max(1, $days), 1)];
    }

    public static function operatorCount(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE r.nombre = 'operario' AND u.estado = 'activo'")->fetchColumn();
    }
}
