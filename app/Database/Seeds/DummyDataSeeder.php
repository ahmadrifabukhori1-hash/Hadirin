<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data dummy untuk akun tes (tes@gmail.com): 3 acara, 200 tamu, beserta pemberian.
 * Aman dijalankan ulang: hanya acara bertanda "(Dummy)" milik akun tes yang diganti.
 *
 * Jalankan: php spark db:seed DummyDataSeeder
 */
class DummyDataSeeder extends Seeder
{
    private const EMAIL = 'tes@gmail.com';

    public function run()
    {
        mt_srand(42); // hasil acak selalu sama setiap dijalankan

        $user = $this->db->table('users')->where('email', self::EMAIL)->get()->getRowArray();

        if ($user === null) {
            echo "User " . self::EMAIL . " tidak ditemukan.\n";

            return;
        }

        $userId = (int) $user['id'];
        $now    = date('Y-m-d H:i:s');

        $firstNames = ['Budi', 'Siti', 'Ahmad', 'Dewi', 'Agus', 'Rina', 'Joko', 'Sri', 'Eko', 'Wati',
            'Hendra', 'Lestari', 'Slamet', 'Yuni', 'Bambang', 'Fitri', 'Rudi', 'Nur', 'Teguh', 'Ani',
            'Wahyu', 'Endang', 'Heri', 'Murni', 'Dedi', 'Ratna', 'Imam', 'Sari', 'Yusuf', 'Aisyah',
            'Santoso', 'Mulyadi', 'Kartini', 'Supriyadi', 'Marsudi', 'Rohmah', 'Hasan', 'Zainab'];
        $lastNames = ['Santoso', 'Wijaya', 'Hidayat', 'Saputra', 'Lestari', 'Pratama', 'Kusuma', 'Rahayu',
            'Setiawan', 'Utami', 'Nugroho', 'Handayani', 'Susanto', 'Purnomo', 'Wibowo', 'Maulana',
            'Permana', 'Yulianto', 'Fauzi', 'Anggraini'];
        $villages = ['Sukamaju', 'Karangrejo', 'Tambakrejo', 'Wonokromo', 'Sidomulyo', 'Ngadirejo',
            'Mojosari', 'Banjarsari', 'Candirejo', 'Jatirejo', 'Kedungrejo', 'Pucangan'];
        $notes = ['Teman kerja', 'Tetangga', 'Keluarga jauh', 'Teman sekolah', 'Rekan bisnis',
            'Kerabat dari pihak ibu', 'Kerabat dari pihak bapak', 'Datang bersama keluarga'];
        $moneyOptions = [20000, 50000, 50000, 100000, 100000, 100000, 150000, 200000, 250000, 500000];
        $itemOptions  = [
            ['Beras', 5, 'kg'], ['Beras', 10, 'kg'], ['Minyak goreng', 2, 'liter'],
            ['Gula pasir', 2, 'kg'], ['Kado', 1, 'kotak'], ['Kue kering', 1, 'toples'], ['Mie instan', 1, 'dus'],
        ];
        $otherOptions = ['Bingkisan makanan', 'Amplop titipan keluarga', 'Parcel buah', 'Perlengkapan rumah tangga'];

        $events = [
            ['name' => 'Pernikahan Rina & Dedi (Dummy)', 'type' => 'Pernikahan', 'date' => '2026-11-22',
                'status' => 'completed', 'location' => 'Gedung Serbaguna Desa Sukamaju', 'guests' => 90,
                'description' => 'Data dummy untuk pengujian.'],
            ['name' => 'Khitanan Fajar (Dummy)', 'type' => 'Khitanan', 'date' => '2026-11-29',
                'status' => 'active', 'location' => 'Rumah keluarga, Karangrejo', 'guests' => 60,
                'description' => 'Data dummy untuk pengujian.'],
            ['name' => 'Syukuran Rumah Baru (Dummy)', 'type' => 'Syukuran', 'date' => '2026-11-15',
                'status' => 'completed', 'location' => 'Perumahan Griya Asri, Tambakrejo', 'guests' => 50,
                'description' => 'Data dummy untuk pengujian.'],
        ];

        $this->db->transBegin();

        // Bersihkan dummy lama milik akun tes saja (tamu dan pemberian ikut terhapus lewat CASCADE).
        $this->db->table('events')->where('user_id', $userId)->like('name', '(Dummy)', 'before')->delete();

        $totalGuests = 0;
        $totalGifts  = 0;

        foreach ($events as $event) {
            $this->db->table('events')->insert([
                'user_id'     => $userId,
                'name'        => $event['name'],
                'event_type'  => $event['type'],
                'event_date'  => $event['date'],
                'location'    => $event['location'],
                'description' => $event['description'],
                'status'      => $event['status'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $eventId = (int) $this->db->insertID();

            for ($i = 0; $i < $event['guests']; $i++) {
                $name = $firstNames[mt_rand(0, count($firstNames) - 1)] . ' ' . $lastNames[mt_rand(0, count($lastNames) - 1)];

                // Waktu datang acak antara 08:00 dan 14:59 pada hari acara.
                $attended = sprintf('%s %02d:%02d:%02d', $event['date'], mt_rand(8, 14), mt_rand(0, 59), mt_rand(0, 59));

                $this->db->table('guests')->insert([
                    'event_id'     => $eventId,
                    'name'         => $name,
                    'village'      => mt_rand(1, 10) <= 9 ? $villages[mt_rand(0, count($villages) - 1)] : null,
                    'people_count' => 1,
                    'notes'        => mt_rand(1, 10) <= 3 ? $notes[mt_rand(0, count($notes) - 1)] : null,
                    'attended_at'  => $attended,
                    'created_at'   => $attended,
                    'updated_at'   => $attended,
                ]);
                $guestId = (int) $this->db->insertID();
                $totalGuests++;

                // Setiap tamu minimal punya satu pemberian; sekitar 15% punya dua.
                $giftCount = mt_rand(1, 100) <= 15 ? 2 : 1;

                for ($g = 0; $g < $giftCount; $g++) {
                    $roll = mt_rand(1, 100);
                    $gift = [
                        'guest_id'    => $guestId,
                        'gift_type'   => 'money',
                        'amount'      => null,
                        'item_name'   => null,
                        'quantity'    => null,
                        'unit'        => null,
                        'description' => null,
                        'created_at'  => $attended,
                        'updated_at'  => $attended,
                    ];

                    if ($roll <= 60) {
                        $gift['amount'] = $moneyOptions[mt_rand(0, count($moneyOptions) - 1)];
                    } elseif ($roll <= 85) {
                        $item = $itemOptions[mt_rand(0, count($itemOptions) - 1)];
                        $gift['gift_type'] = 'item';
                        // Jumlah dan satuan ditulis di nama barang, contoh: "Beras 5 kg".
                        $gift['item_name'] = trim($item[0] . ' ' . $item[1] . ' ' . $item[2]);
                    } else {
                        $gift['gift_type']   = 'other';
                        $gift['description'] = $otherOptions[mt_rand(0, count($otherOptions) - 1)];
                    }

                    $this->db->table('gifts')->insert($gift);
                    $totalGifts++;
                }
            }
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            echo "Gagal mengisi data dummy, dibatalkan.\n";

            return;
        }

        $this->db->transCommit();
        echo "Selesai: 3 acara, {$totalGuests} tamu, {$totalGifts} pemberian untuk " . self::EMAIL . ".\n";
    }
}
