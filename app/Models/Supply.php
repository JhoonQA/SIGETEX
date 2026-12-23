<?php
declare(strict_types=1);

/**
 * Insumos y productos textiles del almacén.
 */
final class Supply
{
    public static function listFiltered(string $q = '', int $categoryId = 0, int $locationId = 0, bool $lowOnly = false): array
    {
        $sql = 'SELECT i.*, c.nombre AS categoria, ub.codigo AS ubicacion_codigo, ub.nombre AS ubicacion
                FROM insumos i
                JOIN categorias_insumo c ON c.id_categoria = i.id_categoria
                LEFT JOIN ubicaciones ub ON ub.id_ubicacion = i.id_ubicacion
                WHERE 1 = 1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (i.codigo LIKE ? OR i.nombre LIKE ?)';
            $term = '%' . $q . '%';
            array_push($params, $term, $term);
        }
        if ($categoryId > 0) {
            $sql .= ' AND i.id_categoria = ?';
            $params[] = $categoryId;
        }
        if ($locationId > 0) {
            $sql .= ' AND i.id_ubicacion = ?';
            $params[] = $locationId;
        }
        if ($lowOnly) {
            $sql .= ' AND i.stock_actual < i.stock_minimo';
        }
        $sql .= ' ORDER BY i.codigo';
        $stmt = db_conn()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function byId(int $id): ?array
    {
        $stmt = db_conn()->prepare('SELECT i.*, c.nombre AS categoria, ub.codigo AS ubicacion_codigo, ub.nombre AS ubicacion
            FROM insumos i
            JOIN categorias_insumo c ON c.id_categoria = i.id_categoria
            LEFT JOIN ubicaciones ub ON ub.id_ubicacion = i.id_ubicacion
            WHERE i.id_insumo = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function byCode(string $code): ?array
    {
        $stmt = db_conn()->prepare('SELECT * FROM insumos WHERE codigo = ? LIMIT 1');
        $stmt->execute([$code]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function categories(): array
    {
        return db_conn()->query("SELECT * FROM categorias_insumo WHERE estado = 'activa' ORDER BY nombre")->fetchAll();
    }

    public static function locations(): array
    {
        return db_conn()->query('SELECT * FROM ubicaciones ORDER BY codigo')->fetchAll();
    }

    public static function create(array $data): int
    {
        $pdo = db_conn();
        $number = (int)$pdo->query('SELECT COALESCE(MAX(id_insumo), 0) + 1 FROM insumos')->fetchColumn();
        $stmt = $pdo->prepare('INSERT INTO insumos (codigo, nombre, id_categoria, id_ubicacion, unidad_medida, stock_actual, stock_minimo, costo_unitario, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, \'activo\')');
        $stmt->execute([CodeGenerator::supply($number), $data['nombre'], $data['id_categoria'],
            $data['id_ubicacion'] ?: null, $data['unidad_medida'], $data['stock_actual'],
            $data['stock_minimo'], $data['costo_unitario']]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        db_conn()->prepare('UPDATE insumos SET nombre = ?, id_categoria = ?, id_ubicacion = ?, unidad_medida = ?, stock_minimo = ?, costo_unitario = ? WHERE id_insumo = ?')
            ->execute([$data['nombre'], $data['id_categoria'], $data['id_ubicacion'] ?: null,
                $data['unidad_medida'], $data['stock_minimo'], $data['costo_unitario'], $id]);
    }

    public static function toggle(int $id): void
    {
        db_conn()->prepare("UPDATE insumos SET estado = IF(estado = 'activo', 'inactivo', 'activo') WHERE id_insumo = ?")->execute([$id]);
    }

    public static function lowStock(): array
    {
        return db_conn()->query('SELECT i.*, ub.codigo AS ubicacion_codigo FROM insumos i LEFT JOIN ubicaciones ub ON ub.id_ubicacion = i.id_ubicacion WHERE i.estado = \'activo\' AND i.stock_actual < i.stock_minimo ORDER BY (i.stock_actual / GREATEST(i.stock_minimo, 1)) ASC')->fetchAll();
    }

    public static function countAll(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM insumos WHERE estado = 'activo'")->fetchColumn();
    }

    public static function countLow(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM insumos WHERE estado = 'activo' AND stock_actual < stock_minimo")->fetchColumn();
    }

    public static function countCritical(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM insumos WHERE estado = 'activo' AND stock_actual <= stock_minimo * 0.5")->fetchColumn();
    }

    public static function stockValue(): float
    {
        return (float)db_conn()->query('SELECT COALESCE(SUM(stock_actual * costo_unitario), 0) FROM insumos')->fetchColumn();
    }
}
