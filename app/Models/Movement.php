<?php
declare(strict_types=1);

/**
 * Movimientos de almacén (entradas, salidas y ajustes por conteo).
 */
final class Movement
{
    public const TYPES = ['entrada', 'salida', 'ajuste'];

    public static function recent(int $limit = 10): array
    {
        $limit = max(1, min(50, $limit));
        return db_conn()->query('SELECT m.*, i.codigo, i.nombre AS insumo, i.unidad_medida, u.nombres, u.apellidos, p.codigo AS pedido_codigo
            FROM movimientos_inventario m
            JOIN insumos i ON i.id_insumo = m.id_insumo
            JOIN usuarios u ON u.id_usuario = m.id_usuario
            LEFT JOIN pedidos p ON p.id_pedido = m.id_pedido
            ORDER BY m.fecha_movimiento DESC, m.id_movimiento DESC LIMIT ' . $limit)->fetchAll();
    }

    public static function listFiltered(string $type = '', string $q = '', string $from = '', string $to = ''): array
    {
        $sql = 'SELECT m.*, i.codigo, i.nombre AS insumo, i.unidad_medida, u.nombres, u.apellidos, p.codigo AS pedido_codigo
                FROM movimientos_inventario m
                JOIN insumos i ON i.id_insumo = m.id_insumo
                JOIN usuarios u ON u.id_usuario = m.id_usuario
                LEFT JOIN pedidos p ON p.id_pedido = m.id_pedido
                WHERE 1 = 1';
        $params = [];
        if (in_array($type, self::TYPES, true)) {
            $sql .= ' AND m.tipo = ?';
            $params[] = $type;
        }
        if ($q !== '') {
            $sql .= ' AND (i.codigo LIKE ? OR i.nombre LIKE ?)';
            $term = '%' . $q . '%';
            array_push($params, $term, $term);
        }
        if ($from !== '') {
            $sql .= ' AND m.fecha_movimiento >= ?';
            $params[] = $from . ' 00:00:00';
        }
        if ($to !== '') {
            $sql .= ' AND m.fecha_movimiento <= ?';
            $params[] = $to . ' 23:59:59';
        }
        $sql .= ' ORDER BY m.fecha_movimiento DESC, m.id_movimiento DESC LIMIT 500';
        $stmt = db_conn()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Aplica un movimiento sobre el stock dentro de una transacción abierta.
     * Devuelve el id del movimiento creado.
     */
    public static function apply(PDO $pdo, int $supplyId, string $type, float $amount, string $reason, int $userId, ?int $orderId = null, string $note = ''): int
    {
        if (!in_array($type, self::TYPES, true)) {
            throw new RuntimeException('Tipo de movimiento no válido.');
        }
        $stmt = $pdo->prepare('SELECT stock_actual, unidad_medida, nombre FROM insumos WHERE id_insumo = ? FOR UPDATE');
        $stmt->execute([$supplyId]);
        $row = $stmt->fetch();
        if (!$row) {
            throw new RuntimeException('El insumo no existe.');
        }
        $before = (float)$row['stock_actual'];
        $after = match ($type) {
            'entrada' => $before + $amount,
            'salida' => $before - $amount,
            'ajuste' => $amount,
        };
        if ($after < 0) {
            throw new RuntimeException('El stock no puede quedar negativo: hay ' . rtrim(rtrim(number_format($before, 2, '.', ''), '0'), '.') . ' ' . $row['unidad_medida'] . ' de ' . $row['nombre'] . '.');
        }
        $pdo->prepare('UPDATE insumos SET stock_actual = ? WHERE id_insumo = ?')->execute([$after, $supplyId]);
        $stmt = $pdo->prepare('INSERT INTO movimientos_inventario (id_insumo, tipo, cantidad, stock_anterior, stock_resultante, motivo, id_pedido, id_usuario, observacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$supplyId, $type, $amount, $before, $after, $reason, $orderId, $userId, $note ?: null]);
        return (int)$pdo->lastInsertId();
    }

    public static function register(int $supplyId, string $type, float $amount, string $reason, int $userId, ?int $orderId = null, string $note = ''): int
    {
        $pdo = db_conn();
        $pdo->beginTransaction();
        try {
            $id = self::apply($pdo, $supplyId, $type, $amount, $reason, $userId, $orderId, $note);
            $pdo->commit();
            return $id;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function countByType(string $type, int $days = 30): int
    {
        $stmt = db_conn()->prepare('SELECT COUNT(*) FROM movimientos_inventario WHERE tipo = ? AND fecha_movimiento >= (NOW() - INTERVAL ? DAY)');
        $stmt->execute([$type, $days]);
        return (int)$stmt->fetchColumn();
    }

    public static function adjustmentsWithDifference(int $days = 30): int
    {
        $stmt = db_conn()->prepare("SELECT COUNT(*) FROM movimientos_inventario WHERE tipo = 'ajuste' AND stock_anterior <> stock_resultante AND fecha_movimiento >= (NOW() - INTERVAL ? DAY)");
        $stmt->execute([$days]);
        return (int)$stmt->fetchColumn();
    }
}
