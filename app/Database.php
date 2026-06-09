<?php

class Database
{
    private static ?PDO $connection = null;

    public static function connection(bool $withDatabase = true): PDO
    {
        if ($withDatabase && self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = require __DIR__ . '/../config/database.php';
        $database = $withDatabase ? ';dbname=' . $config['database'] : '';
        $dsn = "mysql:host={$config['host']};port={$config['port']}{$database};charset={$config['charset']}";

        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        if ($withDatabase) {
            self::$connection = $pdo;
        }

        return $pdo;
    }
}
