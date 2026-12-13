<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $name     = env('superadmin.name', 'Super Admin');
        $email    = env('superadmin.email');
        $password = env('superadmin.password');

        if (empty($email) || empty($password)) {
            echo "Isi superadmin.email dan superadmin.password di file .env terlebih dahulu.\n";

            return;
        }

        $exists = $this->db->table('users')
            ->where('email', $email)
            ->countAllResults();

        if ($exists > 0) {
            echo "Super Admin dengan email tersebut sudah ada, seeder dilewati.\n";

            return;
        }

        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'super_admin',
            'is_active'     => 1,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        echo "Super Admin berhasil dibuat: {$email}\n";
    }
}
