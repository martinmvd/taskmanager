<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de cupos y precios por partido + momento (Partido_Eventos).
 */
class MatchMoment extends BaseModel
{
    protected string $table = 'match_moments';

    /**
     * Todos los registros con cupo/precio, para armar la matriz de
     * disponibilidad y precios que consume el wizard en el navegador.
     */
    public function allWithMoment(): array
    {
        return $this->fetchAll(
            'SELECT mm.*, dm.slug AS moment_slug, dm.name AS moment_name
             FROM `match_moments` mm
             INNER JOIN `deployment_moments` dm ON dm.id = mm.moment_id
             WHERE dm.is_active = 1'
        );
    }

    public function find(int $matchId, int $momentId): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM `match_moments` WHERE `match_id` = :m AND `moment_id` = :mo',
            [':m' => $matchId, ':mo' => $momentId]
        );
    }

    /**
     * Reserva un cupo de forma atómica. Devuelve false si ya no hay lugar.
     */
    public function reserveSlot(int $matchId, int $momentId): bool
    {
        $stmt = $this->query(
            'UPDATE `match_moments`
             SET `slots_used` = `slots_used` + 1
             WHERE `match_id` = :m AND `moment_id` = :mo AND `slots_used` < `quantity`',
            [':m' => $matchId, ':mo' => $momentId]
        );
        return $stmt->rowCount() === 1;
    }

    public function releaseSlot(int $matchId, int $momentId): void
    {
        $this->query(
            'UPDATE `match_moments`
             SET `slots_used` = GREATEST(`slots_used` - 1, 0)
             WHERE `match_id` = :m AND `moment_id` = :mo',
            [':m' => $matchId, ':mo' => $momentId]
        );
    }
}
