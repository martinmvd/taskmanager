<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de sesión de tiempo (cronómetro).
 */
class TimeSession extends BaseModel
{
    protected string $table = 'time_sessions';

    /**
     * Obtiene la sesión activa o pausada de un usuario para una tarea.
     */
    public function getActive(int $taskId, int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM `time_sessions`
             WHERE `task_id` = :task_id
               AND `user_id` = :user_id
               AND `ended_at` IS NULL',
            [':task_id' => $taskId, ':user_id' => $userId]
        );
    }

    /**
     * Inicia una nueva sesión de tiempo.
     * Lanza excepción si ya hay una activa.
     */
    public function start(int $taskId, int $userId): int
    {
        $active = $this->getActive($taskId, $userId);
        if ($active !== null) {
            throw new \RuntimeException('Ya existe una sesión activa para esta tarea.');
        }

        $this->query(
            'INSERT INTO `time_sessions` (`task_id`, `user_id`, `started_at`) VALUES (:tid, :uid, NOW())',
            [':tid' => $taskId, ':uid' => $userId]
        );
        return $this->lastInsertId();
    }

    /**
     * Pausa la sesión activa.
     */
    public function pause(int $sessionId): void
    {
        $this->query(
            'UPDATE `time_sessions` SET `paused_at` = NOW() WHERE `id` = :id AND `paused_at` IS NULL AND `ended_at` IS NULL',
            [':id' => $sessionId]
        );
    }

    /**
     * Reanuda una sesión pausada, acumulando los segundos de pausa.
     */
    public function resume(int $sessionId): void
    {
        $this->query(
            'UPDATE `time_sessions`
             SET `paused_seconds` = `paused_seconds` + TIMESTAMPDIFF(SECOND, `paused_at`, NOW()),
                 `paused_at`      = NULL
             WHERE `id` = :id AND `paused_at` IS NOT NULL AND `ended_at` IS NULL',
            [':id' => $sessionId]
        );
    }

    /**
     * Cierra la sesión, acumulando pausas pendientes si la hubiera.
     */
    public function stop(int $sessionId, ?string $note = null): void
    {
        // Si estaba pausada, acumular antes de cerrar
        $session = $this->findById($sessionId);
        if ($session && $session['paused_at'] !== null) {
            $this->resume($sessionId);
        }

        $this->query(
            'UPDATE `time_sessions`
             SET `ended_at` = NOW(), `note` = :note
             WHERE `id` = :id AND `ended_at` IS NULL',
            [':note' => $note, ':id' => $sessionId]
        );
    }

    /**
     * Segundos trabajados en la sesión actual (sin contar tiempo en pausa).
     */
    public function currentSeconds(array $session): int
    {
        if ($session['ended_at'] !== null) {
            $end = new \DateTimeImmutable($session['ended_at']);
        } elseif ($session['paused_at'] !== null) {
            $end = new \DateTimeImmutable($session['paused_at']);
        } else {
            $end = new \DateTimeImmutable();
        }

        $start   = new \DateTimeImmutable($session['started_at']);
        $elapsed = $end->getTimestamp() - $start->getTimestamp();
        return max(0, $elapsed - (int) $session['paused_seconds']);
    }

    /**
     * Historial de sesiones de una tarea.
     */
    public function forTask(int $taskId): array
    {
        return $this->fetchAll(
            'SELECT ts.*, u.name AS user_name,
                    TIMESTAMPDIFF(SECOND, ts.started_at, COALESCE(ts.ended_at, NOW())) - ts.paused_seconds AS worked_seconds
             FROM `time_sessions` ts
             JOIN `users` u ON ts.user_id = u.id
             WHERE ts.task_id = :tid
             ORDER BY ts.started_at DESC',
            [':tid' => $taskId]
        );
    }

    /**
     * Total de segundos trabajados en una tarea (todos los usuarios).
     */
    public function totalForTask(int $taskId): int
    {
        $row = $this->fetchOne(
            'SELECT COALESCE(SUM(
                TIMESTAMPDIFF(SECOND, started_at, COALESCE(ended_at, NOW())) - paused_seconds
             ), 0) AS total
             FROM `time_sessions`
             WHERE task_id = :tid',
            [':tid' => $taskId]
        );
        return (int) ($row['total'] ?? 0);
    }

    /**
     * Total de segundos trabajados hoy por un usuario.
     */
    public function todayForUser(int $userId): int
    {
        $row = $this->fetchOne(
            'SELECT COALESCE(SUM(
                TIMESTAMPDIFF(SECOND, started_at, COALESCE(ended_at, NOW())) - paused_seconds
             ), 0) AS total
             FROM `time_sessions`
             WHERE user_id = :uid AND DATE(started_at) = CURDATE()',
            [':uid' => $userId]
        );
        return (int) ($row['total'] ?? 0);
    }
}
