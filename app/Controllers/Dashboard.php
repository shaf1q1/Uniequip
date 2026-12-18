<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\BookingModel;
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
            $bookingModel = new BookingModel();
            $userId       = (int)session()->get('id');

            $data['stats'] = [
                'pending'     => $bookingModel->where('user_id', $userId)->where('status', 'Pending')->countAllResults(),
                'approved'    => $bookingModel->where('user_id', $userId)->where('status', 'Approved')->countAllResults(),
                'borrowed'    => $bookingModel->where('user_id', $userId)->where('status', 'Borrowed')->countAllResults(),
                'unpaid_fine' => (float)($bookingModel->selectSum('fine_amount')
                                                      ->where('user_id', $userId)
                                                      ->where('fine_status', 'unpaid')
                                                      ->first()['fine_amount'] ?? 0),
            ];

            return view('user/dashboard', $data);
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
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $userModel = new UserModel();
        $userId    = (int)session()->get('id');
        $user      = $userModel->find($userId);

        $rules = [
            'name'   => 'required|min_length[2]|max_length[100]',
            'email'  => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'avatar' => 'if_exist|max_size[avatar,2048]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'name'      => trim($this->request->getPost('name')),
            'email'     => trim($this->request->getPost('email')),
            'phone'     => trim($this->request->getPost('phone')),
            'ic_number' => trim($this->request->getPost('ic_number')),
        ];

        // Kendalikan muat naik gambar profil jika ada fail baharu dipilih
        $avatarFile = $this->request->getFile('avatar');
        if ($avatarFile && $avatarFile->isValid() && !$avatarFile->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/avatars/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            // Padam gambar lama jika wujud
            if (!empty($user['avatar']) && is_file($uploadPath . $user['avatar'])) {
                @unlink($uploadPath . $user['avatar']);
            }

            $newName = $avatarFile->getRandomName();
            $avatarFile->move($uploadPath, $newName);
            $data['avatar'] = $newName;

            session()->set('avatar', $newName);
        }

        $userModel->update($userId, $data);

        // Selaraskan session
        session()->set([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        return redirect()->to('/profile')->with('success', 'Profile updated successfully.');
    }
}