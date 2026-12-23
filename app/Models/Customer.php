<?php
declare(strict_types=1);

final class Customer
{
    public static function listAll(string $q = ''): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM pedidos p WHERE p.id_cliente = c.id_cliente) AS pedidos,
                       (SELECT COALESCE(SUM(p.total), 0) FROM pedidos p WHERE p.id_cliente = c.id_cliente AND p.estado <> \'anulado\') AS facturado
                FROM clientes c';
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE c.razon_social LIKE ? OR c.numero_documento LIKE ?';
            $term = '%' . $q . '%';
            $params = [$term, $term];
        }
        $sql .= ' ORDER BY c.razon_social';
        $stmt = db_conn()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function byId(int $id): ?array
    {
        $stmt = db_conn()->prepare('SELECT * FROM clientes WHERE id_cliente = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function save(array $data, ?int $id = null): int
    {
        $pdo = db_conn();
        if ($id !== null) {
            $stmt = $pdo->prepare('UPDATE clientes SET tipo_documento = ?, numero_documento = ?, razon_social = ?, contacto = ?, telefono = ?, correo = ?, direccion = ? WHERE id_cliente = ?');
            $stmt->execute([$data['tipo_documento'], $data['numero_documento'], $data['razon_social'],
                $data['contacto'] ?: null, $data['telefono'] ?: null, $data['correo'] ?: null,
                $data['direccion'] ?: null, $id]);
            return $id;
        }
        $stmt = $pdo->prepare('INSERT INTO clientes (tipo_documento, numero_documento, razon_social, contacto, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$data['tipo_documento'], $data['numero_documento'], $data['razon_social'],
            $data['contacto'] ?: null, $data['telefono'] ?: null, $data['correo'] ?: null,
            $data['direccion'] ?: null]);
        return (int)$pdo->lastInsertId();
    }

    public static function count(): int
    {
        return (int)db_conn()->query('SELECT COUNT(*) FROM clientes')->fetchColumn();
    }

    public static function toggle(int $id): void
    {
        db_conn()->prepare("UPDATE clientes SET estado = IF(estado = 'activo', 'inactivo', 'activo') WHERE id_cliente = ?")->execute([$id]);
    }
}
