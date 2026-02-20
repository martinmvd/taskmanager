<div class="page-header">
    <h2>Gestión de usuarios</h2>
    <a href="<?= url('admin.user.create') ?>" class="btn btn--primary">+ Nuevo usuario</a>
</div>

<div class="admin-table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Creado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr class="<?= !$u['is_active'] ? 'row-inactive' : '' ?>">
                <td><?= e($u['id']) ?></td>
                <td><?= e($u['name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td>
                    <span class="badge badge--<?= $u['role'] === 'admin' ? 'admin' : 'dev' ?>">
                        <?= $u['role'] === 'admin' ? 'Admin' : 'Developer' ?>
                    </span>
                </td>
                <td>
                    <span class="badge badge--<?= $u['is_active'] ? 'active' : 'inactive' ?>">
                        <?= $u['is_active'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td><?= e((new DateTime($u['created_at']))->format('d/m/Y')) ?></td>
                <td class="actions-cell">
                    <a href="<?= url('admin.user.edit', ['id' => $u['id']]) ?>" class="btn btn--sm btn--secondary">Editar</a>
                    <?php if ((int)$u['id'] !== \App\Core\Auth::id()): ?>
                    <form method="POST" action="<?= url('admin.user.toggle') ?>" style="display:inline"
                          onsubmit="return confirm('¿Cambiar estado del usuario <?= e($u['name']) ?>?')">
                        <?= $csrf ?>
                        <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                        <button type="submit" class="btn btn--sm <?= $u['is_active'] ? 'btn--warning' : 'btn--success' ?>">
                            <?= $u['is_active'] ? 'Desactivar' : 'Activar' ?>
                        </button>
                    </form>
                    <?php endif ?>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
