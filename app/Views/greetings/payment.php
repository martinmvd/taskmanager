<div class="payment-card">
    <h1>Confirmá tu pago</h1>
    <p class="wizard-hint">
        <?= e($greeting['home_team']) ?> vs <?= e($greeting['away_team']) ?> ·
        <?= e($greeting['category_name']) ?> · <?= e($greeting['moment_name']) ?>
    </p>

    <p class="payment-card__amount"><?= '$' . number_format((float) $greeting['price'], 0, ',', '.') ?></p>

    <p class="field-hint">
        Esta es una pasarela de pago simulada. En producción este paso se integra con el
        medio de pago oficial del club.
    </p>

    <form method="POST" action="<?= url('saludos.pago.confirmar') ?>">
        <?= $csrf ?>
        <input type="hidden" name="ref" value="<?= e($greeting['reference_code']) ?>">
        <button type="submit" class="btn btn--primary btn--block">
            Pagar <?= '$' . number_format((float) $greeting['price'], 0, ',', '.') ?> (simulado)
        </button>
    </form>
</div>
