<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Csrf, Request, Response, Session, View};
use App\Models\User;

class AuthController
{
    public function login(): void
    {
        if (Request::isPost()) {
            Csrf::verifyRequest();

            $email    = Request::post('email', '');
            $password = Request::post('password', '');

            $userModel = new User();
            $user      = $userModel->findByEmail($email);

            if ($user && $userModel->verifyPassword($password, $user['password_hash'])) {
                Auth::login($user);
                Response::redirect('dashboard');
            }

            Session::flash('error', 'Correo o contraseña incorrectos.');
        }

        View::render('auth/login', [
            'csrf' => Csrf::field(),
            'title' => 'Iniciar sesión',
        ], 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        Response::redirect('login');
    }
}
