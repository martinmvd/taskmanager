<div class="wizard" id="greeting-wizard" data-wizard="<?= e($wizardData) ?>">

    <div class="wizard-intro">
        <h1>Mandale un saludo al Estadio</h1>
        <p>Elegí el partido, contanos el saludo y lo vemos en la pantalla gigante del Campeón del Siglo.</p>
    </div>

    <ol class="wizard-progress" id="wizard-progress" aria-hidden="true">
        <li data-progress="1">Partido</li>
        <li data-progress="2">Datos</li>
        <li data-progress="3">Mensaje</li>
        <li data-progress="4">Momento</li>
        <li data-progress="5">Formato</li>
        <li data-progress="6">Contenido</li>
        <li data-progress="7">Resumen</li>
    </ol>

    <?php if (empty($matches)): ?>
        <div class="empty-state">
            <p>Por ahora no hay partidos habilitados para recibir saludos. Volvé a intentarlo más tarde.</p>
        </div>
    <?php else: ?>
    <form id="greeting-form" method="POST" action="<?= url('saludos.submit') ?>" enctype="multipart/form-data" novalidate>
        <?= $csrf ?>

        <!-- Paso 1: Partido -->
        <section class="wizard-step" data-step="1">
            <h2>1. Elegí tu partido</h2>
            <div class="option-grid" role="radiogroup" aria-label="Partido">
                <?php foreach ($matches as $m): ?>
                <label class="option-card">
                    <input type="radio" name="match_id" value="<?= e($m['id']) ?>" required>
                    <span class="option-card__title"><?= e($m['home_team']) ?> vs <?= e($m['away_team']) ?></span>
                    <span class="option-card__meta"><?= e(date('D d/m — H:i', strtotime($m['match_date']))) ?> hs</span>
                </label>
                <?php endforeach ?>
            </div>
            <div class="wizard-actions">
                <span></span>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 2: Datos -->
        <section class="wizard-step" data-step="2" hidden>
            <h2>2. Tus datos</h2>
            <div class="form-group">
                <label for="document_id">Cédula de identidad <span class="required">*</span></label>
                <input type="text" id="document_id" name="document_id" class="form-control"
                       inputmode="numeric" autocomplete="off" maxlength="12" required
                       placeholder="Sin puntos ni guiones">
                <p class="member-badge" id="member-badge" hidden></p>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">Nombre <span class="required">*</span></label>
                    <input type="text" id="first_name" name="first_name" class="form-control" required maxlength="100">
                </div>
                <div class="form-group">
                    <label for="last_name">Apellido <span class="required">*</span></label>
                    <input type="text" id="last_name" name="last_name" class="form-control" required maxlength="100">
                </div>
            </div>
            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 3: Tipo de mensaje -->
        <section class="wizard-step" data-step="3" hidden>
            <h2>3. ¿Qué querés mandar?</h2>
            <div class="option-grid" role="radiogroup" aria-label="Tipo de mensaje">
                <?php foreach ($categories as $c): ?>
                <label class="option-card">
                    <input type="radio" name="category_id" value="<?= e($c['id']) ?>" required>
                    <span class="option-card__icon" aria-hidden="true"><?= e($c['icon']) ?></span>
                    <span class="option-card__title"><?= e($c['name']) ?></span>
                    <?php if ($c['description']): ?>
                        <span class="option-card__meta"><?= e($c['description']) ?></span>
                    <?php endif ?>
                </label>
                <?php endforeach ?>
            </div>
            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 4: Momento -->
        <section class="wizard-step" data-step="4" hidden>
            <h2>4. ¿Cuándo lo mostramos?</h2>
            <p class="wizard-hint">No se puede exhibir durante el partido en juego.</p>
            <div class="option-grid" id="moment-options" role="radiogroup" aria-label="Momento de despliegue">
                <?php foreach ($moments as $mo): ?>
                <label class="option-card" data-moment-id="<?= e($mo['id']) ?>">
                    <input type="radio" name="moment_id" value="<?= e($mo['id']) ?>" required>
                    <span class="option-card__title"><?= e($mo['name']) ?></span>
                    <span class="option-card__meta" data-availability>Elegí un partido primero</span>
                </label>
                <?php endforeach ?>
            </div>
            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 5: Formato -->
        <section class="wizard-step" data-step="5" hidden>
            <h2>5. Elegí el formato</h2>
            <div class="option-grid" id="format-options" role="radiogroup" aria-label="Formato de contenido">
                <?php foreach ($formats as $f): ?>
                <label class="option-card" data-format-id="<?= e($f['id']) ?>" data-media-type="<?= e($f['media_type']) ?>">
                    <input type="radio" name="content_format_id" value="<?= e($f['id']) ?>" required>
                    <span class="option-card__title"><?= e($f['name']) ?></span>
                    <span class="option-card__meta" data-price-extra></span>
                </label>
                <?php endforeach ?>
            </div>
            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 6: Contenido -->
        <section class="wizard-step" data-step="6" hidden>
            <h2>6. Escribí tu saludo</h2>
            <div class="form-group">
                <label for="message_text">Texto <span class="required">*</span></label>
                <textarea id="message_text" name="message_text" class="form-control" rows="3" required></textarea>
                <p class="char-counter"><span id="char-count">0</span>/<span id="char-max">140</span> caracteres</p>
            </div>

            <div class="form-group" id="media-group" hidden>
                <label for="media" id="media-label">Adjuntar archivo</label>
                <input type="file" id="media" name="media" class="form-control">
                <p class="field-hint" id="media-hint"></p>
                <div id="media-preview" class="media-preview" hidden></div>
                <p class="field-error" id="media-error" hidden></p>
            </div>

            <input type="hidden" id="media_width" name="media_width" value="">
            <input type="hidden" id="media_height" name="media_height" value="">
            <input type="hidden" id="media_duration" name="media_duration" value="">

            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="button" class="btn btn--primary" data-next>Continuar</button>
            </div>
        </section>

        <!-- Paso 7: Resumen -->
        <section class="wizard-step" data-step="7" hidden>
            <h2>7. Revisá y confirmá</h2>
            <dl class="summary-list" id="summary-list"></dl>

            <div class="price-summary" id="price-summary">
                <div class="price-summary__row">
                    <span>Precio base (<span id="price-member-label">—</span>)</span>
                    <span id="price-base">$0</span>
                </div>
                <div class="price-summary__row">
                    <span>Formato elegido</span>
                    <span id="price-format-extra">$0</span>
                </div>
                <div class="price-summary__row price-summary__row--total">
                    <span>Total a pagar</span>
                    <span id="price-total">$0</span>
                </div>
            </div>

            <label class="terms-check">
                <input type="checkbox" id="accept-terms" required>
                Acepto que el contenido enviado será revisado antes de su exhibición y puede ser rechazado
                si no cumple las condiciones del club.
            </label>

            <div class="wizard-actions">
                <button type="button" class="btn btn--secondary" data-back>Atrás</button>
                <button type="submit" class="btn btn--primary btn--submit" id="submit-btn">Ir a pagar</button>
            </div>
        </section>
    </form>
    <?php endif ?>
</div>
