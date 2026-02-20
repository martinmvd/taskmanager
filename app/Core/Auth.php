<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Verificación de autenticación y control de acceso por rol.
 */
final class Auth
{
    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function id(): ?int
    {
        return Session::get('user_id');
    }

    public static function role(): string
    {
        return Session::get('user_role', '');
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function user(): array
    {
        return [
            'id'   => Session::get('user_id'),
            'name' => Session::get('user_name'),
            'role' => Session::get('user_role'),
        ];
    }

    /**
     * Requiere que el usuario esté autenticado.
     * Si no, redirige al login.
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Debes iniciar sesión para acceder.');
            Response::redirect('login');
        }
    }

    /**
     * Requiere que el usuario sea administrador.
     */
    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::isAdmin()) {
            Response::abort(403, 'No tienes permisos para acceder a esta sección.');
        }
    }

    /**
     * Verifica que el usuario pueda acceder a una tarea.
     * Admin: cualquier tarea. Developer: solo las asignadas a él.
     */
    public static function canAccessTask(array $task): bool
    {
        if (self::isAdmin()) {
            return true;
        }
        return (int) $task['assigned_to'] === self::id();
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('user_id',   (int) $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('user_role', $user['role']);
        Session::set('last_activity', time());
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
