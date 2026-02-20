<div class="page-header">
    <h2>Dashboard</h2>
    <?php if (\App\Core\Auth::isAdmin()): ?>
        <a href="<?= url('task.create') ?>" class="btn btn--primary">+ Nueva tarea</a>
    <?php endif ?>
</div>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card stat-card--pending">
        <span class="stat-number"><?= $stats['pending'] ?></span>
        <span class="stat-label">Pendientes</span>
    </div>
    <div class="stat-card stat-card--in-progress">
        <span class="stat-number"><?= $stats['in_progress'] ?></span>
        <span class="stat-label">En progreso</span>
    </div>
    <div class="stat-card stat-card--in-review">
        <span class="stat-number"><?= $stats['in_review'] ?></span>
        <span class="stat-label">En revisión</span>
    </div>
    <div class="stat-card stat-card--completed">
        <span class="stat-number"><?= $stats['completed'] ?></span>
        <span class="stat-label">Completadas</span>
    </div>
    <div class="stat-card stat-card--time">
        <span class="stat-number"><?= formatSeconds($todaySeconds) ?></span>
        <span class="stat-label">Tiempo hoy</span>
    </div>
</div>

<!-- Tareas recientes -->
<section class="section">
    <h3 class="section-title">
        <?= \App\Core\Auth::isAdmin() ? 'Tareas recientes (todas)' : 'Mis tareas recientes' ?>
    </h3>

    <?php if (empty($recentTasks)): ?>
        <p class="empty-state">No hay tareas aún.
            <?php if (\App\Core\Auth::isAdmin()): ?>
                <a href="<?= url('task.create') ?>">Crea la primera</a>.
            <?php endif ?>
        </p>
    <?php else: ?>
        <div class="task-table-wrapper">
            <table class="task-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Asignado a</th>
                        <th>Fecha límite</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTasks as $task): ?>
                    <tr>
                        <td>
                            <a href="<?= url('task.detail', ['id' => $task['id']]) ?>"><?= e($task['title']) ?></a>
                        </td>
                        <td>
                            <span class="badge badge--status badge--<?= e($task['status']) ?>">
                                <?= e($statusLabels[$task['status']] ?? $task['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge--priority badge--<?= e($task['priority']) ?>">
                                <?= e($priorityLabels[$task['priority']] ?? $task['priority']) ?>
                            </span>
                        </td>
                        <td><?= e($task['assigned_name'] ?? '—') ?></td>
                        <td>
                            <?php if ($task['due_date']): ?>
                                <?php
                                $due       = new DateTime($task['due_date']);
                                $today     = new DateTime('today');
                                $isOverdue = $due < $today && !in_array($task['status'], ['completed', 'cancelled']);
                                ?>
                                <span class="<?= $isOverdue ? 'text-danger' : '' ?>">
                                    <?= $due->format('d/m/Y') ?>
                                </span>
                            <?php else: ?>
                                —
                            <?php endif ?>
                        </td>
                        <td>
                            <a href="<?= url('task.detail', ['id' => $task['id']]) ?>" class="btn btn--sm btn--secondary">Ver</a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <p class="text-right mt-1">
            <a href="<?= url('tasks') ?>">Ver todas las tareas →</a>
        </p>
    <?php endif ?>
</section>
