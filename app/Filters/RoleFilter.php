<?php

namespace App\Filters;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi akses berdasarkan role. Dipakai setelah AuthFilter.
 * Contoh pemakaian di route: ['filter' => 'role:super_admin']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role    = (string) session()->get('user_role');
        $allowed = (array) $arguments;

        if ($role === '' || ! in_array($role, $allowed, true)) {
            // 404 agar keberadaan halaman admin tidak terbuka bagi yang tidak berhak.
            throw PageNotFoundException::forPageNotFound();
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
