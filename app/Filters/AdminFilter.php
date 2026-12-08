<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Semak sama ada sudah log masuk
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/admin/login')->with('error', 'Please login first.');
        }

        // 2. Semak peranan (Hanya 'admin' dibenarkan setelah peranan staff dimansuhkan)
        $userRole = strtolower($session->get('role') ?? '');

        if ($userRole !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Administrator privileges required.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Biarkan kosong
    }
}