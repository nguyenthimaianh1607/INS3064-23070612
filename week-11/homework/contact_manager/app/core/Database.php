<?php
/**
 * File: app/core/Database.php
 * Description: Singleton Database class managing a single PDO connection per request.
 */

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    /**
     * Private constructor prevents direct instantiation (Singleton pattern).
     */
    private function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset'] ?? 'utf8mb4'
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $config['user'], $config['pass'], $options);
        } catch (PDOException $e) {
            die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }

    /**
     * Prevent cloning of the Singleton instance.
     */
    private function __clone()
    {
    }

    /**
     * Prevent unserializing of the Singleton instance.
     */
    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize a singleton Database instance.');
    }

    /**
     * Returns the single Database instance.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Returns the underlying PDO connection.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
