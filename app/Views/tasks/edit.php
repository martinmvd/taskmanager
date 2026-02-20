<div class="page-header">
    <h2>Editar tarea</h2>
    <a href="<?= url('task.detail', ['id' => $task['id']]) ?>" class="btn btn--secondary">← Volver</a>
</div>

<div class="form-card">
    <form method="POST" action="<?= url('task.update') ?>">
        <?= $csrf ?>
        <input type="hidden" name="id" value="<?= e($task['id']) ?>">

        <div class="form-group">
            <label for="title">Título <span class="required">*</span></label>
            <input type="text" id="title" name="title" class="form-control" required maxlength="255"
                   value="<?= e($task['title']) ?>">
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" class="form-control" rows="4"><?= e($task['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="priority">Prioridad</label>
                <select id="priority" name="priority" class="form-control">
                    <?php foreach ($priorityLabels as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $task['priority'] === $value ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <?php if (\App\Core\Auth::isAdmin()): ?>
            <div class="form-group">
                <label for="assigned_to">Asignar a</label>
                <select id="assigned_to" name="assigned_to" class="form-control">
                    <option value="">— Sin asignar —</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= e($u['id']) ?>" <?= (int)$task['assigned_to'] === (int)$u['id'] ? 'selected' : '' ?>>
                            <?= e($u['name']) ?> (<?= e($u['role']) ?>)
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <?php endif ?>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="due_date">Fecha límite</label>
                <input type="date" id="due_date" name="due_date" class="form-control"
                       value="<?= e($task['due_date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="estimated_minutes">Tiempo estimado (minutos)</label>
                <input type="number" id="estimated_minutes" name="estimated_minutes" class="form-control"
                       min="0" step="15" value="<?= e($task['estimated_minutes'] ?? '') ?>">
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('task.detail', ['id' => $task['id']]) ?>" class="btn btn--secondary">Cancelar</a>
            <button type="submit" class="btn btn--primary">Guardar cambios</button>
        </div>
    </form>

    <?php if (\App\Core\Auth::isAdmin()): ?>
    <hr class="divider">
    <div class="danger-zone">
        <h4>Zona de peligro</h4>
        <form method="POST" action="<?= url('task.delete') ?>"
              onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea? Esta acción no se puede deshacer.')">
            <?= $csrf ?>
            <input type="hidden" name="id" value="<?= e($task['id']) ?>">
            <button type="submit" class="btn btn--danger">Eliminar tarea</button>
        </form>
    </div>
    <?php endif ?>
</div>
