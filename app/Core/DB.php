<?php
namespace App\Core;

class DB
{
    protected static $pdo;

    public static function pdo()
    {
        Env::load(__DIR__ . '/../../.env');

        if (self::$pdo) return self::$pdo;
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $db = getenv('DB_DATABASE') ?: 'jongallery';
        $user = getenv('DB_USERNAME') ?: 'root';
        $pass = getenv('DB_PASSWORD') ?: '';
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        $opts = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ];
        self::$pdo = new \PDO($dsn, $user, $pass, $opts);
        return self::$pdo;
    }
}
