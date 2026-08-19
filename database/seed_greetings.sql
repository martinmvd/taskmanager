-- ============================================================
-- Plataforma de Saludos — Datos iniciales de ejemplo
-- Ejecutar después de schema_greetings.sql
-- ============================================================

SET NAMES utf8mb4;

-- ---- Momentos de despliegue (el usuario sólo puede elegir estos dos) ----
INSERT INTO `deployment_moments` (`name`, `slug`, `sort_order`, `is_active`) VALUES
('Antes del partido', 'antes-partido', 1, 1),
('Entretiempo',        'entretiempo',   2, 1);

-- ---- Formatos de contenido ----
INSERT INTO `content_formats` (`code`, `name`, `media_type`, `price_extra`, `max_text_chars`, `sort_order`, `is_active`) VALUES
('text',       'Solo texto',        'none',  0,    140, 1, 1),
('text_image', 'Texto + Foto',      'image', 200,  100, 2, 1),
('text_video', 'Texto + Video',     'video', 400,  80,  3, 1);

-- ---- Categorías / tipos de mensaje ----
INSERT INTO `message_categories` (`name`, `slug`, `description`, `icon`, `sort_order`, `is_active`) VALUES
('Saludo de cumpleaños',        'cumpleanos',      'Festejá un cumpleaños en la pantalla del Estadio.', '🎂', 1, 1),
('Felicitaciones',              'felicitaciones',  'Un logro, un egreso, un nuevo trabajo.',            '🎉', 2, 1),
('Pedido de matrimonio',        'casamiento',      'El sí más aurinegro.',                              '💍', 3, 1),
('Mensaje especial',            'especial',        'Un mensaje para alguien especial.',                 '💛', 4, 1),
('Recibimiento',                'recibimiento',    'Dale la bienvenida a un hincha o familia.',         '👋', 5, 1),
('Campaña temática',            'campania',        'Mensajes vinculados a campañas del club.',          '📣', 6, 1),
('Aniversario del club',        'aniversario',     'Festejos institucionales de Peñarol.',              '🏆', 7, 1),
('Activación promocional',      'promocional',     'Activaciones institucionales o de patrocinadores.', '⭐', 8, 1);

-- ---- Partidos de ejemplo ----
INSERT INTO `matches` (`home_team`, `away_team`, `match_date`, `stadium`, `is_active`) VALUES
('Peñarol', 'Central Español', DATE_ADD(CURDATE(), INTERVAL 7 DAY) + INTERVAL 22 HOUR, 'Estadio Campeón del Siglo', 1),
('Peñarol', 'Nacional',        DATE_ADD(CURDATE(), INTERVAL 14 DAY) + INTERVAL 20 HOUR, 'Estadio Campeón del Siglo', 1),
('Peñarol', 'Danubio',         DATE_ADD(CURDATE(), INTERVAL 21 DAY) + INTERVAL 19 HOUR, 'Estadio Campeón del Siglo', 1);

-- ---- Cupos y precios por partido + momento (precio por defecto de ejemplo) ----
INSERT INTO `match_moments` (`match_id`, `moment_id`, `quantity`, `slots_used`, `price_member`, `price_non_member`)
SELECT m.id, dm.id,
       CASE dm.slug WHEN 'antes-partido' THEN 3 ELSE 5 END,
       0,
       CASE dm.slug WHEN 'antes-partido' THEN 1000 ELSE 1300 END,
       CASE dm.slug WHEN 'antes-partido' THEN 1300 ELSE 1500 END
FROM `matches` m
CROSS JOIN `deployment_moments` dm;

-- ---- Padrón de socios de ejemplo (placeholder hasta integrar el real) ----
INSERT INTO `members` (`document_id`, `full_name`, `is_active`) VALUES
('11111111', 'Socio de Ejemplo Uno', 1),
('22222222', 'Socio de Ejemplo Dos', 1),
('33333333', 'Socio de Ejemplo Tres', 1);
