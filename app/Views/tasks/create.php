<div class="page-header">
    <h2>Nueva tarea</h2>
    <a href="<?= url('tasks') ?>" class="btn btn--secondary">← Volver</a>
</div>

<div class="form-card">
    <form method="POST" action="<?= url('task.store') ?>">
        <?= $csrf ?>

        <div class="form-group">
            <label for="title">Título <span class="required">*</span></label>
            <input type="text" id="title" name="title" class="form-control" required maxlength="255"
                   placeholder="Descripción breve de la tarea">
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" class="form-control" rows="4"
                      placeholder="Detalla qué hay que hacer, criterios de aceptación, etc."></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Estado</label>
                <select id="status" name="status" class="form-control">
                    <?php foreach ($statusLabels as $value => $label): ?>
                        <option value="<?= e($value) ?>"><?= e($label) ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-group">
                <label for="priority">Prioridad</label>
                <select id="priority" name="priority" class="form-control">
                    <?php foreach ($priorityLabels as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $value === 'medium' ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="assigned_to">Asignar a</label>
                <select id="assigned_to" name="assigned_to" class="form-control">
                    <option value="">— Sin asignar —</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= e($u['id']) ?>"><?= e($u['name']) ?> (<?= e($u['role']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="form-group">
                <label for="due_date">Fecha límite</label>
                <input type="date" id="due_date" name="due_date" class="form-control"
                       min="<?= date('Y-m-d') ?>">
            </div>
        </div>

        <div class="form-group form-group--half">
            <label for="estimated_minutes">Tiempo estimado (minutos)</label>
            <input type="number" id="estimated_minutes" name="estimated_minutes" class="form-control"
                   min="0" step="15" placeholder="Ej: 120">
        </div>

        <div class="form-actions">
            <a href="<?= url('tasks') ?>" class="btn btn--secondary">Cancelar</a>
            <button type="submit" class="btn btn--primary">Crear tarea</button>
        </div>
    </form>
</div>
