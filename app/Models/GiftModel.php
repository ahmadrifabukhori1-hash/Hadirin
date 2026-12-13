<?php

namespace App\Models;

use App\Entities\Gift;
use CodeIgniter\Model;

/**
 * Model untuk tabel `gifts`.
 * Kepemilikan dicek lewat JOIN gifts -> guests -> events (events.user_id).
 */
class GiftModel extends Model
{
    protected $table            = 'gifts';
    protected $primaryKey       = 'id';
    protected $returnType       = Gift::class;
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'guest_id',
        'gift_type',
        'amount',
        'item_name',
        'quantity',
        'unit',
        'description',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [];

    public function __construct(?\CodeIgniter\Database\ConnectionInterface $db = null, ?\CodeIgniter\Validation\ValidationInterface $validation = null)
    {
        parent::__construct($db, $validation);

        // Daftar jenis diambil dari entity agar hanya ada satu sumber kebenaran.
        // Aturan per jenis (nominal, nama barang, dll.) divalidasi di Service.
        $this->validationRules['gift_type'] = 'required|in_list[' . implode(',', Gift::types()) . ']';
    }

    /**
     * Ambil satu pemberian HANYA jika acaranya dimiliki user tersebut.
     */
    public function findOwned(int $giftId, int $userId): ?Gift
    {
        return $this->select('gifts.*')
            ->join('guests', 'guests.id = gifts.guest_id')
            ->join('events', 'events.id = guests.event_id')
            ->where('gifts.id', $giftId)
            ->where('events.user_id', $userId)
            ->first();
    }

    /**
     * Semua pemberian milik satu tamu.
     *
     * @return list<Gift>
     */
    public function findByGuest(int $guestId): array
    {
        return $this->where('guest_id', $guestId)
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Semua pemberian dalam satu acara (untuk laporan), disertai nama tamu.
     *
     * @return list<Gift>
     */
    public function findByEvent(int $eventId, ?string $type = null): array
    {
        $builder = $this->select('gifts.*, guests.name AS guest_name')
            ->join('guests', 'guests.id = gifts.guest_id')
            ->where('guests.event_id', $eventId);

        if ($type !== null) {
            $builder->where('gifts.gift_type', $type);
        }

        return $builder->orderBy('gifts.created_at', 'DESC')->findAll();
    }

    /**
     * Nama barang yang pernah dicatat user, paling sering dipakai lebih dulu.
     * Hanya data milik user tersebut (lewat events.user_id).
     *
     * @return list<string>
     */
    public function itemNamesByUser(int $userId, int $limit = 200): array
    {
        $rows = $this->asArray()
            ->select('gifts.item_name AS value, COUNT(gifts.id) AS total', false)
            ->join('guests', 'guests.id = gifts.guest_id')
            ->join('events', 'events.id = guests.event_id')
            ->where('events.user_id', $userId)
            ->where('gifts.gift_type', Gift::TYPE_ITEM)
            ->where('gifts.item_name IS NOT NULL', null, false)
            ->where('gifts.item_name !=', '')
            ->groupBy('gifts.item_name')
            ->orderBy('total', 'DESC')
            ->orderBy('value', 'ASC')
            ->findAll($limit);

        return array_map(static fn (array $row): string => (string) $row['value'], $rows);
    }

    /**
     * Total uang yang diterima dalam satu acara.
     */
    public function sumMoneyByEvent(int $eventId): float
    {
        $row = $this->selectSum('gifts.amount', 'total')
            ->join('guests', 'guests.id = gifts.guest_id')
            ->where('guests.event_id', $eventId)
            ->where('gifts.gift_type', Gift::TYPE_MONEY)
            ->first();

        return (float) ($row->total ?? 0);
    }

    /**
     * Jumlah pemberian bukan uang (barang dan lainnya) dalam satu acara.
     */
    public function countNonMoneyByEvent(int $eventId): int
    {
        return $this->join('guests', 'guests.id = gifts.guest_id')
            ->where('guests.event_id', $eventId)
            ->where('gifts.gift_type !=', Gift::TYPE_MONEY)
            ->countAllResults();
    }

    /**
     * Rekapitulasi per jenis: jumlah catatan dan total uang (khusus money).
     *
     * @return list<array{gift_type: string, total_records: int|string, total_amount: float|string|null}>
     */
    public function summaryByEvent(int $eventId): array
    {
        return $this->asArray()
            ->select('gifts.gift_type, COUNT(gifts.id) AS total_records, SUM(gifts.amount) AS total_amount')
            ->join('guests', 'guests.id = gifts.guest_id')
            ->where('guests.event_id', $eventId)
            ->groupBy('gifts.gift_type')
            ->findAll();
    }
}
