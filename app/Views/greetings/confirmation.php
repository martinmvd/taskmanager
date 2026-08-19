<div class="confirmation-card">
    <div class="confirmation-card__icon" aria-hidden="true">
        <?= $greeting['status'] === 'pending_payment' ? '⏳' : '✅' ?>
    </div>
    <h1><?= $greeting['status'] === 'pending_payment' ? 'Saludo registrado' : '¡Saludo enviado!' ?></h1>

    <span class="confirmation-card__ref"><?= e($greeting['reference_code']) ?></span>

    <p><span class="status-pill"><?= e($statusLabels[$greeting['status']] ?? $greeting['status']) ?></span></p>

    <dl class="summary-list" style="text-align:left;">
        <dt>Partido</dt>
        <dd><?= e($greeting['home_team']) ?> vs <?= e($greeting['away_team']) ?></dd>
        <dt>A nombre de</dt>
        <dd><?= e($greeting['first_name'] . ' ' . $greeting['last_name']) ?></dd>
        <dt>Tipo de mensaje</dt>
        <dd><?= e($greeting['category_name']) ?></dd>
        <dt>Momento</dt>
        <dd><?= e($greeting['moment_name']) ?></dd>
        <dt>Formato</dt>
        <dd><?= e($greeting['format_name']) ?></dd>
        <dt>Mensaje</dt>
        <dd><?= e($greeting['message_text']) ?></dd>
        <dt>Total pagado</dt>
        <dd><?= '$' . number_format((float) $greeting['price'], 0, ',', '.') ?></dd>
    </dl>

    <p class="field-hint">
        Tu saludo quedó <strong>pendiente de aprobación</strong>. El equipo del club revisará el
        contenido antes de exhibirlo en la pantalla del Estadio Campeón del Siglo. Guardá el
        código <?= e($greeting['reference_code']) ?> como referencia.
    </p>

    <a href="<?= url('saludos') ?>" class="btn btn--secondary" style="margin-top:1rem;">Enviar otro saludo</a>
</div>
