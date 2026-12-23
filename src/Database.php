<?php
declare(strict_types=1);

/**
 * Conexión PDO a la base de datos MySQL del sistema.
 */
final class Database
{
    public static function connect(): PDO
    {
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3306');
        $name = Env::get('DB_NAME', 'sigetex');
        $charset = Env::get('DB_CHARSET', 'utf8mb4');
        $user = Env::get('DB_USER');
        $password = Env::get('DB_PASSWORD');
        if ($user === '' || $password === '') {
            throw new RuntimeException('Configure DB_USER y DB_PASSWORD en el archivo .env.');
        }
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
    }
}
