<?php

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

function adminDb(): PDO
{
    static $db;
    if ($db !== null) {
        return $db;
    }

    $file = dirname(__DIR__, 2) . '/config/database.php';
    if (!is_readable($file)) {
        throw new RuntimeException('Admin database configuration is unavailable.');
    }

    if (!defined('VIP_ADMIN_DB_BOOTSTRAP')) {
        define('VIP_ADMIN_DB_BOOTSTRAP', true);
    }
    $config = require $file;
    if (!isset($config['host'], $config['port'], $config['database'], $config['username'], $config['password'], $config['charset'])
        || $config['username'] === '' || $config['password'] === '') {
        throw new RuntimeException('Admin database configuration is incomplete.');
    }

    $dsn = 'mysql:host=' . $config['host']
        . ';port=' . $config['port']
        . ';dbname=' . $config['database']
        . ';charset=' . $config['charset'];

    $db = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $db;
}

function adminPasswordError(string $password): ?string
{
    if (mb_strlen($password, 'UTF-8') < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        return 'Use a password of at least 8 characters and at most 72 bytes.';
    }

    return null;
}
