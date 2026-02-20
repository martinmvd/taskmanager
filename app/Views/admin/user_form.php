<div class="page-header">
    <h2><?= e($title) ?></h2>
    <a href="<?= url('admin.users') ?>" class="btn btn--secondary">← Volver</a>
</div>

<div class="form-card">
    <form method="POST" action="<?= $user ? url('admin.user.update') : url('admin.user.store') ?>">
        <?= $csrf ?>
        <?php if ($user): ?>
            <input type="hidden" name="id" value="<?= e($user['id']) ?>">
        <?php endif ?>

        <div class="form-group">
            <label for="name">Nombre <span class="required">*</span></label>
            <input type="text" id="name" name="name" class="form-control" required maxlength="100"
                   value="<?= e($user['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico <span class="required">*</span></label>
            <input type="email" id="email" name="email" class="form-control" required maxlength="150"
                   value="<?= e($user['email'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">
                    Contraseña <?= $user ? '<small>(dejar en blanco para no cambiar)</small>' : '<span class="required">*</span>' ?>
                </label>
                <input type="password" id="password" name="password" class="form-control"
                       <?= !$user ? 'required' : '' ?> minlength="8"
                       autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="role">Rol <span class="required">*</span></label>
                <select id="role" name="role" class="form-control">
                    <option value="developer" <?= ($user['role'] ?? '') === 'developer' ? 'selected' : '' ?>>Desarrollador</option>
                    <option value="admin"     <?= ($user['role'] ?? '') === 'admin'     ? 'selected' : '' ?>>Administrador</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('admin.users') ?>" class="btn btn--secondary">Cancelar</a>
            <button type="submit" class="btn btn--primary">
                <?= $user ? 'Guardar cambios' : 'Crear usuario' ?>
            </button>
        </div>
    </form>
</div>
