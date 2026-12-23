<?php
declare(strict_types=1);

final class User
{
    public static function byEmail(string $email): ?array
    {
        $stmt = db_conn()->prepare('SELECT u.*, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE u.correo = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function byId(int $id): ?array
    {
        $stmt = db_conn()->prepare('SELECT u.id_usuario, u.id_rol, u.correo, u.nombres, u.apellidos, u.telefono, u.estado, u.fecha_registro, u.ultimo_acceso, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE u.id_usuario = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function displayName(array $user): string
    {
        $name = trim((string)($user['nombres'] ?? '') . ' ' . (string)($user['apellidos'] ?? ''));
        return $name !== '' ? $name : (string)($user['correo'] ?? 'Usuario');
    }

    public static function roleId(string $role): ?int
    {
        $stmt = db_conn()->prepare('SELECT id_rol FROM roles WHERE nombre = ?');
        $stmt->execute([$role]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (int)$id;
    }

    public static function countByRole(string $role): int
    {
        $stmt = db_conn()->prepare('SELECT COUNT(*) FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE r.nombre = ? AND u.estado = \'activo\'');
        $stmt->execute([$role]);
        return (int)$stmt->fetchColumn();
    }

    public static function activeCount(): int
    {
        return (int)db_conn()->query("SELECT COUNT(*) FROM usuarios WHERE estado = 'activo'")->fetchColumn();
    }

    public static function listAll(string $q = ''): array
    {
        $sql = 'SELECT u.id_usuario, u.correo, u.nombres, u.apellidos, u.telefono, u.estado, u.fecha_registro, u.ultimo_acceso, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol';
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE u.correo LIKE ? OR u.nombres LIKE ? OR u.apellidos LIKE ?';
            $term = '%' . $q . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY u.fecha_registro DESC';
        $stmt = db_conn()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function operators(): array
    {
        return db_conn()->query("SELECT u.id_usuario, u.nombres, u.apellidos FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE r.nombre = 'operario' AND u.estado = 'activo' ORDER BY u.nombres")->fetchAll();
    }

    public static function save(array $data, ?int $id = null): int
    {
        $pdo = db_conn();
        if ($id !== null) {
            $stmt = $pdo->prepare('UPDATE usuarios SET id_rol = ?, correo = ?, nombres = ?, apellidos = ?, telefono = ? WHERE id_usuario = ?');
            $stmt->execute([$data['id_rol'], $data['correo'], $data['nombres'], $data['apellidos'], $data['telefono'] ?: null, $id]);
            if (!empty($data['contrasena_hash'])) {
                $stmt = $pdo->prepare('UPDATE usuarios SET contrasena_hash = ? WHERE id_usuario = ?');
                $stmt->execute([$data['contrasena_hash'], $id]);
            }
            return $id;
        }
        $stmt = $pdo->prepare('INSERT INTO usuarios (id_rol, correo, contrasena_hash, nombres, apellidos, telefono, estado) VALUES (?, ?, ?, ?, ?, ?, \'activo\')');
        $stmt->execute([$data['id_rol'], $data['correo'], $data['contrasena_hash'], $data['nombres'], $data['apellidos'], $data['telefono'] ?: null]);
        return (int)$pdo->lastInsertId();
    }

    public static function toggle(int $id): void
    {
        db_conn()->prepare("UPDATE usuarios SET estado = IF(estado = 'activo', 'inactivo', 'activo') WHERE id_usuario = ?")->execute([$id]);
    }

    public static function touchAccess(int $id): void
    {
        db_conn()->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = ?')->execute([$id]);
    }
}
