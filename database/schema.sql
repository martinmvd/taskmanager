-- ============================================================
-- TaskManager - Esquema de base de datos
-- Compatible con MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- TABLA: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(100)    NOT NULL,
    `email`         VARCHAR(150)    NOT NULL,
    `password_hash` VARCHAR(255)    NOT NULL,
    `role`          ENUM('admin','developer') NOT NULL DEFAULT 'developer',
    `is_active`     TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                             ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: tasks
-- ============================================================
CREATE TABLE IF NOT EXISTS `tasks` (
    `id`                INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `title`             VARCHAR(255)    NOT NULL,
    `description`       TEXT            NULL,
    `status`            ENUM('pending','in_progress','in_review','completed','cancelled')
                                        NOT NULL DEFAULT 'pending',
    `priority`          ENUM('low','medium','high','critical')
                                        NOT NULL DEFAULT 'medium',
    `assigned_to`       INT UNSIGNED    NULL,
    `created_by`        INT UNSIGNED    NOT NULL,
    `due_date`          DATE            NULL,
    `estimated_minutes` INT UNSIGNED    NULL,
    `created_at`        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                 ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_tasks_status` (`status`),
    KEY `idx_tasks_assigned` (`assigned_to`),
    KEY `idx_tasks_created_by` (`created_by`),
    KEY `idx_tasks_due_date` (`due_date`),
    CONSTRAINT `fk_tasks_assigned`
        FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_tasks_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: time_sessions
-- ============================================================
CREATE TABLE IF NOT EXISTS `time_sessions` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `task_id`        INT UNSIGNED    NOT NULL,
    `user_id`        INT UNSIGNED    NOT NULL,
    `started_at`     DATETIME        NOT NULL,
    `paused_at`      DATETIME        NULL,
    `ended_at`       DATETIME        NULL,
    `paused_seconds` INT UNSIGNED    NOT NULL DEFAULT 0,
    `note`           VARCHAR(500)    NULL,
    `created_at`     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_ts_task` (`task_id`),
    KEY `idx_ts_user` (`user_id`),
    KEY `idx_ts_active` (`ended_at`),
    CONSTRAINT `fk_ts_task`
        FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ts_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: activity_log
-- ============================================================
CREATE TABLE IF NOT EXISTS `activity_log` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `task_id`    INT UNSIGNED    NOT NULL,
    `user_id`    INT UNSIGNED    NOT NULL,
    `type`       ENUM('comment','status_change','assignment_change','time_start','time_stop')
                                 NOT NULL DEFAULT 'comment',
    `content`    TEXT            NOT NULL,
    `meta`       JSON            NULL,
    `created_at` DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_al_task` (`task_id`),
    KEY `idx_al_user` (`user_id`),
    KEY `idx_al_type` (`type`),
    KEY `idx_al_created` (`created_at`),
    CONSTRAINT `fk_al_task`
        FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_al_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- VISTA: v_task_time_totals
-- ============================================================
CREATE OR REPLACE VIEW `v_task_time_totals` AS
SELECT
    `task_id`,
    `user_id`,
    COUNT(*)                                              AS `session_count`,
    SUM(
        TIMESTAMPDIFF(SECOND, `started_at`,
            COALESCE(`ended_at`, NOW())
        ) - `paused_seconds`
    )                                                     AS `total_seconds_worked`
FROM `time_sessions`
GROUP BY `task_id`, `user_id`;

SET FOREIGN_KEY_CHECKS = 1;
