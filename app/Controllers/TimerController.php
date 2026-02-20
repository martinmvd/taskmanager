<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Csrf, Request, Response};
use App\Models\{Activity, Task, TimeSession};

class TimerController
{
    public function start(): void
    {
        Csrf::verifyRequest();

        $taskId = Request::postInt('task_id');
        $this->verifyTaskAccess($taskId);

        $timer = new TimeSession();
        try {
            $sessionId = $timer->start($taskId, Auth::id());
        } catch (\RuntimeException $e) {
            Response::json(['error' => $e->getMessage()], 400);
        }

        (new Activity())->log($taskId, Auth::id(), 'time_start', 'Sesión de tiempo iniciada.');

        Response::json([
            'ok'         => true,
            'session_id' => $sessionId,
            'started_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function pause(): void
    {
        Csrf::verifyRequest();

        $taskId  = Request::postInt('task_id');
        $session = $this->getActiveSession($taskId);

        (new TimeSession())->pause((int) $session['id']);

        Response::json(['ok' => true, 'paused_at' => date('Y-m-d H:i:s')]);
    }

    public function resume(): void
    {
        Csrf::verifyRequest();

        $taskId  = Request::postInt('task_id');
        $session = $this->getActiveSession($taskId);

        (new TimeSession())->resume((int) $session['id']);

        Response::json(['ok' => true, 'resumed_at' => date('Y-m-d H:i:s')]);
    }

    public function stop(): void
    {
        Csrf::verifyRequest();

        $taskId  = Request::postInt('task_id');
        $note    = Request::post('note', '');
        $session = $this->getActiveSession($taskId);

        $timerModel = new TimeSession();
        $timerModel->stop((int) $session['id'], $note ?: null);

        $worked = $timerModel->currentSeconds($timerModel->findById((int) $session['id']));

        (new Activity())->log(
            $taskId,
            Auth::id(),
            'time_stop',
            'Sesión de tiempo finalizada. Tiempo trabajado: ' . formatSeconds($worked) . ($note ? ' — ' . $note : '.')
        );

        Response::json([
            'ok'             => true,
            'worked_seconds' => $worked,
            'total_seconds'  => (new TimeSession())->totalForTask($taskId),
        ]);
    }

    public function status(): void
    {
        $taskId  = Request::getInt('task_id');
        $timer   = new TimeSession();
        $session = $timer->getActive($taskId, Auth::id());

        if ($session === null) {
            Response::json(['active' => false]);
        }

        $current = $timer->currentSeconds($session);
        $total   = $timer->totalForTask($taskId);

        Response::json([
            'active'          => true,
            'paused'          => $session['paused_at'] !== null,
            'current_seconds' => $current,
            'total_seconds'   => $total,
            'session_id'      => (int) $session['id'],
        ]);
    }

    // ---- Helpers privados ----

    private function verifyTaskAccess(int $taskId): void
    {
        $task = (new Task())->findById($taskId);
        if ($task === null) {
            Response::json(['error' => 'Tarea no encontrada.'], 404);
        }
        if (!Auth::canAccessTask($task)) {
            Response::json(['error' => 'Sin permisos.'], 403);
        }
    }

    private function getActiveSession(int $taskId): array
    {
        $this->verifyTaskAccess($taskId);
        $session = (new TimeSession())->getActive($taskId, Auth::id());
        if ($session === null) {
            Response::json(['error' => 'No hay sesión activa.'], 400);
        }
        return $session;
    }
}
