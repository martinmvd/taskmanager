-- ============================================================
-- TaskManager - Datos iniciales
-- Usuario admin: admin@app.local / admin1234
-- Usuario demo: dev@app.local / dev1234
-- ============================================================

SET NAMES utf8mb4;

INSERT INTO `users` (`name`, `email`, `password_hash`, `role`, `is_active`) VALUES
(
    'Administrador',
    'admin@app.local',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- admin1234
    'admin',
    1
),
(
    'Desarrollador Demo',
    'dev@app.local',
    '$2y$12$T8K1D/G5oeexSAkfD3XA0ux4hA73zAT4B/Hq5v/6F9f16BvZiZTKi', -- dev1234
    'developer',
    1
);

-- Tarea de ejemplo
INSERT INTO `tasks` (`title`, `description`, `status`, `priority`, `assigned_to`, `created_by`, `due_date`, `estimated_minutes`) VALUES
(
    'Configurar entorno de desarrollo',
    'Instalar y configurar todas las herramientas necesarias para el proyecto: IDE, servidor local, base de datos y dependencias.',
    'in_progress',
    'high',
    2,
    1,
    DATE_ADD(CURDATE(), INTERVAL 7 DAY),
    120
),
(
    'Revisar documentación del API',
    'Leer y comprender la documentación del API externo que se va a integrar en el módulo de pagos.',
    'pending',
    'medium',
    2,
    1,
    DATE_ADD(CURDATE(), INTERVAL 14 DAY),
    60
),
(
    'Diseño de la base de datos',
    'Definir el esquema de tablas, relaciones e índices para el módulo principal.',
    'completed',
    'critical',
    2,
    1,
    CURDATE(),
    180
);

-- Actividad inicial en la primera tarea
INSERT INTO `activity_log` (`task_id`, `user_id`, `type`, `content`) VALUES
(1, 1, 'status_change', 'Tarea creada y asignada.'),
(3, 1, 'status_change', 'Tarea marcada como completada.');
