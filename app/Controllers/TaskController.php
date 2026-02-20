<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, Csrf, Request, Response, Session, View};
use App\Models\{Activity, Task, TimeSession, User};

class TaskController
{
    public function list(): void
    {
        $taskModel = new Task();
        $userId    = Auth::id();
        $tasks     = Auth::isAdmin()
            ? $taskModel->allWithUsers()
            : $taskModel->forUser($userId);

        View::render('tasks/list', [
            'title'          => 'Tareas',
            'tasks'          => $tasks,
            'statusLabels'   => Task::STATUSES,
            'priorityLabels' => Task::PRIORITIES,
        ]);
    }

    public function create(): void
    {
        $users = (new User())->allActive();
        View::render('tasks/create', [
            'title'          => 'Nueva tarea',
            'users'          => $users,
            'statusLabels'   => Task::STATUSES,
            'priorityLabels' => Task::PRIORITIES,
            'csrf'           => Csrf::field(),
        ]);
    }

    public function store(): void
    {
        Csrf::verifyRequest();

        $data   = Request::all();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Response::redirect('task.create');
        }

        $taskModel = new Task();
        $taskId    = $taskModel->create($data, Auth::id());

        (new Activity())->log(
            $taskId,
            Auth::id(),
            'status_change',
            'Tarea creada con estado: ' . (Task::STATUSES[$data['status'] ?? 'pending'] ?? 'Pendiente')
        );

        Session::flash('success', 'Tarea creada correctamente.');
        Response::redirect('task.detail', ['id' => $taskId]);
    }

    public function edit(): void
    {
        $id   = Request::getInt('id');
        $task = $this->findOrFail($id);

        $users = (new User())->allActive();
        View::render('tasks/edit', [
            'title'          => 'Editar tarea',
            'task'           => $task,
            'users'          => $users,
            'priorityLabels' => Task::PRIORITIES,
            'csrf'           => Csrf::field(),
        ]);
    }

    public function update(): void
    {
        Csrf::verifyRequest();

        $id   = Request::postInt('id');
        $task = $this->findOrFail($id);

        // Solo admin puede cambiar todos los campos
        if (!Auth::isAdmin() && (int) $task['assigned_to'] !== Auth::id()) {
            Response::abort(403, 'Sin permisos para editar esta tarea.');
        }

        $data   = Request::all();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Response::redirect('task.edit', ['id' => $id]);
        }

        $taskModel = new Task();
        $taskModel->update($id, $data);

        // Log de reasignación si cambió el usuario
        if (Auth::isAdmin() && isset($data['assigned_to'])) {
            $newAssigned = (int) $data['assigned_to'];
            $oldAssigned = (int) $task['assigned_to'];
            if ($newAssigned !== $oldAssigned) {
                (new Activity())->log($id, Auth::id(), 'assignment_change', 'Tarea reasignada.', [
                    'from' => $oldAssigned,
                    'to'   => $newAssigned,
                ]);
            }
        }

        Session::flash('success', 'Tarea actualizada correctamente.');
        Response::redirect('task.detail', ['id' => $id]);
    }

    public function detail(): void
    {
        $id      = Request::getInt('id');
        $task    = $this->findOrFail($id);

        if (!Auth::canAccessTask($task)) {
            Response::abort(403, 'Sin permisos para ver esta tarea.');
        }

        $activityModel = new Activity();
        $timerModel    = new TimeSession();

        $activeSession = $timerModel->getActive($id, Auth::id());
        $totalSeconds  = $timerModel->totalForTask($id);
        $sessions      = $timerModel->forTask($id);
        $activity      = $activityModel->forTask($id);

        $currentSeconds = $activeSession ? $timerModel->currentSeconds($activeSession) : 0;

        View::render('tasks/detail', [
            'title'          => $task['title'],
            'task'           => $task,
            'activity'       => $activity,
            'sessions'       => $sessions,
            'activeSession'  => $activeSession,
            'currentSeconds' => $currentSeconds,
            'totalSeconds'   => $totalSeconds,
            'statusLabels'   => Task::STATUSES,
            'priorityLabels' => Task::PRIORITIES,
            'transitions'    => Task::STATUS_TRANSITIONS[$task['status']] ?? [],
            'csrf'           => Csrf::field(),
        ]);
    }

    public function updateStatus(): void
    {
        Csrf::verifyRequest();

        $id        = Request::postInt('id');
        $newStatus = Request::post('status', '');
        $task      = $this->findOrFail($id);

        if (!Auth::canAccessTask($task)) {
            Response::abort(403, 'Sin permisos.');
        }

        $taskModel = new Task();
        if (!$taskModel->canTransition($task['status'], $newStatus)) {
            Session::flash('error', 'Transición de estado no permitida.');
            Response::redirect('task.detail', ['id' => $id]);
        }

        $taskModel->updateStatus($id, $newStatus);

        (new Activity())->log($id, Auth::id(), 'status_change',
            'Estado cambiado de "' . Task::STATUSES[$task['status']] . '" a "' . Task::STATUSES[$newStatus] . '".',
            ['from' => $task['status'], 'to' => $newStatus]
        );

        Session::flash('success', 'Estado actualizado.');
        Response::redirect('task.detail', ['id' => $id]);
    }

    public function delete(): void
    {
        Csrf::verifyRequest();

        $id = Request::postInt('id');
        $this->findOrFail($id);

        (new Task())->delete($id);

        Session::flash('success', 'Tarea eliminada.');
        Response::redirect('tasks');
    }

    // ---- Helpers privados ----

    private function findOrFail(int $id): array
    {
        $task = (new Task())->findWithUsers($id);
        if ($task === null) {
            Response::abort(404, 'Tarea no encontrada.');
        }
        return $task;
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['title'])) {
            $errors[] = 'El título es obligatorio.';
        }
        if (strlen($data['title'] ?? '') > 255) {
            $errors[] = 'El título no puede superar 255 caracteres.';
        }
        if (!empty($data['due_date']) && !strtotime($data['due_date'])) {
            $errors[] = 'La fecha límite no es válida.';
        }
        if (!empty($data['estimated_minutes']) && (!is_numeric($data['estimated_minutes']) || (int)$data['estimated_minutes'] < 0)) {
            $errors[] = 'La estimación de tiempo debe ser un número positivo.';
        }
        return $errors;
    }
}
