<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Entity Event: mewakili satu baris tabel `events`.
 *
 * @property int|null $id
 * @property int      $user_id
 * @property string   $name
 * @property string   $event_type
 * @property mixed    $event_date
 * @property string|null $location
 * @property string|null $description
 * @property string   $status
 */
class Event extends Entity
{
    public const STATUS_DRAFT     = 'draft';
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_ARCHIVED  = 'archived';

    protected $casts = [
        'id'         => 'integer',
        'user_id'    => 'integer',
        'event_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Daftar status yang valid (satu sumber kebenaran untuk validasi dan form).
     *
     * @return list<string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_ACTIVE,
            self::STATUS_COMPLETED,
            self::STATUS_ARCHIVED,
        ];
    }

    public function isOwnedBy(int $userId): bool
    {
        return (int) $this->user_id === $userId;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isArchived(): bool
    {
        return $this->status === self::STATUS_ARCHIVED;
    }
}
