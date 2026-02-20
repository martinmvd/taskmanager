<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Csrf, Request, Response};
use App\Models\{Activity, Task};

class ActivityController
{
    public function add(): void
    {
        Csrf::verifyRequest();

        $taskId  = Request::postInt('task_id');
        $content = trim(Request::post('content', ''));

        if (empty($content)) {
            Response::json(['error' => 'El comentario no puede estar vacío.'], 400);
        }
        if (strlen($content) > 2000) {
            Response::json(['error' => 'El comentario no puede superar 2000 caracteres.'], 400);
        }

        $task = (new Task())->findById($taskId);
        if ($task === null) {
            Response::json(['error' => 'Tarea no encontrada.'], 404);
        }
        if (!Auth::canAccessTask($task)) {
            Response::json(['error' => 'Sin permisos.'], 403);
        }

        (new Activity())->log($taskId, Auth::id(), 'comment', $content);

        Response::json([
            'ok'        => true,
            'user_name' => \App\Core\Session::get('user_name'),
            'content'   => $content,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function list(): void
    {
        $taskId = Request::getInt('task_id');

        $task = (new Task())->findById($taskId);
        if ($task === null) {
            Response::json(['error' => 'Tarea no encontrada.'], 404);
        }
        if (!Auth::canAccessTask($task)) {
            Response::json(['error' => 'Sin permisos.'], 403);
        }

        $activityModel = new Activity();
        $rows          = $activityModel->forTask($taskId);
        $labels        = $activityModel->typeLabels();

        Response::json([
            'ok'       => true,
            'activity' => array_map(static function (array $row) use ($labels): array {
                return [
                    'id'        => (int) $row['id'],
                    'type'      => $row['type'],
                    'typeLabel' => $labels[$row['type']] ?? $row['type'],
                    'content'   => $row['content'],
                    'user_name' => $row['user_name'],
                    'created_at' => $row['created_at'],
                ];
            }, $rows),
        ]);
    }
}
