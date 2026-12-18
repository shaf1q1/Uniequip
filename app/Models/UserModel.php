<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Senarai lajur yang dibenarkan untuk operasi simpan/kemas kini
    protected $allowedFields    = [
        'name',
        'email',
        'phone',
        'ic_number',
        'password',
        'role',
        'avatar',
    ];

    // Tetapan masa automatik (Timestamps)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Matikan validasi automatik model agar tidak menyekat proses update profile
    protected $validationRules    = [];
    protected $validationMessages = [];

    // Ciri keselamatan: Hash kata laluan sebelum operasi simpanan baharu
    protected $beforeInsert = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}