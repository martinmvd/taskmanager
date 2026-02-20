<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de usuario.
 */
class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM `users` WHERE `email` = :email AND `is_active` = 1',
            [':email' => $email]
        );
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT `id`, `name`, `email`, `role`, `is_active`, `created_at`
             FROM `users`
             ORDER BY `role` ASC, `name` ASC'
        );
    }

    public function allActive(): array
    {
        return $this->fetchAll(
            'SELECT `id`, `name`, `role`
             FROM `users`
             WHERE `is_active` = 1
             ORDER BY `name` ASC'
        );
    }

    public function create(string $name, string $email, string $password, string $role): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->query(
            'INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES (:name, :email, :hash, :role)',
            [':name' => $name, ':email' => $email, ':hash' => $hash, ':role' => $role]
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $fields = [];
        $params = [':id' => $id];

        if (isset($data['name'])) {
            $fields[] = '`name` = :name';
            $params[':name'] = $data['name'];
        }
        if (isset($data['email'])) {
            $fields[] = '`email` = :email';
            $params[':email'] = $data['email'];
        }
        if (!empty($data['password'])) {
            $fields[] = '`password_hash` = :hash';
            $params[':hash'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }
        if (isset($data['role'])) {
            $fields[] = '`role` = :role';
            $params[':role'] = $data['role'];
        }
        if (isset($data['is_active'])) {
            $fields[] = '`is_active` = :is_active';
            $params[':is_active'] = (int) $data['is_active'];
        }

        if (empty($fields)) {
            return;
        }

        $this->query(
            'UPDATE `users` SET ' . implode(', ', $fields) . ' WHERE `id` = :id',
            $params
        );
    }

    public function toggleActive(int $id): void
    {
        $this->query(
            'UPDATE `users` SET `is_active` = IF(`is_active` = 1, 0, 1) WHERE `id` = :id',
            [':id' => $id]
        );
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $result = $this->fetchOne(
                'SELECT `id` FROM `users` WHERE `email` = :email AND `id` != :id',
                [':email' => $email, ':id' => $excludeId]
            );
        } else {
            $result = $this->fetchOne(
                'SELECT `id` FROM `users` WHERE `email` = :email',
                [':email' => $email]
            );
        }
        return $result !== null;
    }
}
