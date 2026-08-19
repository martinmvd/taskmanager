<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de socio (placeholder).
 *
 * En esta primera etapa resuelve "es socio SI/NO" contra una tabla local
 * de ejemplo. Está pensado para reemplazarse por la integración real con
 * el padrón de socios del club (API o base de datos externa).
 */
class Member extends BaseModel
{
    protected string $table = 'members';

    public function isMember(string $documentId): bool
    {
        $row = $this->fetchOne(
            'SELECT `id` FROM `members` WHERE `document_id` = :doc AND `is_active` = 1',
            [':doc' => $documentId]
        );
        return $row !== null;
    }
}
