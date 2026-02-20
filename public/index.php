<?php

declare(strict_types=1);

/**
 * TaskManager — Entry point único
 * Todo el tráfico HTTP pasa por aquí.
 */

// ---- Autoloader PSR-4 simplificado (sin Composer) ----
spl_autoload_register(function (string $class): void {
    // Namespace raíz: App\ → app/
    $prefix = 'App\\';
    $base   = dirname(__DIR__) . '/app/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file     = $base . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// ---- Configuración de la aplicación ----
require_once dirname(__DIR__) . '/app/Config/App.php';

// ---- Inicializar sesión segura ----
\App\Core\Session::start();

// ---- Cargar rutas ----
$routes = require dirname(__DIR__) . '/app/Config/Routes.php';

// ---- Despachar ----
$router = new \App\Core\Router($routes);
$router->dispatch();
