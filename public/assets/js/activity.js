/**
 * TaskManager — Log de actividad y comentarios (via fetch)
 */

'use strict';

(function () {
    const section = document.getElementById('activity-section');
    if (!section) return;

    const taskId    = Number(section.dataset.taskId);
    const form      = document.getElementById('comment-form');
    const input     = document.getElementById('comment-input');
    const list      = document.getElementById('activity-list');
    const charCount = document.getElementById('char-count');

    if (!form || !input || !list) return;

    // Contador de caracteres
    input.addEventListener('input', () => {
        if (charCount) charCount.textContent = input.value.length;
    });

    // Envío de comentario
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const content = input.value.trim();
        if (!content) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        try {
            const res = await apiFetch('activity.add', { task_id: taskId, content });

            if (res.ok) {
                input.value = '';
                if (charCount) charCount.textContent = '0';
                prependActivity({
                    type:       'comment',
                    typeLabel:  'Comentario',
                    content:    res.content,
                    user_name:  res.user_name,
                    created_at: res.created_at,
                });

                // Eliminar mensaje "sin actividad" si existe
                list.querySelector('.empty-state')?.remove();
            }
        } catch (err) {
            showFlash(err.message, 'error');
        } finally {
            submitBtn.disabled = false;
        }
    });

    function prependActivity(entry) {
        const div = document.createElement('div');
        div.className = `activity-entry activity-entry--${entry.type}`;
        div.innerHTML = `
            <div class="activity-meta">
                <strong>${escapeHtml(entry.user_name)}</strong>
                <span class="activity-type">${escapeHtml(entry.typeLabel)}</span>
                <time>${formatDate(entry.created_at)}</time>
            </div>
            <p class="activity-content">${escapeHtml(entry.content).replace(/\n/g, '<br>')}</p>
        `;
        list.insertBefore(div, list.firstChild);
    }

    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleString('es-ES', {
            day: '2-digit', month: '2-digit', year: 'numeric',
            hour: '2-digit', minute: '2-digit',
        });
    }
})();
