/**
 * TaskManager — Inicialización global y helpers compartidos
 */

'use strict';

/**
 * Formatea segundos a "Xh YYm" o "Ym ZZs"
 */
function formatSeconds(seconds) {
    seconds = Math.max(0, Math.floor(seconds));
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = seconds % 60;
    if (h > 0) {
        return `${h}h ${String(m).padStart(2, '0')}m`;
    }
    return `${m}m ${String(s).padStart(2, '0')}s`;
}

/**
 * Muestra una alerta flash temporal
 */
function showFlash(message, type = 'success') {
    const container = document.querySelector('.main-content');
    if (!container) return;

    const alert = document.createElement('div');
    alert.className = `alert alert--${type}`;
    alert.innerHTML = `${escapeHtml(message)} <button class="alert-close" onclick="this.parentElement.remove()">×</button>`;
    container.insertBefore(alert, container.firstChild);

    setTimeout(() => alert.remove(), 5000);
}

/**
 * Escapa HTML para prevenir XSS en contenido dinámico
 */
function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/**
 * Petición fetch con CSRF y manejo de errores básico
 */
async function apiFetch(action, data = {}, method = 'POST') {
    const url = `${window.APP_URL}/?action=${action}`;
    const options = {
        method,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': window.CSRF_TOKEN || '',
        },
    };

    if (method === 'POST') {
        const form = new FormData();
        form.append('csrf_token', window.CSRF_TOKEN || '');
        Object.entries(data).forEach(([k, v]) => form.append(k, v));
        options.body = form;
    }

    const response = await fetch(url, options);
    const json = await response.json();

    if (!response.ok) {
        throw new Error(json.error || `Error ${response.status}`);
    }

    return json;
}

// Contador de caracteres en textareas con data-maxlength
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('textarea[maxlength]').forEach(ta => {
        const countEl = ta.closest('form')?.querySelector('#char-count');
        if (!countEl) return;
        ta.addEventListener('input', () => {
            countEl.textContent = ta.value.length;
        });
    });

    // Cerrar alertas con clic en overlay
    document.querySelectorAll('.alert').forEach(el => {
        setTimeout(() => el.remove(), 8000);
    });
});
