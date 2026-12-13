<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Entity Guest: mewakili satu baris tabel `guests`.
 * Satu catatan bisa mewakili satu individu atau satu rombongan.
 *
 * @property int|null $id
 * @property int      $event_id
 * @property string   $name
 * @property string|null $village
 * @property int      $people_count
 * @property string|null $notes
 * @property mixed    $attended_at
 */
class Guest extends Entity
{
    protected $casts = [
        'id'           => 'integer',
        'event_id'     => 'integer',
        'people_count' => 'integer',
        'attended_at'  => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function isGroup(): bool
    {
        return (int) $this->people_count > 1;
    }
}
