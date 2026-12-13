<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Memastikan pengguna sudah login dan akunnya masih aktif.
 * Status akun dicek ulang ke database di setiap request.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = (int) session()->get('user_id');

        if ($userId <= 0) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = (new UserModel())->find($userId);

        if ($user === null || ! $user->isActive()) {
            session()->destroy();

            return redirect()->to('/login')->with('error', 'Sesi tidak valid atau akun dinonaktifkan.');
        }

        // Role diambil dari database, bukan dari session, agar perubahan role langsung berlaku.
        session()->set('user_role', (string) $user->role);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
