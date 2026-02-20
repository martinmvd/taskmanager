<?php

declare(strict_types=1);

// ============================================================
// Carga variables de entorno desde .env (sin dependencias)
// ============================================================
(function () {
    $envFile = dirname(__DIR__, 2) . '/.env';
    if (!file_exists($envFile)) {
        return;
    }
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key]    = $value;
            putenv("{$key}={$value}");
        }
    }
})();

// ============================================================
// Constantes globales de la aplicación
// ============================================================
define('APP_ENV',          $_ENV['APP_ENV']          ?? 'production');
define('APP_DEBUG',        filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN));
define('APP_NAME',         $_ENV['APP_NAME']          ?? 'TaskManager');
define('APP_URL',          rtrim($_ENV['APP_URL']     ?? '', '/'));
define('SESSION_LIFETIME', (int) ($_ENV['SESSION_LIFETIME'] ?? 3600));

define('ROOT_PATH',        dirname(__DIR__, 2));
define('APP_PATH',         dirname(__DIR__));
define('VIEWS_PATH',       APP_PATH . '/Views');
define('STORAGE_PATH',     ROOT_PATH . '/storage');

// ============================================================
// Configuración de errores según entorno
// ============================================================
if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
    ini_set('error_log', STORAGE_PATH . '/logs/app.log');
}
