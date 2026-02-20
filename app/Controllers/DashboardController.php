<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Auth, View};
use App\Models\{Task, TimeSession};

class DashboardController
{
    public function index(): void
    {
        $taskModel    = new Task();
        $timerModel   = new TimeSession();
        $userId       = Auth::id();
        $isAdmin      = Auth::isAdmin();

        $stats        = $taskModel->stats($isAdmin ? null : $userId);
        $recentTasks  = $isAdmin
            ? array_slice($taskModel->allWithUsers(), 0, 10)
            : array_slice($taskModel->forUser($userId), 0, 10);

        $todaySeconds = $timerModel->todayForUser($userId);

        View::render('dashboard/index', [
            'title'        => 'Dashboard',
            'stats'        => $stats,
            'recentTasks'  => $recentTasks,
            'todaySeconds' => $todaySeconds,
            'statusLabels' => Task::STATUSES,
            'priorityLabels' => Task::PRIORITIES,
        ]);
    }
}
