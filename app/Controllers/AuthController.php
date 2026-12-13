<?php

namespace App\Controllers;

use App\Entities\User;
use App\Services\AuthService;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Menangani request registrasi, login, dan logout.
 * Aturan bisnis ada di AuthService; controller hanya mengatur request, session, dan response.
 */
class AuthController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function showLogin()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function login(): RedirectResponse
    {
        $email    = (string) $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        if (trim($email) === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email dan kata sandi wajib diisi.');
        }

        $result = $this->auth->login($email, $password);

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', $result['message'] ?? 'Login gagal.');
        }

        $this->startSession($result['user']);

        return redirect()->to('/dashboard');
    }

    public function showRegister()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register');
    }

    public function register(): RedirectResponse
    {
        // Hanya field ini yang diteruskan. Role tidak pernah datang dari form.
        $input = [
            'name'             => (string) $this->request->getPost('name'),
            'email'            => (string) $this->request->getPost('email'),
            'password'         => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $result = $this->auth->register($input);

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? []);
        }

        $this->startSession($result['user']);

        return redirect()->to('/dashboard')->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda sudah keluar.');
    }

    /**
     * Mengarahkan ke dashboard sesuai role (login sudah dicek oleh filter `auth`).
     */
    public function dashboard(): RedirectResponse
    {
        if (session()->get('user_role') === User::ROLE_SUPER_ADMIN) {
            return redirect()->to('/admin');
        }

        return redirect()->to('/panel');
    }

    private function startSession(User $user): void
    {
        // Ganti ID session saat login untuk mencegah session fixation.
        session()->regenerate(true);

        session()->set([
            'user_id'   => (int) $user->id,
            'user_name' => (string) $user->name,
            'user_role' => (string) $user->role,
        ]);
    }
}
