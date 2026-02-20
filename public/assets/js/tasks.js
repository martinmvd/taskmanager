/**
 * TaskManager — Interacciones de la vista de tareas
 * (actualmente sin funcionalidad adicional; preparado para drag & drop futuro)
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    // Resaltar tarjetas vencidas en el kanban
    document.querySelectorAll('.kanban-card-due').forEach(el => {
        const text  = el.textContent.trim();
        // Formato dd/mm/yyyy → Date
        const parts = text.match(/(\d{2})\/(\d{2})\/(\d{4})/);
        if (!parts) return;
        const due   = new Date(`${parts[3]}-${parts[2]}-${parts[1]}`);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        if (due < today) {
            el.classList.add('text-danger');
        }
    });
});
