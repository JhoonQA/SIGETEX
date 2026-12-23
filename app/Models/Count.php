<?php
declare(strict_types=1);

/**
 * Conteos físicos de inventario (conteos cíclicos).
 */
final class Count
{
    public static function pendingList(): array
    {
        return db_conn()->query("SELECT i.id_insumo, i.codigo, i.nombre, i.stock_actual, i.unidad_medida, ub.codigo AS ubicacion_codigo
            FROM insumos i LEFT JOIN ubicaciones ub ON ub.id_ubicacion = i.id_ubicacion
            WHERE i.estado = 'activo' ORDER BY i.codigo")->fetchAll();
    }

    /**
     * Registra los conteos enviados y genera un ajuste por cada diferencia.
     * @param array<int, float|null> $physical id_insumo => stock físico
     * @return array{contados: int, diferencias: int}
     */
    public static function registerBulk(array $physical, int $userId): array
    {
        $pdo = db_conn();
        $pdo->beginTransaction();
        $counted = 0;
        $differences = 0;
        try {
            $stmt = $pdo->prepare('SELECT stock_actual, unidad_medida, nombre FROM insumos WHERE id_insumo = ? FOR UPDATE');
            $insert = $pdo->prepare('INSERT INTO conteos_inventario (id_insumo, stock_sistema, stock_fisico, diferencia, id_usuario) VALUES (?, ?, ?, ?, ?)');
            foreach ($physical as $supplyId => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $supplyId = (int)$supplyId;
                $value = (float)$value;
                $stmt->execute([$supplyId]);
                $row = $stmt->fetch();
                if (!$row) {
                    continue;
                }
                $system = (float)$row['stock_actual'];
                $difference = $value - $system;
                $insert->execute([$supplyId, $system, $value, $difference, $userId]);
                $counted++;
                if (abs($difference) > 0.0001) {
                    $differences++;
                    Movement::apply($pdo, $supplyId, 'ajuste', $value, 'Conteo cíclico', $userId, null,
                        'Diferencia detectada: sistema ' . $system . ' ' . $row['unidad_medida'] . ', físico ' . $value . ' ' . $row['unidad_medida']);
                }
            }
            $pdo->commit();
            return ['contados' => $counted, 'diferencias' => $differences];
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    /**
     * Exactitud de inventario: último conteo de cada insumo sin diferencia.
     */
    public static function exactitud(int $days = 90): array
    {
        $stmt = db_conn()->prepare('SELECT COUNT(*) AS total, COALESCE(SUM(diferencia = 0), 0) AS exactos FROM (
                SELECT c.id_insumo, c.diferencia FROM conteos_inventario c
                JOIN (SELECT id_insumo, MAX(fecha_conteo) AS maxf FROM conteos_inventario WHERE fecha_conteo >= (NOW() - INTERVAL ? DAY) GROUP BY id_insumo) m
                    ON m.id_insumo = c.id_insumo AND m.maxf = c.fecha_conteo
            ) t');
        $stmt->execute([$days]);
        $row = $stmt->fetch();
        $total = (int)($row['total'] ?? 0);
        $exact = (int)($row['exactos'] ?? 0);
        return ['rate' => $total > 0 ? round($exact * 100 / $total, 1) : 0.0, 'exact' => $exact, 'total' => $total];
    }

    public static function recent(int $limit = 10): array
    {
        $limit = max(1, min(50, $limit));
        return db_conn()->query('SELECT c.*, i.codigo, i.nombre AS insumo, i.unidad_medida, u.nombres, u.apellidos
            FROM conteos_inventario c
            JOIN insumos i ON i.id_insumo = c.id_insumo
            JOIN usuarios u ON u.id_usuario = c.id_usuario
            ORDER BY c.fecha_conteo DESC, c.id_conteo DESC LIMIT ' . $limit)->fetchAll();
    }

    public static function countThisMonth(): int
    {
        return (int)db_conn()->query('SELECT COUNT(*) FROM conteos_inventario WHERE MONTH(fecha_conteo) = MONTH(NOW()) AND YEAR(fecha_conteo) = YEAR(NOW())')->fetchColumn();
    }
}
