<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de momento de despliegue (antes del partido / entretiempo).
 */
class DeploymentMoment extends BaseModel
{
    protected string $table = 'deployment_moments';

    public function active(): array
    {
        return $this->fetchAll(
            'SELECT * FROM `deployment_moments` WHERE `is_active` = 1 ORDER BY `sort_order` ASC'
        );
    }
}
