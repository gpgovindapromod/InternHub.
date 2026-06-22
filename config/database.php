<?php
require_once __DIR__ . '/config.php';

function getDbConnection(bool $withDbName = true): ?PDO
{
    static $pdo = null;

    if ($pdo !== null && $withDbName) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
    if ($withDbName) {
        $dsn .= ';dbname=' . DB_NAME;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        if ($withDbName) {
            $pdo = $connection;
        }
        return $connection;
    } catch (PDOException $e) {
        // Log the error in a real app, but throw or display in development
        if (APP_ENV === 'development') {
            die("Database connection failed: " . $e->getMessage());
        }
        return null;
    }
}
