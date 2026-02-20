<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Abstracción de la solicitud HTTP con sanitización de entrada.
 */
final class Request
{
    public static function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public static function isPost(): bool
    {
        return self::method() === 'POST';
    }

    public static function isGet(): bool
    {
        return self::method() === 'GET';
    }

    public static function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    public static function action(): string
    {
        return self::get('action', 'dashboard');
    }

    /**
     * Obtiene un valor de $_GET con sanitización básica.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (!isset($_GET[$key])) {
            return $default;
        }
        return self::clean($_GET[$key]);
    }

    /**
     * Obtiene un valor de $_POST con sanitización básica.
     */
    public static function post(string $key, mixed $default = null): mixed
    {
        if (!isset($_POST[$key])) {
            return $default;
        }
        return self::clean($_POST[$key]);
    }

    /**
     * Obtiene todos los datos de $_POST sanitizados.
     */
    public static function all(): array
    {
        $result = [];
        foreach ($_POST as $key => $value) {
            $result[self::clean($key)] = self::clean($value);
        }
        return $result;
    }

    public static function getInt(string $key, int $default = 0): int
    {
        return (int) self::get($key, $default);
    }

    public static function postInt(string $key, int $default = 0): int
    {
        return (int) self::post($key, $default);
    }

    private static function clean(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map([self::class, 'clean'], $value);
        }
        return trim((string) $value);
    }
}
