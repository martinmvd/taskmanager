<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Protección CSRF mediante token en sesión.
 */
final class Csrf
{
    private const TOKEN_KEY = 'csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::TOKEN_KEY])) {
            $_SESSION[self::TOKEN_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::TOKEN_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }

    public static function validate(?string $token): bool
    {
        if (empty($token) || empty($_SESSION[self::TOKEN_KEY])) {
            return false;
        }
        return hash_equals($_SESSION[self::TOKEN_KEY], $token);
    }

    public static function verifyRequest(): void
    {
        $token = $_POST['csrf_token']
              ?? $_SERVER['HTTP_X_CSRF_TOKEN']
              ?? null;

        if (!self::validate($token)) {
            http_response_code(403);
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Token CSRF inválido.']);
            } else {
                Session::flash('error', 'Token de seguridad inválido. Recarga la página e inténtalo de nuevo.');
                header('Location: ' . APP_URL . '/?action=dashboard');
            }
            exit;
        }
    }
}
