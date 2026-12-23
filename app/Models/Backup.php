<?php
declare(strict_types=1);

/**
 * Respaldos de la base de datos generados por la propia aplicación (SQL).
 */
final class Backup
{
    public static function storagePath(): string
    {
        $path = app_root() . '/storage/respaldos';
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
        return $path;
    }

    /**
     * Exporta la estructura y los datos de todas las tablas a un archivo .sql.
     * @return array registro insertado en la tabla respaldos
     */
    public static function run(int $userId): array
    {
        $pdo = db_conn();
        $tables = $pdo->query('SHOW FULL TABLES')->fetchAll(PDO::FETCH_NUM);
        $sql = "-- Respaldo de la base de datos SIGETEX\n-- Generado: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";
        foreach ($tables as $entry) {
            $table = (string)$entry[0];
            $isView = strtoupper((string)($entry[1] ?? '')) === 'VIEW';
            $row = $pdo->query('SHOW CREATE TABLE `' . $table . '`')->fetch();
            $values = array_values((array)$row);
            $ddl = self::withoutDefiner((string)($values[1] ?? ''));
            $sql .= ($isView ? 'DROP VIEW IF EXISTS' : 'DROP TABLE IF EXISTS') . ' `' . $table . "`;\n" . $ddl . ";\n\n";
            if ($isView) {
                continue;
            }
            $rows = $pdo->query('SELECT * FROM `' . $table . '`')->fetchAll();
            foreach ($rows as $rowData) {
                $values = [];
                foreach ($rowData as $value) {
                    $values[] = $value === null ? 'NULL' : $pdo->quote((string)$value);
                }
                $sql .= 'INSERT INTO `' . $table . '` VALUES (' . implode(', ', $values) . ");\n";
            }
            $sql .= "\n";
        }
        // Disparadores (triggers) de la base de datos
        foreach ($pdo->query('SHOW TRIGGERS')->fetchAll() as $trigger) {
            $name = (string)$trigger['Trigger'];
            $row = $pdo->query('SHOW CREATE TRIGGER `' . $name . '`')->fetch();
            $values = array_values((array)$row);
            $sql .= "DROP TRIGGER IF EXISTS `" . $name . "`;\n" . self::withoutDefiner((string)($values[2] ?? '')) . ";\n\n";
        }
        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        $name = CodeGenerator::backup();
        $file = self::storagePath() . '/' . $name;
        if (file_put_contents($file, $sql) === false) {
            throw new RuntimeException('No se pudo escribir el archivo de respaldo.');
        }
        $sizeKb = (int)ceil(filesize($file) / 1024);
        $stmt = $pdo->prepare("INSERT INTO respaldos (nombre_archivo, tamano_kb, tipo, estado, id_usuario) VALUES (?, ?, 'manual', 'completado', ?)");
        $stmt->execute([$name, $sizeKb, $userId]);
        return ['id_respaldo' => (int)$pdo->lastInsertId(), 'nombre_archivo' => $name, 'tamano_kb' => $sizeKb];
    }

    /** Quita la cláusula DEFINER para que el respaldo se restaure en otro servidor. */
    private static function withoutDefiner(string $ddl): string
    {
        return (string)preg_replace('/DEFINER=\S+\s+/', '', $ddl, 1);
    }

    public static function listRecent(int $limit = 15): array    {
        $limit = max(1, min(50, $limit));
        return db_conn()->query('SELECT b.*, CONCAT(COALESCE(u.nombres, \'\'), \' \', COALESCE(u.apellidos, \'\')) AS usuario
            FROM respaldos b LEFT JOIN usuarios u ON u.id_usuario = b.id_usuario
            ORDER BY b.fecha_respaldo DESC LIMIT ' . $limit)->fetchAll();
    }

    public static function lastSuccessful(): ?array
    {
        $row = db_conn()->query("SELECT * FROM respaldos WHERE estado = 'completado' ORDER BY fecha_respaldo DESC LIMIT 1")->fetch();
        return $row ?: null;
    }
}
