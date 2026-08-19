<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Modelo de saludo / contratación (tabla `greetings`).
 */
class Greeting extends BaseModel
{
    protected string $table = 'greetings';

    public const STATUS_LABELS = [
        'pending_payment'    => 'Pendiente de pago',
        'pending_approval'   => 'Pendiente de aprobación',
        'approved'           => 'Aprobada',
        'rejected'           => 'Rechazada',
        'material_requested' => 'Solicitud de nuevo material',
    ];

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO `greetings`
             (`reference_code`, `document_id`, `first_name`, `last_name`, `is_member`,
              `match_id`, `category_id`, `moment_id`, `content_format_id`,
              `message_text`, `media_path`, `media_original_name`, `price`, `status`)
             VALUES
             (:ref, :doc, :fname, :lname, :is_member,
              :match_id, :category_id, :moment_id, :format_id,
              :text, :media_path, :media_name, :price, :status)',
            [
                ':ref'        => $data['reference_code'],
                ':doc'        => $data['document_id'],
                ':fname'      => $data['first_name'],
                ':lname'      => $data['last_name'],
                ':is_member'  => $data['is_member'] ? 1 : 0,
                ':match_id'   => $data['match_id'],
                ':category_id'=> $data['category_id'],
                ':moment_id'  => $data['moment_id'],
                ':format_id'  => $data['content_format_id'],
                ':text'       => $data['message_text'],
                ':media_path' => $data['media_path'] ?? null,
                ':media_name' => $data['media_original_name'] ?? null,
                ':price'      => $data['price'],
                ':status'     => $data['status'] ?? 'pending_payment',
            ]
        );
        return $this->lastInsertId();
    }

    public function findByReference(string $reference): ?array
    {
        return $this->fetchOne(
            'SELECT g.*,
                    m.home_team, m.away_team, m.match_date,
                    mc.name AS category_name,
                    dm.name AS moment_name,
                    cf.name AS format_name, cf.code AS format_code
             FROM `greetings` g
             INNER JOIN `matches` m ON m.id = g.match_id
             INNER JOIN `message_categories` mc ON mc.id = g.category_id
             INNER JOIN `deployment_moments` dm ON dm.id = g.moment_id
             INNER JOIN `content_formats` cf ON cf.id = g.content_format_id
             WHERE g.reference_code = :ref',
            [':ref' => $reference]
        );
    }

    public function markPaid(int $id, string $paymentReference): void
    {
        $this->query(
            'UPDATE `greetings`
             SET `status` = :status, `payment_reference` = :pref, `paid_at` = NOW()
             WHERE `id` = :id',
            [':status' => 'pending_approval', ':pref' => $paymentReference, ':id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM `greetings` WHERE `id` = :id', [':id' => $id]);
    }

    public static function generateReferenceCode(): string
    {
        return 'PY-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
