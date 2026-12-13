<?php

namespace App\Models;

use App\Entities\User;
use CodeIgniter\Model;

/**
 * Model untuk tabel `users`.
 * Tugasnya hanya komunikasi database; logika bisnis ada di Service.
 */
class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = User::class;
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // Hanya kolom ini yang boleh ditulis lewat Model (anti mass assignment).
    protected $allowedFields = [
        'name',
        'email',
        'password_hash',
        'role',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]|is_unique[users.email,id,{id}]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Email sudah terdaftar.',
        ],
    ];

    public function findByEmail(string $email): ?User
    {
        return $this->where('email', $email)->first();
    }

    public function countByRole(string $role): int
    {
        return $this->where('role', $role)->countAllResults();
    }

    /**
     * @return list<User>
     */
    public function latest(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
}
