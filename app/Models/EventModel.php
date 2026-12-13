<?php

namespace App\Models;

use App\Entities\Event;
use CodeIgniter\Model;

/**
 * Model untuk tabel `events`.
 * Semua query milik Event Admin wajib memakai user_id (cek kepemilikan di level query).
 */
class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $returnType       = Event::class;
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // user_id diisi oleh Service dari session, bukan dari input form.
    protected $allowedFields = [
        'user_id',
        'name',
        'event_type',
        'event_date',
        'location',
        'description',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[150]',
        'event_type'  => 'required|max_length[60]',
        'event_date'  => 'required|valid_date[Y-m-d]',
        'location'    => 'permit_empty|max_length[255]',
        'description' => 'permit_empty',
    ];

    public function __construct(?\CodeIgniter\Database\ConnectionInterface $db = null, ?\CodeIgniter\Validation\ValidationInterface $validation = null)
    {
        parent::__construct($db, $validation);

        // Daftar status diambil dari entity agar hanya ada satu sumber kebenaran.
        $this->validationRules['status'] = 'required|in_list[' . implode(',', Event::statuses()) . ']';
    }

    /**
     * Ambil satu acara HANYA jika dimiliki user tersebut.
     */
    public function findOwned(int $id, int $userId): ?Event
    {
        return $this->where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Daftar acara milik satu user, terbaru lebih dulu.
     *
     * @return list<Event>
     */
    public function findAllByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('event_date', 'DESC')
            ->findAll();
    }

    public function countByUser(int $userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    // ---- Khusus Super Admin (statistik seluruh platform) ----

    public function countAllEvents(): int
    {
        return $this->countAllResults();
    }

    /**
     * @return list<Event>
     */
    public function latest(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
}
