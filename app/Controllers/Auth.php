<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AdminModel;

class Auth extends BaseController
{
    // Papar borang pendaftaran pelajar (dalam folder user/)
    public function register()
    {
        return view('user/register');
    }

    // Proses data pendaftaran pelajar
    public function store()
    {
        $userModel = new UserModel();

        $data = [
            'name'     => trim($this->request->getPost('name')),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'password' => $this->request->getPost('password'),
            'role'     => 'student', // Dikunci mandatori kepada student demi keselamatan
        ];

        if ($userModel->save($data)) {
            return redirect()->to('/login')->with('success', 'Registration successful! Please log in.');
        } else {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }
    }

    // Papar borang log masuk Pelajar (dalam folder user/)
    public function login()
    {
        return view('user/login');
    }

    // Proses pengesahan log masuk Pelajar (Guna UserModel)
    public function loginAuth()
    {
        $session = session();
        $userModel = new UserModel();

        $email = strtolower(trim($this->request->getVar('email')));
        $password = $this->request->getVar('password');

        $user = $userModel->where('email', $email)->first();

        // Semak pengguna dan kata laluan dengan mesej ralat umum (cegah User Enumeration)
        if ($user && password_verify($password, $user['password'])) {
            
            $session->regenerate();

            $sesData = [
                'id'         => $user['id'],
                'name'       => $user['name'],
                'email'      => $user['email'],
                'phone'      => $user['phone'] ?? null,
                'ic_number'  => $user['ic_number'] ?? null,
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ];
            $session->set($sesData);

            return redirect()->to('/dashboard')->with('success', 'Welcome Back, ' . $user['name'] . '!');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    // Papar borang login khas Admin (dalam folder admin/)
    public function adminLogin()
    {
        return view('admin/login');
    }

    // Proses pengesahan login khas Admin (Guna AdminModel)
    public function adminLoginAuth()
    {
        $session = session();
        $adminModel = new AdminModel();

        $email = strtolower(trim($this->request->getVar('email')));
        $password = $this->request->getVar('password');

        $admin = $adminModel->where('email', $email)->first();

        if ($admin && password_verify($password, $admin['password'])) {
            
            $session->regenerate();
            
            $sesData = [
                'id'         => $admin['id'],
                'name'       => $admin['name'],
                'email'      => $admin['email'],
                'role'       => 'admin',
                'isLoggedIn' => true,
            ];
            $session->set($sesData);

            return redirect()->to('/dashboard')->with('success', 'Welcome Admin, ' . $admin['name'] . '!');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    // Log keluar (Kesan automatik role pengguna sebelum padam session)
    public function logout()
    {
        $role = session()->get('role');
        
        // Padam semua sesi aktif
        session()->destroy();

        // Jika admin yang log keluar, hantar ke login admin (Dibuang rujukan staff)
        if ($role === 'admin') {
            return redirect()->to('/admin/login')->with('success', 'Admin session ended.');
        }

        // Jika pelajar yang log keluar, hantar ke /login
        return redirect()->to('/login')->with('success', 'You have been logged out successfully.');
    }
}