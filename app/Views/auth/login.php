<form class="auth-form" method="POST" action="<?= url('login') ?>">
    <?= $csrf ?>
    <div class="form-group">
        <label for="email">Correo electrónico</label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control"
            required
            autofocus
            autocomplete="email"
            placeholder="usuario@ejemplo.com"
        >
    </div>
    <div class="form-group">
        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            required
            autocomplete="current-password"
        >
    </div>
    <button type="submit" class="btn btn--primary btn--block">Iniciar sesión</button>
</form>
