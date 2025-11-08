<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek apakah user sudah login
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        // Jika filter dipanggil dengan role tertentu
        if ($arguments) {
            $userRole = $session->get('user_role');

            // Jika role user tidak ada dalam daftar yang diizinkan
            if (!in_array($userRole, $arguments)) {
                return redirect()->to('/unauthorized'); // Atau tampilkan 403
            }
        }

        // Lolos filter
        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak digunakan
    }
}
