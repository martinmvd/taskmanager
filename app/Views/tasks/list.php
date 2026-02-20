<?php
$grouped = [];
foreach (array_keys(\App\Models\Task::STATUSES) as $s) {
    $grouped[$s] = [];
}
foreach ($tasks as $task) {
    $grouped[$task['status']][] = $task;
}
?>
<div class="page-header">
    <h2>Tareas</h2>
    <?php if (\App\Core\Auth::isAdmin()): ?>
        <a href="<?= url('task.create') ?>" class="btn btn--primary">+ Nueva tarea</a>
    <?php endif ?>
</div>

<?php if (empty($tasks)): ?>
    <p class="empty-state">No hay tareas disponibles.</p>
<?php else: ?>
<!-- Vista Kanban -->
<div class="kanban-board">
    <?php foreach ($grouped as $status => $statusTasks): ?>
    <div class="kanban-column" data-status="<?= e($status) ?>">
        <div class="kanban-column-header">
            <span class="badge badge--status badge--<?= e($status) ?>"><?= e($statusLabels[$status]) ?></span>
            <span class="kanban-count"><?= count($statusTasks) ?></span>
        </div>
        <div class="kanban-cards">
            <?php if (empty($statusTasks)): ?>
                <p class="kanban-empty">Sin tareas</p>
            <?php else: ?>
                <?php foreach ($statusTasks as $task): ?>
                <div class="kanban-card">
                    <div class="kanban-card-priority badge--priority badge--<?= e($task['priority']) ?>"></div>
                    <a class="kanban-card-title" href="<?= url('task.detail', ['id' => $task['id']]) ?>">
                        <?= e($task['title']) ?>
                    </a>
                    <?php if ($task['assigned_name']): ?>
                    <div class="kanban-card-meta">
                        <span class="kanban-avatar" title="<?= e($task['assigned_name']) ?>">
                            <?= e(mb_substr($task['assigned_name'], 0, 1)) ?>
                        </span>
                        <?= e($task['assigned_name']) ?>
                    </div>
                    <?php endif ?>
                    <?php if ($task['due_date']): ?>
                    <?php
                        $due       = new DateTime($task['due_date']);
                        $today     = new DateTime('today');
                        $isOverdue = $due < $today && !in_array($task['status'], ['completed', 'cancelled']);
                    ?>
                    <div class="kanban-card-due <?= $isOverdue ? 'text-danger' : '' ?>">
                        <?= $due->format('d/m/Y') ?>
                    </div>
                    <?php endif ?>
                </div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </div>
    <?php endforeach ?>
</div>
<?php endif ?>
