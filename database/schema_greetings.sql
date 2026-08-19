-- ============================================================
-- Plataforma de Saludos — Pantalla Gigante Estadio Campeón del Siglo
-- Esquema adicional (módulo público de venta de saludos)
-- Compatible con MySQL 5.7+ / MariaDB 10.3+
-- Ejecutar después de schema.sql
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- TABLA: matches (partidos)
-- ============================================================
CREATE TABLE IF NOT EXISTS `matches` (
    `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `home_team`    VARCHAR(100)    NOT NULL DEFAULT 'Peñarol',
    `away_team`    VARCHAR(100)    NOT NULL,
    `match_date`   DATETIME        NOT NULL,
    `stadium`      VARCHAR(150)    NOT NULL DEFAULT 'Estadio Campeón del Siglo',
    `is_active`    TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                            ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_matches_date` (`match_date`),
    KEY `idx_matches_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: message_categories (tipos de mensaje)
-- ============================================================
CREATE TABLE IF NOT EXISTS `message_categories` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100)    NOT NULL,
    `slug`        VARCHAR(100)    NOT NULL,
    `description` VARCHAR(255)    NULL,
    `icon`        VARCHAR(10)     NULL,
    `sort_order`  INT UNSIGNED    NOT NULL DEFAULT 0,
    `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug` (`slug`),
    KEY `idx_categories_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: content_formats (formato del contenido: texto / texto+foto / texto+video)
-- ============================================================
CREATE TABLE IF NOT EXISTS `content_formats` (
    `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `code`            VARCHAR(20)      NOT NULL,
    `name`            VARCHAR(100)     NOT NULL,
    `media_type`      ENUM('none','image','video') NOT NULL DEFAULT 'none',
    `price_extra`     DECIMAL(10,2)    NOT NULL DEFAULT 0,
    `max_text_chars`  INT UNSIGNED     NOT NULL DEFAULT 120,
    `sort_order`      INT UNSIGNED     NOT NULL DEFAULT 0,
    `is_active`       TINYINT(1)       NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_content_formats_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: deployment_moments (momentos de despliegue)
-- ============================================================
CREATE TABLE IF NOT EXISTS `deployment_moments` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100)    NOT NULL,
    `slug`        VARCHAR(100)    NOT NULL,
    `sort_order`  INT UNSIGNED    NOT NULL DEFAULT 0,
    `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_moments_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: match_moments (Partido_Eventos — cupos y precios por partido+momento)
-- Se genera automáticamente al crear un partido a partir de los valores
-- por defecto, y luego puede actualizarse en particular.
-- ============================================================
CREATE TABLE IF NOT EXISTS `match_moments` (
    `id`                INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `match_id`          INT UNSIGNED    NOT NULL,
    `moment_id`         INT UNSIGNED    NOT NULL,
    `quantity`          INT UNSIGNED    NOT NULL DEFAULT 0,
    `slots_used`        INT UNSIGNED    NOT NULL DEFAULT 0,
    `price_member`      DECIMAL(10,2)   NOT NULL DEFAULT 0,
    `price_non_member`  DECIMAL(10,2)   NOT NULL DEFAULT 0,
    `created_at`        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_match_moment` (`match_id`, `moment_id`),
    KEY `idx_mm_moment` (`moment_id`),
    CONSTRAINT `fk_mm_match`
        FOREIGN KEY (`match_id`) REFERENCES `matches` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_mm_moment`
        FOREIGN KEY (`moment_id`) REFERENCES `deployment_moments` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: members (padrón de socios — placeholder)
-- NOTA: en esta primera etapa es una tabla de referencia simple para
-- resolver "es socio SI/NO" a partir de la cédula. Está pensada para
-- reemplazarse por la integración real con el padrón de socios del club.
-- ============================================================
CREATE TABLE IF NOT EXISTS `members` (
    `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `document_id`  VARCHAR(20)     NOT NULL,
    `full_name`    VARCHAR(200)    NULL,
    `is_active`    TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_members_document` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLA: greetings (contrataciones / saludos)
-- ============================================================
CREATE TABLE IF NOT EXISTS `greetings` (
    `id`                 INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `reference_code`     VARCHAR(20)     NOT NULL,
    `document_id`        VARCHAR(20)     NOT NULL,
    `first_name`         VARCHAR(100)    NOT NULL,
    `last_name`          VARCHAR(100)    NOT NULL,
    `is_member`          TINYINT(1)      NOT NULL DEFAULT 0,
    `match_id`           INT UNSIGNED    NOT NULL,
    `category_id`        INT UNSIGNED    NOT NULL,
    `moment_id`          INT UNSIGNED    NOT NULL,
    `content_format_id`  INT UNSIGNED    NOT NULL,
    `message_text`       VARCHAR(500)    NOT NULL,
    `media_path`         VARCHAR(255)    NULL,
    `media_original_name` VARCHAR(255)   NULL,
    `price`              DECIMAL(10,2)   NOT NULL DEFAULT 0,
    `status`             ENUM('pending_payment','pending_approval','approved','rejected','material_requested')
                                         NOT NULL DEFAULT 'pending_payment',
    `payment_reference`  VARCHAR(100)    NULL,
    `paid_at`            DATETIME        NULL,
    `reviewed_at`        DATETIME        NULL,
    `review_note`        VARCHAR(500)    NULL,
    `created_at`         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                 ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_greetings_reference` (`reference_code`),
    KEY `idx_greetings_match` (`match_id`),
    KEY `idx_greetings_status` (`status`),
    KEY `idx_greetings_document` (`document_id`),
    CONSTRAINT `fk_greetings_match`
        FOREIGN KEY (`match_id`) REFERENCES `matches` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_greetings_category`
        FOREIGN KEY (`category_id`) REFERENCES `message_categories` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_greetings_moment`
        FOREIGN KEY (`moment_id`) REFERENCES `deployment_moments` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_greetings_format`
        FOREIGN KEY (`content_format_id`) REFERENCES `content_formats` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
