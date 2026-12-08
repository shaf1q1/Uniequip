<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AdminUser extends BaseController
{
    /**
     * Display all registered users.
     */
    public function index()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $userModel = new UserModel();
        $data['users'] = $userModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/user_index', $data);
    }

    /**
     * Update user role (student to admin or vice versa).
     */
    public function updateRole()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $rules = [
            'user_id' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => [
                    'required'           => 'User ID is missing.',
                    'is_natural_no_zero' => 'Invalid user ID format.'
                ]
            ],
            'role' => [
                'rules'  => 'required|in_list[student,admin]', // Diubah dari staff ke admin
                'errors' => [
                    'required' => 'Role selection is required.',
                    'in_list'  => 'Invalid role selected.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Invalid role update parameters.');
        }

        $userId  = (int)$this->request->getPost('user_id');
        $newRole = trim($this->request->getPost('role'));

        // Prevent admin from accidentally altering their own active account role
        if ($userId === (int)session()->get('id')) {
            return redirect()->back()->with('error', 'You cannot alter your own active account role.');
        }

        $userModel = new UserModel();
        $targetUser = $userModel->find($userId);

        if (!$targetUser) {
            return redirect()->back()->with('error', 'Target user does not exist.');
        }

        $userModel->update($userId, ['role' => $newRole]);

        return redirect()->to('/admin/users')->with('success', "Role for {$targetUser['name']} updated to '{$newRole}'.");
    }

    /**
     * Delete user record.
     */
    public function deleteUser()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $userId = (int)$this->request->getPost('user_id');

        if ($userId === (int)session()->get('id')) {
            return redirect()->back()->with('error', 'You cannot delete your own account while logged in.');
        }

        $userModel = new UserModel();
        $targetUser = $userModel->find($userId);

        if (!$targetUser) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $userModel->delete($userId);

        return redirect()->to('/admin/users')->with('success', "User account {$targetUser['email']} has been removed.");
    }
}