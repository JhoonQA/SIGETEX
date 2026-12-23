<?php
declare(strict_types=1);

/**
 * Pedidos de prendas y su detalle.
 */
final class Order
{
    public const STATUSES = ['pendiente', 'en_produccion', 'listo', 'entregado', 'anulado'];

    /** Transiciones permitidas del estado de un pedido. */
    public const TRANSITIONS = [
        'pendiente' => ['en_produccion', 'anulado'],
        'en_produccion' => ['listo', 'anulado'],
        'listo' => ['entregado', 'anulado'],
        'entregado' => [],
        'anulado' => [],
    ];

    public static function listFiltered(string $status = '', string $q = ''): array
    {
        $sql = 'SELECT p.*, c.razon_social AS cliente,
                       (SELECT COUNT(*) FROM pedido_detalle d WHERE d.id_pedido = p.id_pedido) AS items,
                       (SELECT COALESCE(SUM(d.cantidad), 0) FROM pedido_detalle d WHERE d.id_pedido = p.id_pedido) AS prendas
                FROM pedidos p JOIN clientes c ON c.id_cliente = p.id_cliente WHERE 1 = 1';
        $params = [];
        if (in_array($status, self::STATUSES, true)) {
            $sql .= ' AND p.estado = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $sql .= ' AND (p.codigo LIKE ? OR c.razon_social LIKE ?)';
            $term = '%' . $q . '%';
            array_push($params, $term, $term);
        }
        $sql .= ' ORDER BY p.fecha_pedido DESC, p.id_pedido DESC LIMIT 300';
        $stmt = db_conn()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function byId(int $id): ?array
    {
        $stmt = db_conn()->prepare('SELECT p.*, c.razon_social AS cliente, c.numero_documento, c.contacto, c.telefono AS cliente_telefono, u.nombres AS vendedor_nombres, u.apellidos AS vendedor_apellidos
            FROM pedidos p
            JOIN clientes c ON c.id_cliente = p.id_cliente
            JOIN usuarios u ON u.id_usuario = p.id_usuario
            WHERE p.id_pedido = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function items(int $orderId): array
    {
        $stmt = db_conn()->prepare('SELECT * FROM pedido_detalle WHERE id_pedido = ? ORDER BY id_detalle');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    /**
     * @param array $data  id_cliente, fecha_prometida, observacion
     * @param array $items lista de ['descripcion','cantidad','talla','color','precio_unitario']
     */
    public static function create(array $data, array $items, int $userId): int
    {
        $pdo = db_conn();
        $pdo->beginTransaction();
        try {
            $total = 0.0;
            foreach ($items as $item) {
                $total += (float)$item['cantidad'] * (float)$item['precio_unitario'];
            }
            $stmt = $pdo->prepare('INSERT INTO pedidos (codigo, id_cliente, id_usuario, fecha_prometida, estado, total, observacion) VALUES (?, ?, ?, ?, \'pendiente\', ?, ?)');
            $stmt->execute(['TEMP', $data['id_cliente'], $userId, $data['fecha_prometida'], $total, $data['observacion'] ?: null]);
            $id = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE pedidos SET codigo = ? WHERE id_pedido = ?')->execute([CodeGenerator::order($id), $id]);
            $detail = $pdo->prepare('INSERT INTO pedido_detalle (id_pedido, descripcion, cantidad, talla, color, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $subtotal = (float)$item['cantidad'] * (float)$item['precio_unitario'];
                $detail->execute([$id, $item['descripcion'], $item['cantidad'], $item['talla'] ?: null,
                    $item['color'] ?: null, $item['precio_unitario'], $subtotal]);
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

    public static function changeStatus(int $id, string $status, int $userId): void
    {
        $order = self::byId($id);
        if (!$order) {
            throw new RuntimeException('El pedido no existe.');
        }
        $current = (string)$order['estado'];
        if (!in_array($status, self::TRANSITIONS[$current] ?? [], true)) {
            throw new RuntimeException('No se puede pasar un pedido de "' . status_label($current) . '" a "' . status_label($status) . '".');
        }
        if ($status === 'entregado') {
            db_conn()->prepare('UPDATE pedidos SET estado = ?, fecha_entrega = NOW() WHERE id_pedido = ?')->execute([$status, $id]);
        } else {
            db_conn()->prepare('UPDATE pedidos SET estado = ? WHERE id_pedido = ?')->execute([$status, $id]);
        }
        audit_event($userId, 'cambio_estado_pedido', 'pedidos', $id, ['de' => $current, 'a' => $status]);
    }

    public static function countsByStatus(): array
    {
        $rows = db_conn()->query('SELECT estado, COUNT(*) AS total FROM pedidos GROUP BY estado')->fetchAll();
        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($rows as $row) {
            $counts[$row['estado']] = (int)$row['total'];
        }
        return $counts;
    }

    public static function openCount(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM pedidos WHERE estado IN ('pendiente','en_produccion','listo')")->fetchColumn();
    }

    public static function overdue(): array
    {
        return db_conn()->query("SELECT p.*, c.razon_social AS cliente FROM pedidos p JOIN clientes c ON c.id_cliente = p.id_cliente
            WHERE p.estado IN ('pendiente','en_produccion','listo') AND p.fecha_prometida < CURDATE()
            ORDER BY p.fecha_prometida")->fetchAll();
    }

    /**
     * Cumplimiento de plazos: pedidos entregados a tiempo sobre pedidos entregados.
     * @return array{rate: float, on_time: int, total: int}
     */
    public static function compliance(): array
    {
        $row = db_conn()->query("SELECT COUNT(*) AS total, COALESCE(SUM(fecha_entrega <= fecha_prometida), 0) AS on_time
            FROM pedidos WHERE estado = 'entregado' AND fecha_entrega IS NOT NULL")->fetch();
        $total = (int)($row['total'] ?? 0);
        $onTime = (int)($row['on_time'] ?? 0);
        return ['rate' => $total > 0 ? round($onTime * 100 / $total, 1) : 0.0, 'on_time' => $onTime, 'total' => $total];
    }

    /** Serie semanal de cumplimiento para el panel de control. */
    public static function weeklyCompliance(int $weeks = 4): array
    {
        $series = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $start = date('Y-m-d', strtotime('-' . ($i * 7 + 6) . ' days'));
            $end = date('Y-m-d', strtotime('-' . ($i * 7) . ' days'));
            $stmt = db_conn()->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(fecha_entrega <= fecha_prometida), 0) AS on_time
                FROM pedidos WHERE estado = 'entregado' AND DATE(fecha_entrega) BETWEEN ? AND ?");
            $stmt->execute([$start, $end]);
            $row = $stmt->fetch();
            $total = (int)($row['total'] ?? 0);
            $series[] = [
                'label' => 'Sem. ' . ($weeks - $i),
                'rate' => $total > 0 ? round(((int)$row['on_time']) * 100 / $total, 0) : null,
                'total' => $total,
            ];
        }
        return $series;
    }

    public static function totalBilled(int $days = 30): float
    {
        $stmt = db_conn()->prepare("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado <> 'anulado' AND fecha_pedido >= (NOW() - INTERVAL ? DAY)");
        $stmt->execute([$days]);
        return (float)$stmt->fetchColumn();
    }
}
