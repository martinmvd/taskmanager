<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de formato de contenido (solo texto / texto+foto / texto+video).
 */
class ContentFormat extends BaseModel
{
    protected string $table = 'content_formats';

    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM `content_formats` WHERE `is_active` = 1 ORDER BY `sort_order` ASC'
        );
    }

    public function findByCode(string $code): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM `content_formats` WHERE `code` = :code AND `is_active` = 1',
            [':code' => $code]
        );
    }
}
