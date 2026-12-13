<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Entity Gift: mewakili satu baris tabel `gifts`.
 * Satu tabel untuk tiga jenis pemberian: money, item, other.
 *
 * @property int|null    $id
 * @property int         $guest_id
 * @property string      $gift_type
 * @property float|null  $amount
 * @property string|null $item_name
 * @property float|null  $quantity
 * @property string|null $unit
 * @property string|null $description
 */
class Gift extends Entity
{
    public const TYPE_MONEY = 'money';
    public const TYPE_ITEM  = 'item';
    public const TYPE_OTHER = 'other';

    protected $casts = [
        'id'         => 'integer',
        'guest_id'   => 'integer',
        'amount'     => '?float',
        'quantity'   => '?float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Daftar jenis yang valid (satu sumber kebenaran untuk validasi dan form).
     *
     * @return list<string>
     */
    public static function types(): array
    {
        return [self::TYPE_MONEY, self::TYPE_ITEM, self::TYPE_OTHER];
    }

    public function isMoney(): bool
    {
        return $this->gift_type === self::TYPE_MONEY;
    }

    public function isItem(): bool
    {
        return $this->gift_type === self::TYPE_ITEM;
    }

    /**
     * Teks siap tampil, menyesuaikan jenis pemberian.
     * Contoh: "Rp100.000", "2 kg beras", atau deskripsi untuk jenis lain.
     */
    public function label(): string
    {
        if ($this->isMoney()) {
            return 'Rp' . number_format((float) $this->amount, 0, ',', '.');
        }

        if ($this->isItem()) {
            // Data baru: jumlah dan satuan ditulis di nama barang, jadi cukup item_name.
            // Data lama masih punya quantity/unit, tetap ditampilkan di depan nama.
            if ($this->quantity === null || (float) $this->quantity <= 0) {
                return trim((string) ($this->item_name ?? ''));
            }

            $qtyText = rtrim(rtrim(number_format((float) $this->quantity, 2, ',', '.'), '0'), ',');

            return trim($qtyText . ' ' . ($this->unit ?? '') . ' ' . ($this->item_name ?? ''));
        }

        return (string) ($this->description ?? '');
    }
}
