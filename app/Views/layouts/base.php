<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? APP_NAME) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/tasks.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/timer.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
    <?php \App\Core\View::partial('layouts/partials/navbar') ?>

    <main class="main-content">
        <?php \App\Core\View::partial('layouts/partials/flash') ?>
        <?= $content ?>
    </main>

    <footer class="app-footer">
        <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?></p>
    </footer>

    <script>
        window.APP_URL   = '<?= APP_URL ?>';
        window.CSRF_TOKEN = '<?= \App\Core\Csrf::token() ?>';
    </script>
    <script src="<?= asset('js/app.js') ?>"></script>
    <script src="<?= asset('js/csrf.js') ?>"></script>
    <script src="<?= asset('js/timer.js') ?>"></script>
    <script src="<?= asset('js/tasks.js') ?>"></script>
    <script src="<?= asset('js/activity.js') ?>"></script>
</body>
</html>
