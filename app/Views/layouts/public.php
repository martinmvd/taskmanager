<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0d0d0d">
    <title><?= e($title ?? 'Saludos') ?> — Peñarol</title>
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/greetings.css') ?>">
</head>
<body class="greetings-body">
    <header class="greetings-topbar">
        <div class="greetings-topbar__brand">
            <span class="greetings-topbar__mark" aria-hidden="true">P</span>
            <div>
                <strong>Peñarol</strong>
                <span>Pantalla Gigante · Estadio Campeón del Siglo</span>
            </div>
        </div>
    </header>

    <main class="greetings-main">
        <?php \App\Core\View::partial('layouts/partials/flash') ?>
        <?= $content ?>
    </main>

    <footer class="greetings-footer">
        <p>&copy; <?= date('Y') ?> Club Atlético Peñarol</p>
    </footer>

    <script>
        window.APP_URL    = '<?= APP_URL ?>';
        window.CSRF_TOKEN  = '<?= \App\Core\Csrf::token() ?>';
    </script>
    <script src="<?= asset('js/greetings.js') ?>"></script>
</body>
</html>
