<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    public static function getConnection(
        string $host = '127.0.0.1',
        string $dbName = 'manajemen_kelas_pbo',
        string $username = 'root',
        string $password = '',
        string $charset = 'utf8mb4'
    ): PDO {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        self::$instance = new PDO($dsn, $username, $password, $options);
        return self::$instance;
    }
}
