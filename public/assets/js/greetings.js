/**
 * Plataforma de Saludos — Wizard público para enviar saludos a la
 * pantalla gigante del Estadio Campeón del Siglo.
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('greeting-wizard');
    if (!root) return;

    const form = document.getElementById('greeting-form');
    if (!form) return;

    const data = JSON.parse(root.dataset.wizard || '{}');
    const steps = Array.from(form.querySelectorAll('.wizard-step'));
    const progressItems = Array.from(document.querySelectorAll('#wizard-progress [data-progress]'));

    let currentStep = 1;
    let isMember = false;
    let memberChecked = false;

    const currency = (n) => '$' + Math.round(n).toLocaleString('es-UY');

    // ---------------------------------------------------------
    // Navegación entre pasos
    // ---------------------------------------------------------
    function showStep(n) {
        steps.forEach((s) => {
            s.hidden = Number(s.dataset.step) !== n;
        });
        progressItems.forEach((li) => {
            const step = Number(li.dataset.progress);
            li.classList.toggle('is-active', step === n);
            li.classList.toggle('is-done', step < n);
        });
        currentStep = n;
        if (n === 4) refreshMomentAvailability();
        if (n === 5) refreshFormatPrices();
        if (n === 6) setupStep6();
        if (n === 7) renderSummary();
        window.scrollTo({ top: root.offsetTop - 12, behavior: 'smooth' });
    }

    function currentStepEl() {
        return steps.find((s) => Number(s.dataset.step) === currentStep);
    }

    function validateStep(stepEl) {
        const inputs = Array.from(stepEl.querySelectorAll('input, textarea, select'));
        const radioGroups = {};
        for (const el of inputs) {
            if (el.type === 'radio') {
                radioGroups[el.name] = radioGroups[el.name] || [];
                radioGroups[el.name].push(el);
                continue;
            }
            if (el.type === 'hidden') continue;
            if (!el.checkValidity()) {
                el.reportValidity();
                return false;
            }
        }
        for (const name in radioGroups) {
            const group = radioGroups[name];
            if (!group.some((el) => el.checked)) {
                group[0].reportValidity();
                return false;
            }
        }
        if (stepEl.dataset.step === '6') {
            const mediaError = document.getElementById('media-error');
            if (mediaError && !mediaError.hidden) return false;
        }
        return true;
    }

    form.addEventListener('click', (e) => {
        if (e.target.matches('[data-next]')) {
            e.preventDefault();
            if (validateStep(currentStepEl())) {
                showStep(Math.min(currentStep + 1, steps.length));
            }
        }
        if (e.target.matches('[data-back]')) {
            e.preventDefault();
            showStep(Math.max(currentStep - 1, 1));
        }
    });

    // ---------------------------------------------------------
    // Paso 2 — verificación de socio (placeholder, a integrar con
    // el padrón real de socios del club)
    // ---------------------------------------------------------
    const documentInput = document.getElementById('document_id');
    const memberBadge = document.getElementById('member-badge');
    let lookupTimer = null;

    documentInput.addEventListener('input', () => {
        memberChecked = false;
        memberBadge.hidden = true;
        clearTimeout(lookupTimer);
        const value = documentInput.value.replace(/\D/g, '');
        documentInput.value = value;
        if (value.length < 6) return;
        lookupTimer = setTimeout(() => lookupMember(value), 450);
    });

    async function lookupMember(documentId) {
        try {
            const res = await fetch(data.urls.lookup, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': window.CSRF_TOKEN,
                },
                body: new URLSearchParams({ document_id: documentId, csrf_token: window.CSRF_TOKEN }),
            });
            if (!res.ok) return;
            const json = await res.json();
            isMember = !!json.is_member;
            memberChecked = true;
            memberBadge.hidden = false;
            memberBadge.textContent = isMember ? '✓ Socio de Peñarol' : 'Hincha no socio';
            memberBadge.classList.toggle('member-badge--member', isMember);
        } catch (err) {
            /* si falla la verificación, se sigue como no socio */
        }
    }

    // ---------------------------------------------------------
    // Paso 4 — cupos disponibles por partido + momento
    // ---------------------------------------------------------
    function selectedMatchId() {
        const el = form.querySelector('input[name="match_id"]:checked');
        return el ? Number(el.value) : null;
    }

    function findMatchMoment(matchId, momentId) {
        return data.matchMoments.find((mm) => mm.matchId === matchId && mm.momentId === momentId) || null;
    }

    function refreshMomentAvailability() {
        const matchId = selectedMatchId();
        document.querySelectorAll('#moment-options .option-card').forEach((card) => {
            const momentId = Number(card.dataset.momentId);
            const meta = card.querySelector('[data-availability]');
            const radio = card.querySelector('input[type="radio"]');
            const mm = matchId ? findMatchMoment(matchId, momentId) : null;

            if (!mm) {
                meta.textContent = 'No disponible para este partido';
                radio.disabled = true;
                card.classList.add('is-disabled');
                return;
            }
            if (mm.available <= 0) {
                meta.textContent = 'Agotado';
                radio.disabled = true;
                radio.checked = false;
                card.classList.add('is-disabled');
            } else {
                meta.textContent = `${mm.available} lugares disponibles`;
                radio.disabled = false;
                card.classList.remove('is-disabled');
            }
        });
    }

    // ---------------------------------------------------------
    // Paso 5 — formatos y precio extra
    // ---------------------------------------------------------
    function refreshFormatPrices() {
        document.querySelectorAll('#format-options .option-card').forEach((card) => {
            const formatId = Number(card.dataset.formatId);
            const format = data.formats.find((f) => f.id === formatId);
            const meta = card.querySelector('[data-price-extra]');
            if (!format) return;
            meta.textContent = format.priceExtra > 0 ? `+ ${currency(format.priceExtra)}` : 'Incluido';
        });
    }

    function selectedFormat() {
        const el = form.querySelector('input[name="content_format_id"]:checked');
        if (!el) return null;
        return data.formats.find((f) => f.id === Number(el.value)) || null;
    }

    // ---------------------------------------------------------
    // Paso 6 — texto y adjuntos
    // ---------------------------------------------------------
    const messageText = document.getElementById('message_text');
    const charCount = document.getElementById('char-count');
    const charMax = document.getElementById('char-max');
    const mediaGroup = document.getElementById('media-group');
    const mediaInput = document.getElementById('media');
    const mediaLabel = document.getElementById('media-label');
    const mediaHint = document.getElementById('media-hint');
    const mediaError = document.getElementById('media-error');
    const mediaPreview = document.getElementById('media-preview');
    const widthField = document.getElementById('media_width');
    const heightField = document.getElementById('media_height');
    const durationField = document.getElementById('media_duration');

    function showMediaError(msg) {
        mediaError.textContent = msg;
        mediaError.hidden = false;
    }
    function clearMediaError() {
        mediaError.hidden = true;
        mediaError.textContent = '';
    }

    function setupStep6() {
        const format = selectedFormat();
        if (!format) return;

        charMax.textContent = format.maxTextChars;
        messageText.setAttribute('maxlength', String(format.maxTextChars));
        charCount.textContent = String(messageText.value.length);

        widthField.value = '';
        heightField.value = '';
        durationField.value = '';
        clearMediaError();
        mediaPreview.hidden = true;
        mediaPreview.innerHTML = '';

        if (format.mediaType === 'none') {
            mediaGroup.hidden = true;
            mediaInput.required = false;
            mediaInput.value = '';
        } else {
            mediaGroup.hidden = false;
            mediaInput.required = true;
            const rules = data.rules[format.mediaType];
            const extList = rules.extensions.map((e) => '.' + e).join(',');
            mediaInput.accept = format.mediaType === 'image'
                ? 'image/jpeg,image/png,image/webp'
                : 'video/mp4,video/quicktime,video/webm';
            mediaLabel.textContent = format.mediaType === 'image' ? 'Adjuntar foto' : 'Adjuntar video';
            mediaHint.textContent = format.mediaType === 'image'
                ? `Formatos ${extList} · mínimo ${rules.minWidth}x${rules.minHeight}px · hasta ${(rules.maxBytes / (1024 * 1024)).toFixed(0)}MB · relación 16:9`
                : `Formatos ${extList} · mínimo ${rules.minWidth}x${rules.minHeight}px · hasta ${rules.maxSeconds}s · hasta ${(rules.maxBytes / (1024 * 1024)).toFixed(0)}MB · relación 16:9`;
        }
    }

    messageText.addEventListener('input', () => {
        charCount.textContent = String(messageText.value.length);
    });

    mediaInput.addEventListener('change', () => {
        clearMediaError();
        mediaPreview.hidden = true;
        mediaPreview.innerHTML = '';
        widthField.value = '';
        heightField.value = '';
        durationField.value = '';

        const file = mediaInput.files[0];
        if (!file) return;

        const format = selectedFormat();
        if (!format) return;
        const rules = data.rules[format.mediaType];
        const ext = file.name.split('.').pop().toLowerCase();

        if (!rules.extensions.includes(ext)) {
            showMediaError('Formato no permitido. Usá: ' + rules.extensions.join(', ').toUpperCase());
            return;
        }
        if (file.size > rules.maxBytes) {
            showMediaError('El archivo supera el peso máximo de ' + (rules.maxBytes / (1024 * 1024)).toFixed(0) + 'MB.');
            return;
        }

        const url = URL.createObjectURL(file);

        if (format.mediaType === 'image') {
            const img = new Image();
            img.onload = () => {
                widthField.value = String(img.naturalWidth);
                heightField.value = String(img.naturalHeight);
                const ratio = img.naturalWidth / img.naturalHeight;
                if (img.naturalWidth < rules.minWidth || img.naturalHeight < rules.minHeight) {
                    showMediaError(`La imagen debe tener al menos ${rules.minWidth}x${rules.minHeight}px.`);
                } else if (Math.abs(ratio - rules.aspectRatio) > rules.aspectTolerance) {
                    showMediaError('La imagen debe tener una relación de aspecto 16:9, como la pantalla del Estadio.');
                } else {
                    mediaPreview.hidden = false;
                    mediaPreview.innerHTML = '';
                    mediaPreview.appendChild(img);
                }
            };
            img.onerror = () => showMediaError('No pudimos leer la imagen. Probá con otro archivo.');
            img.src = url;
        } else {
            const video = document.createElement('video');
            video.preload = 'metadata';
            video.onloadedmetadata = () => {
                widthField.value = String(video.videoWidth);
                heightField.value = String(video.videoHeight);
                durationField.value = String(video.duration.toFixed(1));
                const ratio = video.videoWidth / video.videoHeight;

                if (video.duration > rules.maxSeconds) {
                    showMediaError(`El video no puede durar más de ${rules.maxSeconds} segundos.`);
                } else if (video.videoWidth < rules.minWidth || video.videoHeight < rules.minHeight) {
                    showMediaError(`El video debe tener al menos ${rules.minWidth}x${rules.minHeight}px.`);
                } else if (Math.abs(ratio - rules.aspectRatio) > rules.aspectTolerance) {
                    showMediaError('El video debe tener una relación de aspecto 16:9, como la pantalla del Estadio.');
                } else {
                    mediaPreview.hidden = false;
                    video.controls = true;
                    mediaPreview.innerHTML = '';
                    mediaPreview.appendChild(video);
                }
            };
            video.onerror = () => showMediaError('No pudimos leer el video. Probá con otro archivo.');
            video.src = url;
        }
    });

    // ---------------------------------------------------------
    // Paso 7 — resumen y precio
    // ---------------------------------------------------------
    function renderSummary() {
        const matchId = selectedMatchId();
        const match = data.matches.find((m) => m.id === matchId);
        const categoryEl = form.querySelector('input[name="category_id"]:checked');
        const category = categoryEl ? data.categories.find((c) => c.id === Number(categoryEl.value)) : null;
        const momentEl = form.querySelector('input[name="moment_id"]:checked');
        const moment = momentEl ? data.moments.find((m) => m.id === Number(momentEl.value)) : null;
        const format = selectedFormat();

        const dl = document.getElementById('summary-list');
        dl.innerHTML = '';
        const rows = [
            ['Partido', match ? `${match.homeTeam} vs ${match.awayTeam}` : '—'],
            ['A nombre de', `${document.getElementById('first_name').value} ${document.getElementById('last_name').value}`.trim() || '—'],
            ['Condición', memberChecked ? (isMember ? 'Socio' : 'No socio') : 'Sin verificar'],
            ['Tipo de mensaje', category ? category.name : '—'],
            ['Momento', moment ? moment.name : '—'],
            ['Formato', format ? format.name : '—'],
            ['Mensaje', messageText.value || '—'],
        ];
        rows.forEach(([term, val]) => {
            const dt = document.createElement('dt');
            dt.textContent = term;
            const dd = document.createElement('dd');
            dd.textContent = val;
            dl.appendChild(dt);
            dl.appendChild(dd);
        });

        const mm = (match && moment) ? findMatchMoment(match.id, moment.id) : null;
        const base = mm ? (isMember ? mm.priceMember : mm.priceNonMember) : 0;
        const extra = format ? format.priceExtra : 0;

        document.getElementById('price-member-label').textContent = isMember ? 'socio' : 'no socio';
        document.getElementById('price-base').textContent = currency(base);
        document.getElementById('price-format-extra').textContent = extra > 0 ? currency(extra) : 'Incluido';
        document.getElementById('price-total').textContent = currency(base + extra);
    }

    // Recalcular cupos si el usuario vuelve y cambia el partido
    form.addEventListener('change', (e) => {
        if (e.target.name === 'match_id' && currentStep >= 4) refreshMomentAvailability();
        if (e.target.name === 'content_format_id') setupStep6();
    });

    form.addEventListener('submit', (e) => {
        const termsCheckbox = document.getElementById('accept-terms');
        if (!termsCheckbox.checked) {
            e.preventDefault();
            termsCheckbox.reportValidity();
            return;
        }
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Procesando…';
    });

    showStep(1);
});
