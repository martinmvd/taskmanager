<?php

declare(strict_types=1);

namespace App\Core {

/**
 * Motor de plantillas PHP con escape automático de variables.
 */
final class View
{
    /**
     * Renderiza una vista dentro de un layout.
     *
     * @param string $view     Ruta relativa desde Views/ (ej: 'tasks/list')
     * @param array  $data     Variables disponibles en la vista
     * @param string $layout   Layout a usar ('base' por defecto)
     */
    public static function render(string $view, array $data = [], string $layout = 'base'): void
    {
        // Extraer variables para la vista
        extract($data, EXTR_SKIP);

        // Capturar el contenido de la vista
        ob_start();
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vista no encontrada: {$view}");
        }
        include $viewFile;
        $content = ob_get_clean();

        // Renderizar el layout con el contenido
        $layoutFile = VIEWS_PATH . '/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \RuntimeException("Layout no encontrado: {$layout}");
        }
        include $layoutFile;
    }

    /**
     * Renderiza una vista parcial (sin layout).
     */
    public static function partial(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = VIEWS_PATH . '/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        }
    }
}

} // namespace App\Core

namespace {

// ============================================================
// Helpers globales (disponibles sin cualificar en todas las vistas,
// que se incluyen sin declaración de namespace propia)
// ============================================================
if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return APP_URL . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url(string $action, array $params = []): string
    {
        $url = APP_URL . '/?action=' . $action;
        foreach ($params as $key => $value) {
            $url .= '&' . urlencode($key) . '=' . urlencode((string) $value);
        }
        return $url;
    }
}

if (!function_exists('formatSeconds')) {
    function formatSeconds(int $seconds): string
    {
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;
        if ($h > 0) {
            return sprintf('%dh %02dm', $h, $m);
        }
        return sprintf('%dm %02ds', $m, $s);
    }
}

} // namespace global
