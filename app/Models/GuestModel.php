<?php

namespace App\Models;

use App\Entities\Guest;
use CodeIgniter\Model;

/**
 * Model untuk tabel `guests`.
 * Kepemilikan dicek lewat JOIN ke `events` (events.user_id).
 */
class GuestModel extends Model
{
    protected $table            = 'guests';
    protected $primaryKey       = 'id';
    protected $returnType       = Guest::class;
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    // attended_at diisi Service dengan waktu sekarang, bukan dari input form.
    protected $allowedFields = [
        'event_id',
        'name',
        'village',
        'people_count',
        'notes',
        'attended_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'         => 'required|min_length[2]|max_length[150]',
        'village'      => 'permit_empty|max_length[100]',
        'people_count' => 'required|is_natural_no_zero|less_than_equal_to[32767]',
        'notes'        => 'permit_empty',
    ];

    /**
     * Ambil satu tamu HANYA jika acaranya dimiliki user tersebut.
     */
    public function findOwned(int $guestId, int $userId): ?Guest
    {
        return $this->select('guests.*')
            ->join('events', 'events.id = guests.event_id')
            ->where('guests.id', $guestId)
            ->where('events.user_id', $userId)
            ->first();
    }

    /**
     * Daftar tamu dalam satu acara, dengan pencarian nama opsional.
     * Pemeriksaan kepemilikan acara dilakukan oleh Service sebelum method ini dipanggil.
     *
     * @return list<Guest>
     */
    public function findByEvent(int $eventId, ?string $keyword = null): array
    {
        $builder = $this->where('event_id', $eventId);

        if ($keyword !== null && trim($keyword) !== '') {
            $builder->like('name', trim($keyword));
        }

        return $builder->orderBy('attended_at', 'DESC')->findAll();
    }

    /**
     * Daftar tamu satu acara per halaman (paginasi bawaan CI4), pencarian nama opsional.
     * Pager tersedia lewat properti $this->pager setelah method ini dipanggil.
     *
     * @return list<Guest>
     */
    public function paginateByEvent(int $eventId, ?string $keyword = null, int $perPage = 50, string $sort = 'name', ?string $village = null): array
    {
        $builder = $this->where('event_id', $eventId);

        if ($keyword !== null && trim($keyword) !== '') {
            $builder->like('name', trim($keyword));
        }

        // Filter desa: '__none' = tamu tanpa desa, selain itu cocok persis.
        if ($village !== null && $village !== '') {
            if ($village === '__none') {
                $builder->groupStart()->where('village', null)->orWhere('village', '')->groupEnd();
            } else {
                $builder->where('village', $village);
            }
        }

        // Urutan dibatasi ke daftar yang diizinkan (bukan dari input mentah).
        switch ($sort) {
            case 'village':
                $builder->orderBy('village IS NULL', 'ASC', false)
                    ->orderBy('village', 'ASC')
                    ->orderBy('name', 'ASC');
                break;
            case 'latest':
                $builder->orderBy('attended_at', 'DESC');
                break;
            default:
                $builder->orderBy('name', 'ASC');
        }

        return $builder->paginate($perPage, 'guests');
    }

    /**
     * Desa yang pernah dicatat user di semua acaranya, paling sering dipakai lebih dulu.
     * Hanya data milik user tersebut (lewat events.user_id).
     *
     * @return list<string>
     */
    public function villagesByUser(int $userId, int $limit = 200): array
    {
        $rows = $this->asArray()
            ->select('guests.village AS value, COUNT(guests.id) AS total', false)
            ->join('events', 'events.id = guests.event_id')
            ->where('events.user_id', $userId)
            ->where('guests.village IS NOT NULL', null, false)
            ->where('guests.village !=', '')
            ->groupBy('guests.village')
            ->orderBy('total', 'DESC')
            ->orderBy('value', 'ASC')
            ->findAll($limit);

        return array_map(static fn (array $row): string => (string) $row['value'], $rows);
    }

    /**
     * Daftar desa yang ada di satu acara (untuk pilihan filter).
     *
     * @return list<string>
     */
    public function villagesByEvent(int $eventId): array
    {
        $rows = $this->asArray()
            ->select('village')
            ->where('event_id', $eventId)
            ->where('village IS NOT NULL', null, false)
            ->where('village !=', '')
            ->groupBy('village')
            ->orderBy('village', 'ASC')
            ->findAll();

        return array_map(static fn (array $row): string => (string) $row['village'], $rows);
    }

    /**
     * Untuk peringatan nama kembar di acara yang sama (hanya peringatan, bukan penolakan).
     */
    public function nameExists(int $eventId, string $name, ?int $excludeId = null, ?string $village = null): bool
    {
        $builder = $this->where('event_id', $eventId)->where('name', trim($name));

        // Nama sama tapi desa berbeda dianggap orang berbeda. Desa kosong dibandingkan dengan desa kosong.
        $village = trim((string) $village);

        if ($village === '') {
            $builder->groupStart()->where('village', null)->orWhere('village', '')->groupEnd();
        } else {
            $builder->where('village', $village);
        }

        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function countByEvent(int $eventId): int
    {
        return $this->where('event_id', $eventId)->countAllResults();
    }

    /**
     * Total pengunjung = jumlah people_count seluruh catatan tamu.
     */
    public function sumPeopleByEvent(int $eventId): int
    {
        $row = $this->selectSum('people_count', 'total')
            ->where('event_id', $eventId)
            ->first();

        return (int) ($row->total ?? 0);
    }

    /**
     * @return list<Guest>
     */
    public function latestByEvent(int $eventId, int $limit = 5): array
    {
        return $this->where('event_id', $eventId)
            ->orderBy('attended_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Tamu terbaru dari semua acara milik satu user (untuk dashboard).
     *
     * @return list<Guest>
     */
    public function latestByUser(int $userId, int $limit = 5): array
    {
        return $this->select('guests.*, events.name AS event_name')
            ->join('events', 'events.id = guests.event_id')
            ->where('events.user_id', $userId)
            ->orderBy('guests.attended_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Jumlah pengunjung per hari untuk grafik (14 hari terakhir yang ada datanya).
     *
     * @return list<array{day: string, visitors: int|string}>
     */
    public function arrivalsByDayByUser(int $userId, int $days = 14): array
    {
        $rows = $this->asArray()
            ->select('DATE(guests.attended_at) AS day, SUM(guests.people_count) AS visitors', false)
            ->join('events', 'events.id = guests.event_id')
            ->where('events.user_id', $userId)
            ->groupBy('day')
            ->orderBy('day', 'DESC')
            ->findAll($days);

        return array_reverse($rows);
    }
}
