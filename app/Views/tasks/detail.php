<?php $isAdmin = \App\Core\Auth::isAdmin(); $userId = \App\Core\Auth::id(); ?>
<div class="page-header">
    <div>
        <h2><?= e($task['title']) ?></h2>
        <div class="task-meta-badges">
            <span class="badge badge--status badge--<?= e($task['status']) ?>">
                <?= e($statusLabels[$task['status']]) ?>
            </span>
            <span class="badge badge--priority badge--<?= e($task['priority']) ?>">
                <?= e($priorityLabels[$task['priority']]) ?>
            </span>
        </div>
    </div>
    <div class="page-header-actions">
        <a href="<?= url('tasks') ?>" class="btn btn--secondary">← Tareas</a>
        <?php if ($isAdmin || (int)$task['assigned_to'] === $userId): ?>
            <a href="<?= url('task.edit', ['id' => $task['id']]) ?>" class="btn btn--secondary">Editar</a>
        <?php endif ?>
    </div>
</div>

<div class="detail-layout">
    <!-- Columna principal -->
    <div class="detail-main">

        <!-- Descripción -->
        <?php if ($task['description']): ?>
        <section class="detail-section">
            <h3>Descripción</h3>
            <div class="task-description"><?= nl2br(e($task['description'])) ?></div>
        </section>
        <?php endif ?>

        <!-- Cronómetro -->
        <section class="detail-section timer-section"
                 data-task-id="<?= e($task['id']) ?>"
                 data-active="<?= $activeSession ? '1' : '0' ?>"
                 data-paused="<?= ($activeSession && $activeSession['paused_at']) ? '1' : '0' ?>"
                 data-seconds="<?= $currentSeconds ?>"
                 data-total="<?= $totalSeconds ?>">

            <h3>Cronómetro</h3>
            <div class="timer-display">
                <span class="timer-current" id="timer-display">
                    <?= formatSeconds($currentSeconds) ?>
                </span>
                <span class="timer-label">sesión actual</span>
            </div>
            <div class="timer-total">
                Tiempo total en tarea: <strong id="timer-total"><?= formatSeconds($totalSeconds) ?></strong>
                <?php if ($task['estimated_minutes']): ?>
                    de <?= formatSeconds($task['estimated_minutes'] * 60) ?> estimados
                <?php endif ?>
            </div>

            <?php if (in_array($task['status'], ['in_progress', 'in_review']) || $activeSession): ?>
            <div class="timer-controls">
                <?php if (!$activeSession): ?>
                    <button class="btn btn--primary" id="btn-start">▶ Iniciar</button>
                <?php elseif ($activeSession && $activeSession['paused_at'] === null): ?>
                    <button class="btn btn--warning" id="btn-pause">⏸ Pausar</button>
                    <button class="btn btn--danger" id="btn-stop">⏹ Finalizar</button>
                <?php else: ?>
                    <button class="btn btn--primary" id="btn-resume">▶ Reanudar</button>
                    <button class="btn btn--danger" id="btn-stop">⏹ Finalizar</button>
                <?php endif ?>
            </div>
            <?php endif ?>

            <!-- Historial de sesiones -->
            <?php if (!empty($sessions)): ?>
            <details class="timer-history">
                <summary>Ver historial de sesiones (<?= count($sessions) ?>)</summary>
                <table class="timer-table">
                    <thead><tr><th>Inicio</th><th>Fin</th><th>Trabajado</th><th>Nota</th></tr></thead>
                    <tbody>
                        <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td><?= e((new DateTime($s['started_at']))->format('d/m/Y H:i')) ?></td>
                            <td><?= $s['ended_at'] ? e((new DateTime($s['ended_at']))->format('d/m/Y H:i')) : '<em>activa</em>' ?></td>
                            <td><?= formatSeconds(max(0, (int)$s['worked_seconds'])) ?></td>
                            <td><?= e($s['note'] ?? '') ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </details>
            <?php endif ?>
        </section>

        <!-- Cambio de estado -->
        <?php if (!empty($transitions)): ?>
        <section class="detail-section">
            <h3>Cambiar estado</h3>
            <div class="status-actions">
                <?php foreach ($transitions as $newStatus): ?>
                <form method="POST" action="<?= url('task.status') ?>" style="display:inline">
                    <?= $csrf ?>
                    <input type="hidden" name="id" value="<?= e($task['id']) ?>">
                    <input type="hidden" name="status" value="<?= e($newStatus) ?>">
                    <button type="submit" class="btn btn--status btn--<?= e($newStatus) ?>">
                        → <?= e($statusLabels[$newStatus]) ?>
                    </button>
                </form>
                <?php endforeach ?>
            </div>
        </section>
        <?php endif ?>

        <!-- Log de actividad -->
        <section class="detail-section activity-section" id="activity-section" data-task-id="<?= e($task['id']) ?>">
            <h3>Actividad</h3>
            <div class="activity-list" id="activity-list">
                <?php if (empty($activity)): ?>
                    <p class="empty-state">Sin actividad registrada.</p>
                <?php else: ?>
                    <?php foreach ($activity as $entry): ?>
                    <div class="activity-entry activity-entry--<?= e($entry['type']) ?>">
                        <div class="activity-meta">
                            <strong><?= e($entry['user_name']) ?></strong>
                            <span class="activity-type"><?= e((new \App\Models\Activity())->typeLabels()[$entry['type']] ?? $entry['type']) ?></span>
                            <time datetime="<?= e($entry['created_at']) ?>">
                                <?= e((new DateTime($entry['created_at']))->format('d/m/Y H:i')) ?>
                            </time>
                        </div>
                        <p class="activity-content"><?= nl2br(e($entry['content'])) ?></p>
                    </div>
                    <?php endforeach ?>
                <?php endif ?>
            </div>

            <!-- Formulario de comentario -->
            <form class="comment-form" id="comment-form">
                <textarea
                    id="comment-input"
                    class="form-control"
                    rows="3"
                    placeholder="Añade un comentario o describe qué estás haciendo..."
                    maxlength="2000"
                ></textarea>
                <div class="form-actions">
                    <span class="char-count"><span id="char-count">0</span>/2000</span>
                    <button type="submit" class="btn btn--primary">Comentar</button>
                </div>
            </form>
        </section>
    </div>

    <!-- Columna lateral -->
    <aside class="detail-sidebar">
        <div class="sidebar-card">
            <h4>Información</h4>
            <dl class="task-info-list">
                <dt>Asignado a</dt>
                <dd><?= e($task['assigned_name'] ?? '— Sin asignar —') ?></dd>

                <dt>Creado por</dt>
                <dd><?= e($task['created_name'] ?? '—') ?></dd>

                <dt>Creado el</dt>
                <dd><?= e((new DateTime($task['created_at']))->format('d/m/Y H:i')) ?></dd>

                <?php if ($task['due_date']): ?>
                <dt>Fecha límite</dt>
                <dd>
                    <?php
                    $due       = new DateTime($task['due_date']);
                    $today     = new DateTime('today');
                    $isOverdue = $due < $today && !in_array($task['status'], ['completed', 'cancelled']);
                    ?>
                    <span class="<?= $isOverdue ? 'text-danger' : '' ?>">
                        <?= e($due->format('d/m/Y')) ?>
                        <?= $isOverdue ? '(vencida)' : '' ?>
                    </span>
                </dd>
                <?php endif ?>

                <?php if ($task['estimated_minutes']): ?>
                <dt>Estimación</dt>
                <dd><?= formatSeconds($task['estimated_minutes'] * 60) ?></dd>
                <?php endif ?>
            </dl>
        </div>
    </aside>
</div>
