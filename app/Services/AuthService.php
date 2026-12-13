<?php

namespace App\Services;

use App\Entities\User;
use App\Models\UserModel;

/**
 * Business logic untuk registrasi dan login.
 * Controller hanya memanggil method di sini dan menangani response-nya.
 */
class AuthService
{
    private UserModel $users;

    // Dependency Injection: model diberikan dari luar, bawaannya dibuat di sini.
    public function __construct(?UserModel $users = null)
    {
        $this->users = $users ?? new UserModel();
    }

    /**
     * Registrasi publik. Role SELALU event_admin; input form tidak bisa mengubahnya.
     *
     * @param array{name?: string, email?: string, password?: string, password_confirm?: string} $input
     *
     * @return array{success: bool, errors?: array<string, string>, user?: User}
     */
    public function register(array $input): array
    {
        $name     = trim((string) ($input['name'] ?? ''));
        $email    = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $confirm  = (string) ($input['password_confirm'] ?? '');

        $validation = service('validation');
        $validation->setRules([
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ], [
            'password_confirm' => ['matches' => 'Konfirmasi kata sandi tidak sama.'],
        ]);

        $passwordErrors = [];
        if (! $validation->run(['password' => $password, 'password_confirm' => $confirm])) {
            $passwordErrors = $validation->getErrors();
        }

        $user = new User();
        $user->fill([
            'name'  => $name,
            'email' => $email,
        ]);
        $user->password  = $password;            // setter: otomatis di-hash
        $user->role      = User::ROLE_EVENT_ADMIN; // dipaksa, bukan dari input
        $user->is_active = true;

        // Validasi nama/email dijalankan Model saat insert.
        $inserted = $passwordErrors === [] ? $this->users->insert($user) : false;

        if ($inserted === false) {
            return [
                'success' => false,
                'errors'  => array_merge($this->users->errors(), $passwordErrors),
            ];
        }

        return [
            'success' => true,
            'user'    => $this->users->find($this->users->getInsertID()),
        ];
    }

    /**
     * Login. Pesan gagal dibuat seragam agar email yang terdaftar tidak bisa ditebak.
     *
     * @return array{success: bool, message?: string, user?: User}
     */
    public function login(string $email, string $password): array
    {
        $failed = ['success' => false, 'message' => 'Email atau kata sandi salah.'];

        $user = $this->users->findByEmail(strtolower(trim($email)));

        if ($user === null || ! $user->verifyPassword($password)) {
            return $failed;
        }

        // Status akun baru dicek setelah kata sandi benar.
        if (! $user->isActive()) {
            return ['success' => false, 'message' => 'Akun Anda dinonaktifkan. Hubungi admin.'];
        }

        return ['success' => true, 'user' => $user];
    }
}
