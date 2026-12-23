<?php
declare(strict_types=1);

final class Notification
{
    public static function unreadCount(int $userId): int
    {
        $stmt = db_conn()->prepare('SELECT COUNT(*) FROM notificaciones WHERE id_usuario = ? AND fecha_lectura IS NULL');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function listFor(int $userId, int $limit = 50): array
    {
        $limit = max(1, min(100, $limit));
        $stmt = db_conn()->prepare('SELECT * FROM notificaciones WHERE id_usuario = ? ORDER BY fecha_creacion DESC LIMIT ' . $limit);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function markRead(int $id, int $userId): void
    {
        db_conn()->prepare('UPDATE notificaciones SET fecha_lectura = NOW() WHERE id_notificacion = ? AND id_usuario = ? AND fecha_lectura IS NULL')->execute([$id, $userId]);
    }

    public static function markAll(int $userId): void
    {
        db_conn()->prepare('UPDATE notificaciones SET fecha_lectura = NOW() WHERE id_usuario = ? AND fecha_lectura IS NULL')->execute([$userId]);
    }
}
