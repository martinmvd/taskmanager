<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de categoría / tipo de mensaje.
 */
class MessageCategory extends BaseModel
{
    protected string $table = 'message_categories';

    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM `message_categories` WHERE `is_active` = 1 ORDER BY `sort_order` ASC'
        );
    }
}
