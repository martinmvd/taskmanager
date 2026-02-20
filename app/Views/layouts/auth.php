<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Acceso') ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/auth.css') ?>">
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h1 class="auth-logo"><?= e(APP_NAME) ?></h1>
                <p class="auth-subtitle">Gestión de tareas</p>
            </div>
            <?php \App\Core\View::partial('layouts/partials/flash') ?>
            <?= $content ?>
        </div>
    </div>
</body>
</html>
