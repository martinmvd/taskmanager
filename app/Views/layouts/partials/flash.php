<?php
$success = \App\Core\Session::getFlash('success');
$error   = \App\Core\Session::getFlash('error');
?>
<?php if ($success): ?>
    <div class="alert alert--success" role="alert">
        <?= e($success) ?>
        <button class="alert-close" onclick="this.parentElement.remove()" aria-label="Cerrar">&times;</button>
    </div>
<?php endif ?>
<?php if ($error): ?>
    <div class="alert alert--error" role="alert">
        <?= e($error) ?>
        <button class="alert-close" onclick="this.parentElement.remove()" aria-label="Cerrar">&times;</button>
    </div>
<?php endif ?>
