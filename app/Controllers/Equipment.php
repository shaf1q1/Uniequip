<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EquipmentModel;

class Equipment extends BaseController
{
    /**
     * Display the equipment catalog based on user role.
     */
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please log in to continue.');
        }

        $equipmentModel = new EquipmentModel();

        $search   = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        $query = $equipmentModel;

        if (!empty($search)) {
            $query = $query->like('name', $search);
        }

        if (!empty($category) && in_array($category, ['Lab', 'Sport'])) {
            $query = $query->where('category', $category);
        }

        $data['equipments'] = $query->findAll();
        $data['search']     = $search;
        $data['category']   = $category;

        $role = strtolower(session()->get('role') ?? '');

        if ($role === 'admin') {
            return view('admin/equipment_index', $data);
        }

        return view('user/equipment_index', $data);
    }

    /**
     * Store new equipment into the database. Restricted to Admin.
     */
    public function store()
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[150]|is_unique[equipments.name]',
                'errors' => [
                    'required'   => 'Equipment name is required.',
                    'min_length' => 'Equipment name must be at least 3 characters long.',
                    'max_length' => 'Equipment name cannot exceed 150 characters.',
                    'is_unique'  => 'This equipment name already exists in the inventory.'
                ]
            ],
            'category' => [
                'rules'  => 'required|in_list[Lab,Sport]',
                'errors' => [
                    'required' => 'Please select an equipment category.',
                    'in_list'  => 'Category must be either Lab or Sport.'
                ]
            ],
            'total_quantity' => [
                'rules'  => 'required|is_natural_no_zero',
                'errors' => [
                    'required'           => 'Initial stock quantity is required.',
                    'is_natural_no_zero' => 'Quantity must be a valid whole number greater than 0.'
                ]
            ],
            'image' => [
                'rules'  => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'max_size' => 'Image size cannot exceed 2MB.',
                    'is_image' => 'The file uploaded must be a valid image format.',
                    'mime_in'  => 'Only JPG, JPEG, PNG, and WEBP formats are allowed.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $imageName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadPath = FCPATH . 'uploads';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadPath, $imageName);
        }

        $equipmentModel = new EquipmentModel();
        $totalQuantity  = (int)$this->request->getPost('total_quantity');
        
        $data = [
            'name'               => trim($this->request->getPost('name')),
            'category'           => trim($this->request->getPost('category')),
            'total_quantity'     => $totalQuantity,
            'available_quantity' => $totalQuantity,
            'status'             => ($totalQuantity > 0) ? 'available' : 'out of stock',
            'image'              => $imageName
        ];

        try {
            if ($equipmentModel->save($data)) {
                return redirect()->to('/equipment')->with('success', 'Equipment registered successfully.');
            } else {
                return redirect()->back()->withInput()->with('errors', $equipmentModel->errors());
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Database Error: ' . $e->getMessage());
        }
    }

    /**
     * Update existing equipment details and image. Restricted to Admin.
     */
    public function update($id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $equipmentModel = new EquipmentModel();
        $equipment = $equipmentModel->find($id);

        if (!$equipment) {
            return redirect()->to('/equipment')->with('error', 'Equipment not found!');
        }

        $rules = [
            'name' => [
                'rules'  => "required|min_length[3]|max_length[150]|is_unique[equipments.name,id,{$id}]",
                'errors' => [
                    'required'   => 'Equipment name is required.',
                    'is_unique'  => 'Another item already uses this name.'
                ]
            ],
            'category' => [
                'rules'  => 'required|in_list[Lab,Sport]',
                'errors' => [
                    'required' => 'Equipment category is required.',
                    'in_list'  => 'Category must be either Lab or Sport.'
                ]
            ],
            'total_quantity' => [
                'rules'  => 'required|is_natural',
                'errors' => [
                    'required'   => 'Total stock quantity is required.',
                    'is_natural' => 'Quantity must be 0 or greater.'
                ]
            ],
            'image' => [
                'rules'  => 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $imageName = $equipment['image']; 
        $uploadPath = FCPATH . 'uploads';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $imageName = $file->getRandomName();
            $file->move($uploadPath, $imageName);

            if (!empty($equipment['image']) && file_exists($uploadPath . '/' . $equipment['image'])) {
                @unlink($uploadPath . '/' . $equipment['image']);
            }
        }

        $newTotal     = (int)$this->request->getPost('total_quantity');
        $oldTotal     = (int)$equipment['total_quantity'];
        $diff         = $newTotal - $oldTotal;
        $newAvailable = max(0, (int)$equipment['available_quantity'] + $diff);

        // Determine operational status without 'maintenance'
        if ($newTotal <= 0) {
            $status = 'out of stock';
        } elseif ($newAvailable <= 0) {
            $status = 'fully reserved';
        } else {
            $status = 'available';
        }

        $data = [
            'name'               => trim($this->request->getPost('name')),
            'category'           => trim($this->request->getPost('category')),
            'total_quantity'     => $newTotal,
            'available_quantity' => $newAvailable,
            'status'             => $status,
            'image'              => $imageName
        ];

        if ($equipmentModel->update($id, $data)) {
            return redirect()->to('/equipment')->with('success', 'Equipment successfully updated!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update equipment.');
        }
    }

    /**
     * Delete an equipment record by ID if no active bookings exist.
     */
    public function delete($id)
    {
        if ($response = $this->requireAdmin()) {
            return $response;
        }

        $equipmentModel = new EquipmentModel();
        $equipment = $equipmentModel->find($id);

        if (!$equipment) {
            return redirect()->to('/equipment')->with('error', 'Equipment not found.');
        }

        // Prevent deletion if equipment is tied to active reservations
        $db = \Config\Database::connect();
        $activeBookings = $db->table('bookings')
            ->where('equipment_id', $id)
            ->whereIn('status', ['Pending', 'Approved', 'Borrowed'])
            ->countAllResults();

        if ($activeBookings > 0) {
            return redirect()->to('/equipment')->with('error', 'Cannot delete equipment while it has active or borrowed bookings.');
        }

        if (!empty($equipment['image']) && file_exists(FCPATH . 'uploads/' . $equipment['image'])) {
            @unlink(FCPATH . 'uploads/' . $equipment['image']);
        }

        $equipmentModel->delete($id);
        return redirect()->to('/equipment')->with('success', 'Equipment successfully deleted!');
    }
}