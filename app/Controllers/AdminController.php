<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Csrf, Request, Response, Session, View};
use App\Models\User;

class AdminController
{
    public function users(): void
    {
        $users = (new User())->all();
        View::render('admin/users', [
            'title' => 'Gestión de usuarios',
            'users' => $users,
            'csrf'  => Csrf::field(),
        ]);
    }

    public function createForm(): void
    {
        View::render('admin/user_form', [
            'title'  => 'Nuevo usuario',
            'user'   => null,
            'csrf'   => Csrf::field(),
        ]);
    }

    public function store(): void
    {
        Csrf::verifyRequest();

        $data   = Request::all();
        $errors = $this->validate($data);

        $userModel = new User();
        if ($userModel->emailExists($data['email'] ?? '')) {
            $errors[] = 'Ya existe un usuario con ese correo electrónico.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Response::redirect('admin.user.create');
        }

        $userModel->create(
            $data['name'],
            $data['email'],
            $data['password'],
            $data['role'] ?? 'developer'
        );

        Session::flash('success', 'Usuario creado correctamente.');
        Response::redirect('admin.users');
    }

    public function editForm(): void
    {
        $id   = Request::getInt('id');
        $user = $this->findOrFail($id);

        View::render('admin/user_form', [
            'title' => 'Editar usuario',
            'user'  => $user,
            'csrf'  => Csrf::field(),
        ]);
    }

    public function update(): void
    {
        Csrf::verifyRequest();

        $id   = Request::postInt('id');
        $user = $this->findOrFail($id);

        $data   = Request::all();
        $errors = $this->validate($data, isUpdate: true);

        $userModel = new User();
        if ($userModel->emailExists($data['email'] ?? '', $id)) {
            $errors[] = 'Ya existe otro usuario con ese correo electrónico.';
        }

        // Impedir que el admin se baje de rol a sí mismo
        if ((int) $user['id'] === Auth::id() && ($data['role'] ?? '') !== 'admin') {
            $errors[] = 'No puedes cambiarte el rol a ti mismo.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Response::redirect('admin.user.edit', ['id' => $id]);
        }

        $userModel->update($id, $data);

        Session::flash('success', 'Usuario actualizado correctamente.');
        Response::redirect('admin.users');
    }

    public function toggle(): void
    {
        Csrf::verifyRequest();

        $id = Request::postInt('id');

        if ($id === Auth::id()) {
            Session::flash('error', 'No puedes desactivarte a ti mismo.');
            Response::redirect('admin.users');
        }

        $this->findOrFail($id);
        (new User())->toggleActive($id);

        Session::flash('success', 'Estado del usuario actualizado.');
        Response::redirect('admin.users');
    }

    // ---- Helpers privados ----

    private function findOrFail(int $id): array
    {
        $user = (new User())->findById($id);
        if ($user === null) {
            Response::abort(404, 'Usuario no encontrado.');
        }
        return $user;
    }

    private function validate(array $data, bool $isUpdate = false): array
    {
        $errors = [];
        if (empty($data['name'])) {
            $errors[] = 'El nombre es obligatorio.';
        }
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Introduce un correo electrónico válido.';
        }
        if (!$isUpdate && empty($data['password'])) {
            $errors[] = 'La contraseña es obligatoria.';
        }
        if (!empty($data['password']) && strlen($data['password']) < 8) {
            $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if (!in_array($data['role'] ?? '', ['admin', 'developer'], true)) {
            $errors[] = 'Rol no válido.';
        }
        return $errors;
    }
}
