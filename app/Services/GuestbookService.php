<?php

namespace App\Services;

use App\Entities\Gift;
use App\Entities\Guest;
use App\Models\EventModel;
use App\Models\GiftModel;
use App\Models\GuestModel;

/**
 * Business logic untuk tamu dan pemberian.
 * Kepemilikan acara/tamu/pemberian SELALU dicek lewat $userId dari session.
 */
class GuestbookService
{
    private EventModel $events;
    private GuestModel $guests;
    private GiftModel $gifts;

    public function __construct(?EventModel $events = null, ?GuestModel $guests = null, ?GiftModel $gifts = null)
    {
        $this->events = $events ?? new EventModel();
        $this->guests = $guests ?? new GuestModel();
        $this->gifts  = $gifts ?? new GiftModel();
    }

    // ------------------------------------------------------------------
    // TAMU
    // ------------------------------------------------------------------

    /**
     * Daftar tamu satu acara per halaman (50 tamu). Null jika acara bukan milik user.
     *
     * @return array{guests: list<Guest>, pager: \CodeIgniter\Pager\Pager}|null
     */
    public function paginateGuests(int $eventId, int $userId, ?string $keyword = null, int $perPage = 50, string $sort = 'name', ?string $village = null): ?array
    {
        if ($this->events->findOwned($eventId, $userId) === null) {
            return null;
        }

        // Urutan hanya boleh dari daftar ini; nilai lain jatuh ke urut nama.
        if (! in_array($sort, ['name', 'village', 'latest'], true)) {
            $sort = 'name';
        }

        $guests = $this->guests->paginateByEvent($eventId, $keyword, $perPage, $sort, $village);

        return [
            'guests'   => $guests,
            'pager'    => $this->guests->pager,
            'villages' => $this->guests->villagesByEvent($eventId),
            'sort'     => $sort,
        ];
    }

    /**
     * Satu tamu beserta pemberiannya. Null jika bukan milik user.
     *
     * @return array{guest: Guest, gifts: list<Gift>}|null
     */
    public function findGuest(int $guestId, int $userId): ?array
    {
        $guest = $this->guests->findOwned($guestId, $userId);

        if ($guest === null) {
            return null;
        }

        return [
            'guest' => $guest,
            'gifts' => $this->gifts->findByGuest($guestId),
        ];
    }

