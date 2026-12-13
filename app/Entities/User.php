<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Entity User: mewakili satu baris tabel `users`.
 *
 * @property int|null $id
 * @property string   $name
 * @property string   $email
 * @property string   $password_hash
 * @property string   $role
 * @property bool     $is_active
 */
class User extends Entity
{
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_EVENT_ADMIN = 'event_admin';

    /**
     * Konversi tipe otomatis saat data dibaca/ditulis.
     */
    protected $casts = [
        'id'         => 'integer',
        'is_active'  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Setter: `$user->password = 'teks asli'` otomatis disimpan sebagai hash.
     */
    public function setPassword(string $plainPassword): static
    {
        $this->attributes['password_hash'] = password_hash($plainPassword, PASSWORD_DEFAULT);

        return $this;
    }

    public function verifyPassword(string $plainPassword): bool
    {
        return password_verify($plainPassword, (string) ($this->attributes['password_hash'] ?? ''));
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isEventAdmin(): bool
    {
        return $this->role === self::ROLE_EVENT_ADMIN;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
