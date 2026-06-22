<?php
require_once __DIR__ . '/config.php';

/**
 * Database connection placeholder for ShaktiDB integration.
 * Currently uses PHP arrays (dummy data) as the data layer.
 * Replace this class methods with ShaktiDB calls when integrating.
 */
class Database {
    private static ?Database $instance = null;
    private bool $connected = false;

    private function __construct() {
        // ShaktiDB connection will be initialized here
        // Example: $this->shaktidb = new ShaktiDB(DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS);
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Execute a query – stub for ShaktiDB integration
     * @return array Results as associative array
     */
    public function query(string $sql, array $params = []): array {
        // TODO: Replace with ShaktiDB query execution
        // return $this->shaktidb->query($sql, $params);
        return [];
    }

    /**
     * Insert a record – stub for ShaktiDB integration
     */
    public function insert(string $table, array $data): int|false {
        // TODO: Replace with ShaktiDB insert
        // return $this->shaktidb->insert($table, $data);
        return false;
    }

    /**
     * Update records – stub for ShaktiDB integration
     */
    public function update(string $table, array $data, array $where): bool {
        // TODO: Replace with ShaktiDB update
        return false;
    }

    /**
     * Delete records – stub for ShaktiDB integration
     */
    public function delete(string $table, array $where): bool {
        // TODO: Replace with ShaktiDB delete
        return false;
    }

    public function isConnected(): bool {
        return $this->connected;
    }
}

// Global helper
function db(): Database {
    return Database::getInstance();
}