    /**
     * Simpan tamu + semua pemberiannya dalam SATU transaksi.
     *
     * @param array<string, mixed> $input  name, village, people_count, notes, confirm_duplicate
     * @param list<array<string, mixed>> $giftInputs
     *
     * @return array{success: bool, errors?: array<string, string>, duplicate?: bool, guest_id?: int}
     */
    public function addGuest(int $eventId, int $userId, array $input, array $giftInputs = []): array
    {
        if ($this->events->findOwned($eventId, $userId) === null) {
            return $this->fail('event', 'Acara tidak ditemukan.');
        }

        if ($giftInputs === []) {
            return $this->fail('gifts', 'Minimal satu pemberian harus dicatat. Tamu yang tidak memberi tidak perlu dimasukkan.');
        }

        $guestData = $this->pickGuestFields($input);
        $guestData['people_count'] = 1;

        // Peringatan nama kembar: tahan penyimpanan sampai user menegaskan.
        if ($guestData['name'] !== ''
            && empty($input['confirm_duplicate'])
            && $this->guests->nameExists($eventId, $guestData['name'], null, $guestData['village'])) {
            return [
                'success'   => false,
                'duplicate' => true,
                'errors'    => ['name' => 'Nama dan desa yang sama sudah tercatat di acara ini. Simpan lagi jika memang orang berbeda.'],
            ];
        }

        // Validasi semua pemberian lebih dulu, sebelum transaksi dibuka.
        $giftRows = [];
        $errors   = [];

        foreach ($giftInputs as $index => $giftInput) {
            [$giftErrors, $giftData] = $this->buildGift((array) $giftInput);

            foreach ($giftErrors as $field => $message) {
                $errors['gifts.' . $index . '.' . $field] = $message;
            }

            $giftRows[] = $giftData;
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $guestData['event_id']    = $eventId;
        $guestData['attended_at'] = date('Y-m-d H:i:s');

        $db = db_connect();
        $db->transBegin();

        $guestId = $this->guests->insert($guestData);

        if ($guestId === false) {
            $db->transRollback();

            return ['success' => false, 'errors' => $this->guests->errors()];
        }

        foreach ($giftRows as $giftData) {
            $giftData['guest_id'] = (int) $guestId;

            if ($this->gifts->insert($giftData) === false) {
                $db->transRollback();

                return ['success' => false, 'errors' => $this->gifts->errors()];
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return $this->fail('database', 'Gagal menyimpan data. Silakan coba lagi.');
        }

        $db->transCommit();

        return ['success' => true, 'guest_id' => (int) $guestId];
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors?: array<string, string>, duplicate?: bool}
     */
    public function updateGuest(int $guestId, int $userId, array $input): array
    {
        $guest = $this->guests->findOwned($guestId, $userId);

        if ($guest === null) {
            return $this->fail('guest', 'Tamu tidak ditemukan.');
        }

        $data = $this->pickGuestFields($input);
        // Pertahankan jumlah pada catatan lama agar data historis tidak berubah.
        $data['people_count'] = (int) $guest->people_count;

        if ($data['name'] !== ''
            && empty($input['confirm_duplicate'])
            && $this->guests->nameExists((int) $guest->event_id, $data['name'], $guestId, $data['village'])) {
            return [
                'success'   => false,
                'duplicate' => true,
                'errors'    => ['name' => 'Nama dan desa yang sama sudah tercatat di acara ini. Simpan lagi jika memang orang berbeda.'],
            ];
        }

        if ($this->guests->update($guestId, $data) === false) {
            return ['success' => false, 'errors' => $this->guests->errors()];
        }

        return ['success' => true];
    }

    // ------------------------------------------------------------------
    // PEMBERIAN
    // ------------------------------------------------------------------

    /**
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors?: array<string, string>}
     */
    public function addGift(int $guestId, int $userId, array $input): array
    {
        if ($this->guests->findOwned($guestId, $userId) === null) {
            return $this->fail('guest', 'Tamu tidak ditemukan.');
        }

        [$errors, $data] = $this->buildGift($input);

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $data['guest_id'] = $guestId;

        if ($this->gifts->insert($data) === false) {
            return ['success' => false, 'errors' => $this->gifts->errors()];
        }

        return ['success' => true];
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors?: array<string, string>}
     */
    public function updateGift(int $giftId, int $userId, array $input): array
    {
        if ($this->gifts->findOwned($giftId, $userId) === null) {
            return $this->fail('gift', 'Pemberian tidak ditemukan.');
        }

        [$errors, $data] = $this->buildGift($input);

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        if ($this->gifts->update($giftId, $data) === false) {
            return ['success' => false, 'errors' => $this->gifts->errors()];
        }

        return ['success' => true];
    }

    /**
     * @return array{success: bool, errors?: array<string, string>}
     */
    public function deleteGift(int $giftId, int $userId): array
    {
        $gift = $this->gifts->findOwned($giftId, $userId);

        if ($gift === null) {
            return $this->fail('gift', 'Pemberian tidak ditemukan.');
        }

        if (count($this->gifts->findByGuest((int) $gift->guest_id)) <= 1) {
            return $this->fail('gift', 'Pemberian terakhir tidak dapat dihapus. Ubah pemberian ini jika ada yang salah dicatat.');
        }

        $this->gifts->delete($giftId);

        return ['success' => true];
    }

    /**
     * Satu pemberian, hanya jika acaranya milik user. Null jika bukan.
     */
    public function findGift(int $giftId, int $userId): ?Gift
    {
        return $this->gifts->findOwned($giftId, $userId);
    }

    // ------------------------------------------------------------------
    // SARAN TEKS (autocomplete)
    // ------------------------------------------------------------------

    /**
     * Saran desa dan nama barang dari riwayat ketikan user itu sendiri,
     * diurutkan dari yang paling sering dipakai.
     *
     * @return array{villages: list<string>, items: list<string>}
     */
    public function suggestions(int $userId): array
    {
        return [
            'villages' => $this->guests->villagesByUser($userId),
            'items'    => $this->gifts->itemNamesByUser($userId),
        ];
    }

    // ------------------------------------------------------------------
    // HELPER PRIVAT
    // ------------------------------------------------------------------

    /**
     * Hanya kolom yang diizinkan dari form (event_id dan attended_at tidak termasuk).
     *
     * @param array<string, mixed> $input
     *
     * @return array<string, mixed>
     */
    private function pickGuestFields(array $input): array
    {
        return [
            'name'    => trim((string) ($input['name'] ?? '')),
            'village' => trim((string) ($input['village'] ?? '')),
            'notes'   => trim((string) ($input['notes'] ?? '')),
        ];
    }

    /**
     * Validasi pemberian sesuai jenisnya. Kolom yang tidak relevan dikosongkan.
     *
     * @param array<string, mixed> $input
     *
     * @return array{0: array<string, string>, 1: array<string, mixed>}
     */
    private function buildGift(array $input): array
    {
        $type = trim((string) ($input['gift_type'] ?? ''));

        $errors = [];
        $data   = [
            'gift_type'   => $type,
            'amount'      => null,
            'item_name'   => null,
            'quantity'    => null,
            'unit'        => null,
            'description' => null,
        ];

        if (! in_array($type, Gift::types(), true)) {
            $errors['gift_type'] = 'Jenis pemberian tidak valid.';

            return [$errors, $data];
        }

        if ($type === Gift::TYPE_MONEY) {
            $amount = $this->toNumber($input['amount'] ?? null);

            if ($amount === null || $amount <= 0 || $amount > 9999999999999.99) {
                $errors['amount'] = 'Nominal uang harus berupa angka lebih dari 0.';
            } else {
                $data['amount'] = $amount;
            }
        } elseif ($type === Gift::TYPE_ITEM) {
            // Jumlah dan satuan ditulis langsung di nama barang (contoh: "Beras 5 kg").
            $name = trim((string) ($input['item_name'] ?? ''));

            if ($name === '' || mb_strlen($name) > 150) {
                $errors['item_name'] = 'Nama barang wajib diisi (maksimal 150 karakter).';
            } else {
                $data['item_name'] = $name;
            }
        } else {
            $description = trim((string) ($input['description'] ?? ''));

            if ($description === '') {
                $errors['description'] = 'Deskripsi pemberian wajib diisi.';
            } else {
                $data['description'] = $description;
            }
        }

        return [$errors, $data];
    }

    private function toNumber(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $text = trim((string) $value);

        return is_numeric($text) ? (float) $text : null;
    }

    /**
     * @return array{success: false, errors: array<string, string>}
     */
    private function fail(string $field, string $message): array
    {
        return ['success' => false, 'errors' => [$field => $message]];
    }
}
