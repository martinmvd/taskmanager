<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de tarea.
 */
class Task extends BaseModel
{
    protected string $table = 'tasks';

    public const STATUSES = [
        'pending'     => 'Pendiente',
        'in_progress' => 'En progreso',
        'in_review'   => 'En revisión',
        'completed'   => 'Completada',
        'cancelled'   => 'Cancelada',
    ];

    public const PRIORITIES = [
        'low'      => 'Baja',
        'medium'   => 'Media',
        'high'     => 'Alta',
        'critical' => 'Crítica',
    ];

    public const STATUS_TRANSITIONS = [
        'pending'     => ['in_progress', 'cancelled'],
        'in_progress' => ['in_review', 'pending', 'cancelled'],
        'in_review'   => ['completed', 'in_progress', 'cancelled'],
        'completed'   => [],
        'cancelled'   => ['pending'],
    ];

    /**
     * Tareas para el admin: todas, con datos de usuario.
     */
    public function allWithUsers(): array
    {
        return $this->fetchAll(
            'SELECT t.*,
                    u1.name AS assigned_name,
                    u2.name AS created_name
             FROM `tasks` t
             LEFT JOIN `users` u1 ON t.assigned_to = u1.id
             LEFT JOIN `users` u2 ON t.created_by = u2.id
             ORDER BY FIELD(t.priority, "critical","high","medium","low"),
                      t.due_date ASC,
                      t.created_at DESC'
        );
    }

    /**
     * Tareas asignadas a un usuario específico.
     */
    public function forUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT t.*,
                    u1.name AS assigned_name,
                    u2.name AS created_name
             FROM `tasks` t
             LEFT JOIN `users` u1 ON t.assigned_to = u1.id
             LEFT JOIN `users` u2 ON t.created_by = u2.id
             WHERE t.assigned_to = :uid
             ORDER BY FIELD(t.priority, "critical","high","medium","low"),
                      t.due_date ASC,
                      t.created_at DESC',
            [':uid' => $userId]
        );
    }

    /**
     * Detalle de una tarea con datos de usuarios.
     */
    public function findWithUsers(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT t.*,
                    u1.name AS assigned_name,
                    u2.name AS created_name
             FROM `tasks` t
             LEFT JOIN `users` u1 ON t.assigned_to = u1.id
             LEFT JOIN `users` u2 ON t.created_by = u2.id
             WHERE t.id = :id',
            [':id' => $id]
        );
    }

    public function create(array $data, int $createdBy): int
    {
        $this->query(
            'INSERT INTO `tasks`
             (`title`, `description`, `status`, `priority`, `assigned_to`, `created_by`, `due_date`, `estimated_minutes`)
             VALUES (:title, :desc, :status, :priority, :assigned, :created_by, :due_date, :estimated)',
            [
                ':title'      => $data['title'],
                ':desc'       => $data['description'] ?: null,
                ':status'     => $data['status'] ?? 'pending',
                ':priority'   => $data['priority'] ?? 'medium',
                ':assigned'   => !empty($data['assigned_to']) ? (int) $data['assigned_to'] : null,
                ':created_by' => $createdBy,
                ':due_date'   => !empty($data['due_date']) ? $data['due_date'] : null,
                ':estimated'  => !empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
            ]
        );
        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query(
            'UPDATE `tasks`
             SET `title` = :title,
                 `description` = :desc,
                 `priority` = :priority,
                 `assigned_to` = :assigned,
                 `due_date` = :due_date,
                 `estimated_minutes` = :estimated
             WHERE `id` = :id',
            [
                ':title'     => $data['title'],
                ':desc'      => $data['description'] ?: null,
                ':priority'  => $data['priority'] ?? 'medium',
                ':assigned'  => !empty($data['assigned_to']) ? (int) $data['assigned_to'] : null,
                ':due_date'  => !empty($data['due_date']) ? $data['due_date'] : null,
                ':estimated' => !empty($data['estimated_minutes']) ? (int) $data['estimated_minutes'] : null,
                ':id'        => $id,
            ]
        );
    }

    public function updateStatus(int $id, string $newStatus): void
    {
        $this->query(
            'UPDATE `tasks` SET `status` = :status WHERE `id` = :id',
            [':status' => $newStatus, ':id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM `tasks` WHERE `id` = :id', [':id' => $id]);
    }

    /**
     * Estadísticas para el dashboard.
     */
    public function stats(?int $userId = null): array
    {
        $where  = $userId ? 'WHERE assigned_to = :uid' : '';
        $params = $userId ? [':uid' => $userId] : [];

        $rows = $this->fetchAll(
            "SELECT `status`, COUNT(*) AS `count` FROM `tasks` {$where} GROUP BY `status`",
            $params
        );

        $stats = array_fill_keys(array_keys(self::STATUSES), 0);
        foreach ($rows as $row) {
            $stats[$row['status']] = (int) $row['count'];
        }
        return $stats;
    }

    /**
     * Verifica si una transición de estado es válida.
     */
    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::STATUS_TRANSITIONS[$from] ?? [], true);
    }
}
