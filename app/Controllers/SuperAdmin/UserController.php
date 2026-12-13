<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Entities\User;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class UserController extends BaseController
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function index()
    {
        return view('super_admin/users', [
            'users' => $this->users->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    /**
     * Aktifkan/nonaktifkan akun Event Admin.
     */
    public function toggle(int $id): RedirectResponse
    {
        $user = $this->users->find($id);

        if ($user === null) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        if ((int) $user->id === (int) session()->get('user_id') || $user->role === User::ROLE_SUPER_ADMIN) {
            return redirect()->to('/admin/users')->with('error', 'Akun Super Admin tidak dapat diubah dari sini.');
        }

        $this->users->update($id, ['is_active' => $user->isActive() ? 0 : 1]);

        $message = $user->isActive() ? 'Akun dinonaktifkan.' : 'Akun diaktifkan.';

        return redirect()->to('/admin/users')->with('success', $message);
    }
}
