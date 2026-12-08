<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\EquipmentModel;
use App\Models\NotificationModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $role = strtolower(session()->get('role') ?? '');

        if ($role === 'student') {
            return view('user/dashboard');
        } elseif ($role === 'admin') {
            $equipmentModel = new EquipmentModel();
            $data = [
                'equipments'      => $equipmentModel->findAll(),
                'total_equipment' => $equipmentModel->countAllResults(),
            ];
            return view('admin/dashboard', $data);
        } else {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Invalid access.');
        }
    }

    public function getUnreadNotifications()
        {
            if (!session()->get('isLoggedIn')) {
                return $this->response->setJSON(['status' => 'unauthorized']);
            }

            $notificationModel = new NotificationModel();
            $userId = session()->get('id');

            // Ambil 10 notifikasi terkini supaya senarai tidak kosong walaupun sudah dibaca
            $notifications = $notificationModel->where('user_id', $userId)
                                            ->orderBy('created_at', 'DESC')
                                            ->findAll(10);

            $unreadCount = $notificationModel->where('user_id', $userId)
                                            ->where('is_read', 0)
                                            ->countAllResults();

            return $this->response->setJSON([
                'status' => 'success',
                'count'  => $unreadCount,
                'items'  => $notifications
            ]);
        }

    public function markAsRead($id)
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'unauthorized']);
        }

        $notificationModel = new NotificationModel();
        $notificationModel->where('id', $id)
                          ->where('user_id', session()->get('id'))
                          ->set(['is_read' => 1])
                          ->update();
        
        return $this->response->setJSON(['status' => 'success']);
    }

    public function profile()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $userId = $session->get('id');
        $role   = strtolower($session->get('role') ?? '');

        if ($role === 'admin') {
            $adminModel = new AdminModel();
            $data['user'] = $adminModel->find($userId);
            return view('admin/profile', $data);
        }

        $userModel = new UserModel();
        $data['user'] = $userModel->find($userId);
        return view('user/profile', $data);
    }

    public function update()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = $session->get('id');
        $role   = strtolower($session->get('role') ?? '');

        if ($role === 'admin') {
            $adminModel = new AdminModel();
            $rules = [
                'name'  => 'required|min_length[3]|max_length[100]',
                'email' => "required|valid_email|is_unique[admins.email,id,{$userId}]",
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $data = [
                'name'  => trim($this->request->getPost('name')),
                'email' => strtolower(trim($this->request->getPost('email'))),
            ];

            if ($adminModel->update($userId, $data)) {
                $session->set($data);
                return redirect()->to('/profile')->with('success', 'Admin profile successfully updated!');
            }

            return redirect()->back()->withInput()->with('error', 'Failed to update admin profile.');
        }

        $userModel = new UserModel();
        $rules = [
            'name'      => 'required|min_length[3]|max_length[100]',
            'email'     => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone'     => 'required|min_length[10]|max_length[20]',
            'ic_number' => 'required|exact_length[12]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'      => trim($this->request->getPost('name')),
            'email'     => strtolower(trim($this->request->getPost('email'))),
            'phone'     => trim($this->request->getPost('phone')),
            'ic_number' => trim($this->request->getPost('ic_number')),
        ];

        if ($userModel->update($userId, $data)) {
            $session->set($data);
            return redirect()->to('/profile')->with('success', 'Profile successfully updated!');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update profile.');
    }
}