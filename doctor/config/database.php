<?php
declare(strict_types=1);

/**
 * Database configuration and PDO connection factory.
 * Credentials can be overridden with environment variables.
 */

define('DB_HOST', getenv('BDI_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('BDI_DB_NAME') ?: 'bdi13');
define('DB_USER', getenv('BDI_DB_USER') ?: 'bdi_app');
define('DB_PASS', getenv('BDI_DB_PASS') ?: 'bdi_app_password');
define('DB_CHARSET', 'utf8mb4');

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}
