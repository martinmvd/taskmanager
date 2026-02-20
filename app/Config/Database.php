<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Singleton de conexión PDO con configuración segura.
 */
final class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host    = $_ENV['DB_HOST'] ?? 'localhost';
            $port    = $_ENV['DB_PORT'] ?? '3306';
            $name    = $_ENV['DB_NAME'] ?? 'taskmanager';
            $user    = $_ENV['DB_USER'] ?? 'root';
            $pass    = $_ENV['DB_PASS'] ?? '';

            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]);
            } catch (PDOException $e) {
                // No exponer detalles de conexión en producción
                if (APP_DEBUG) {
                    throw new RuntimeException('Error de conexión a la base de datos: ' . $e->getMessage());
                }
                throw new RuntimeException('Error de conexión a la base de datos.');
            }
        }

        return self::$instance;
    }
}
