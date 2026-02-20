<?php
$user    = \App\Core\Auth::user();
$isAdmin = \App\Core\Auth::isAdmin();
$action  = \App\Core\Request::action();
?>
<nav class="navbar">
    <div class="navbar-brand">
        <a href="<?= url('dashboard') ?>" class="brand-link"><?= e(APP_NAME) ?></a>
    </div>
    <ul class="navbar-menu">
        <li class="<?= str_starts_with($action, 'dashboard') ? 'active' : '' ?>">
            <a href="<?= url('dashboard') ?>">Dashboard</a>
        </li>
        <li class="<?= str_starts_with($action, 'task') ? 'active' : '' ?>">
            <a href="<?= url('tasks') ?>">Tareas</a>
        </li>
        <?php if ($isAdmin): ?>
        <li class="<?= str_starts_with($action, 'admin') ? 'active' : '' ?>">
            <a href="<?= url('admin.users') ?>">Usuarios</a>
        </li>
        <?php endif ?>
    </ul>
    <div class="navbar-user">
        <span class="user-name"><?= e($user['name']) ?></span>
        <span class="user-role badge badge--<?= $isAdmin ? 'admin' : 'dev' ?>">
            <?= $isAdmin ? 'Admin' : 'Dev' ?>
        </span>
        <a href="<?= url('logout') ?>" class="btn-logout">Salir</a>
    </div>
</nav>
