<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Helpers para respuestas HTTP.
 */
final class Response
{
    public static function redirect(string $action, array $params = []): never
    {
        $url = APP_URL . '/?action=' . $action;
        foreach ($params as $key => $value) {
            $url .= '&' . urlencode($key) . '=' . urlencode((string) $value);
        }
        header('Location: ' . $url);
        exit;
    }

    public static function redirectTo(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    public static function json(mixed $data, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    public static function abort(int $code, string $message = ''): never
    {
        http_response_code($code);
        if (Request::isAjax()) {
            self::json(['error' => $message ?: 'Error ' . $code], $code);
        }
        echo '<!DOCTYPE html><html><head><title>Error ' . $code . '</title></head>';
        echo '<body><h1>' . $code . '</h1><p>' . htmlspecialchars($message) . '</p></body></html>';
        exit;
    }
}
