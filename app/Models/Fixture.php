<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de partido (tabla `matches`).
 * Se llama "Fixture" porque "Match" es palabra reservada en PHP 8.
 */
class Fixture extends BaseModel
{
    protected string $table = 'matches';

    /**
     * Partidos activos y futuros, disponibles para elegir en el formulario público.
     */
    public function upcoming(): array
    {
        return $this->fetchAll(
            'SELECT * FROM `matches`
             WHERE `is_active` = 1 AND `match_date` >= NOW()
             ORDER BY `match_date` ASC'
        );
    }
}
