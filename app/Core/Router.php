<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router de la aplicación.
 * Lee la acción del query string, verifica el rol y despacha al controlador.
 */
final class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(): void
    {
        $action = Request::action();

        // Acción por defecto según estado de sesión
        if ($action === 'dashboard' && !Auth::check()) {
            $action = 'login';
        }

        // Ruta no encontrada
        if (!isset($this->routes[$action])) {
            if (Auth::check()) {
                Response::redirect('dashboard');
            } else {
                Response::redirect('login');
            }
            return;
        }

        [$controllerClass, $method, $requiredRole] = $this->routes[$action];

        // Control de acceso
        match ($requiredRole) {
            'guest'  => $this->handleGuestRoute(),
            'admin'  => Auth::requireAdmin(),
            'any'    => Auth::requireAuth(),
            'public' => null, // acceso libre, sin sesión requerida
            default  => null,
        };

        // Instanciar controlador y ejecutar método
        if (!class_exists($controllerClass)) {
            Response::abort(500, "Controlador no encontrado: {$controllerClass}");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            Response::abort(500, "Método no encontrado: {$controllerClass}::{$method}");
        }

        $controller->$method();
    }

    /**
     * Si el usuario ya está logueado, redirige al dashboard.
     */
    private function handleGuestRoute(): void
    {
        if (Auth::check()) {
            Response::redirect('dashboard');
        }
    }
}
