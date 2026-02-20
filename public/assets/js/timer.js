/**
 * TaskManager — Cronómetro
 *
 * El estado autoritativo vive en el servidor (tabla time_sessions).
 * El cliente solo muestra el tiempo transcurrido y hace polling cada 30s.
 */

'use strict';

(function () {
    const section = document.querySelector('.timer-section');
    if (!section) return;

    const taskId  = Number(section.dataset.taskId);
    let isActive  = section.dataset.active === '1';
    let isPaused  = section.dataset.paused === '1';
    let elapsed   = Number(section.dataset.seconds);     // segundos sesión actual
    let totalSec  = Number(section.dataset.total);       // segundos total tarea

    const displayEl = document.getElementById('timer-display');
    const totalEl   = document.getElementById('timer-total');
    const btnStart  = document.getElementById('btn-start');
    const btnPause  = document.getElementById('btn-pause');
    const btnResume = document.getElementById('btn-resume');
    const btnStop   = document.getElementById('btn-stop');

    let interval  = null;
    let pollTimer = null;

    // ---- Render ----

    function render() {
        if (displayEl) displayEl.textContent = formatSeconds(elapsed);
        if (totalEl)   totalEl.textContent   = formatSeconds(totalSec);
        section.dataset.paused = isPaused ? '1' : '0';
    }

    // ---- Ticker (cada segundo) ----

    function startTicker() {
        if (interval) return;
        interval = setInterval(() => {
            if (isActive && !isPaused) {
                elapsed++;
                totalSec++;
                render();
            }
        }, 1000);
    }

    function stopTicker() {
        clearInterval(interval);
        interval = null;
    }

    // ---- Polling al servidor (cada 30s) ----

    function startPolling() {
        if (pollTimer) return;
        pollTimer = setInterval(syncWithServer, 30_000);
    }

    function stopPolling() {
        clearInterval(pollTimer);
        pollTimer = null;
    }

    async function syncWithServer() {
        try {
            const data = await apiFetch(`timer.status&task_id=${taskId}`, {}, 'GET');
            if (data.active) {
                elapsed  = data.current_seconds;
                totalSec = data.total_seconds;
                isPaused = data.paused;
                render();
            }
        } catch (_) {
            // Silencioso: el ticker local sigue funcionando
        }
    }

    // ---- Arranque inicial ----

    if (isActive) {
        startTicker();
        startPolling();
    }
    render();

    // ---- Eventos ----

    if (btnStart) {
        btnStart.addEventListener('click', async () => {
            btnStart.disabled = true;
            try {
                await apiFetch('timer.start', { task_id: taskId });
                isActive = true;
                isPaused = false;
                elapsed  = 0;
                startTicker();
                startPolling();
                render();
                // Ocultar btn-start, mostrar pause y stop sin recargar
                btnStart.style.display = 'none';
                showTimerButtons(['pause', 'stop']);
            } catch (e) {
                showFlash(e.message, 'error');
                btnStart.disabled = false;
            }
        });
    }

    if (btnPause) {
        btnPause.addEventListener('click', async () => {
            btnPause.disabled = true;
            try {
                await apiFetch('timer.pause', { task_id: taskId });
                isPaused = true;
                stopTicker();
                render();
                showTimerButtons(['resume', 'stop']);
            } catch (e) {
                showFlash(e.message, 'error');
                btnPause.disabled = false;
            }
        });
    }

    if (btnResume) {
        btnResume.addEventListener('click', async () => {
            btnResume.disabled = true;
            try {
                await apiFetch('timer.resume', { task_id: taskId });
                isPaused = false;
                startTicker();
                render();
                showTimerButtons(['pause', 'stop']);
            } catch (e) {
                showFlash(e.message, 'error');
                btnResume.disabled = false;
            }
        });
    }

    if (btnStop) {
        btnStop.addEventListener('click', async () => {
            const note = prompt('Nota opcional para esta sesión (deja en blanco para omitir):') ?? '';
            btnStop.disabled = true;
            try {
                const res = await apiFetch('timer.stop', { task_id: taskId, note });
                isActive = false;
                isPaused = false;
                elapsed  = 0;
                totalSec = res.total_seconds;
                stopTicker();
                stopPolling();
                render();
                showTimerButtons([]);
                showFlash(`Sesión finalizada. Trabajado: ${formatSeconds(res.worked_seconds)}`);
            } catch (e) {
                showFlash(e.message, 'error');
                btnStop.disabled = false;
            }
        });
    }

    // ---- Helpers ----

    function showTimerButtons(visible) {
        const map = { start: btnStart, pause: btnPause, resume: btnResume, stop: btnStop };
        Object.entries(map).forEach(([key, el]) => {
            if (!el) return;
            el.style.display = visible.includes(key) ? '' : 'none';
            el.disabled = false;
        });
    }

})();
