<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmailVerificationToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'email_verified_at' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'is_active',
            ],
            // Token verifikasi disimpan sebagai hash SHA-256 (64 karakter hex), bukan token aslinya.
            'verification_token_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
                'after'      => 'email_verified_at',
            ],
            'verification_expires_at' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'verification_token_hash',
            ],
            // Untuk membatasi kirim ulang email verifikasi.
            'verification_sent_at' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'verification_expires_at',
            ],
        ]);

        $this->db->query('CREATE INDEX users_verification_token_hash_idx ON users (verification_token_hash)');

        // Semua akun yang sudah ada (termasuk Super Admin dan akun tes) dianggap sudah terverifikasi.
        $this->db->query('UPDATE users SET email_verified_at = ? WHERE email_verified_at IS NULL', [date('Y-m-d H:i:s')]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['email_verified_at', 'verification_token_hash', 'verification_expires_at', 'verification_sent_at']);
    }
}
