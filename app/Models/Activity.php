<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de log de actividad (inmutable).
 */
class Activity extends BaseModel
{
    protected string $table = 'activity_log';

    public function log(int $taskId, int $userId, string $type, string $content, ?array $meta = null): void
    {
        $this->query(
            'INSERT INTO `activity_log` (`task_id`, `user_id`, `type`, `content`, `meta`)
             VALUES (:task, :user, :type, :content, :meta)',
            [
                ':task'    => $taskId,
                ':user'    => $userId,
                ':type'    => $type,
                ':content' => $content,
                ':meta'    => $meta !== null ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
            ]
        );
    }

    public function forTask(int $taskId): array
    {
        return $this->fetchAll(
            'SELECT al.*, u.name AS user_name
             FROM `activity_log` al
             JOIN `users` u ON al.user_id = u.id
             WHERE al.task_id = :tid
             ORDER BY al.created_at DESC',
            [':tid' => $taskId]
        );
    }

    public function typeLabels(): array
    {
        return [
            'comment'           => 'Comentario',
            'status_change'     => 'Cambio de estado',
            'assignment_change' => 'Reasignación',
            'time_start'        => 'Inicio de tiempo',
            'time_stop'         => 'Fin de tiempo',
        ];
    }
}
