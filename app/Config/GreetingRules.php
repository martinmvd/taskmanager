<?php

declare(strict_types=1);

namespace App\Config;

/**
 * Reglas de validación de contenido para la plataforma de saludos.
 *
 * Valores placeholder a confirmar contra la ficha técnica real de la
 * pantalla gigante del Estadio Campeón del Siglo. Centralizados acá para
 * poder ajustarlos sin tocar controlador ni vistas.
 */
final class GreetingRules
{
    // ---- Imagen ----
    public const IMAGE_EXTENSIONS  = ['jpg', 'jpeg', 'png', 'webp'];
    public const IMAGE_MIME_TYPES  = ['image/jpeg', 'image/png', 'image/webp'];
    public const IMAGE_MAX_BYTES   = 8 * 1024 * 1024; // 8 MB
    public const IMAGE_MIN_WIDTH   = 1280;
    public const IMAGE_MIN_HEIGHT  = 720;
    public const IMAGE_ASPECT_RATIO      = 16 / 9;
    public const IMAGE_ASPECT_TOLERANCE  = 0.05;

    // ---- Video ----
    public const VIDEO_EXTENSIONS  = ['mp4', 'mov', 'webm'];
    public const VIDEO_MIME_TYPES  = ['video/mp4', 'video/quicktime', 'video/webm'];
    public const VIDEO_MAX_BYTES   = 60 * 1024 * 1024; // 60 MB
    public const VIDEO_MAX_SECONDS = 20;
    public const VIDEO_MIN_WIDTH   = 1280;
    public const VIDEO_MIN_HEIGHT  = 720;
    public const VIDEO_ASPECT_RATIO      = 16 / 9;
    public const VIDEO_ASPECT_TOLERANCE  = 0.05;

    public const UPLOAD_SUBDIR = 'uploads/greetings';

    public static function toJsArray(): array
    {
        return [
            'image' => [
                'extensions' => self::IMAGE_EXTENSIONS,
                'maxBytes'   => self::IMAGE_MAX_BYTES,
                'minWidth'   => self::IMAGE_MIN_WIDTH,
                'minHeight'  => self::IMAGE_MIN_HEIGHT,
                'aspectRatio'      => self::IMAGE_ASPECT_RATIO,
                'aspectTolerance'  => self::IMAGE_ASPECT_TOLERANCE,
            ],
            'video' => [
                'extensions' => self::VIDEO_EXTENSIONS,
                'maxBytes'   => self::VIDEO_MAX_BYTES,
                'maxSeconds' => self::VIDEO_MAX_SECONDS,
                'minWidth'   => self::VIDEO_MIN_WIDTH,
                'minHeight'  => self::VIDEO_MIN_HEIGHT,
                'aspectRatio'      => self::VIDEO_ASPECT_RATIO,
                'aspectTolerance'  => self::VIDEO_ASPECT_TOLERANCE,
            ],
        ];
    }
}
