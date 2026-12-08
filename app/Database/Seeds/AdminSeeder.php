<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $email = 'admin@uniequip.com';

        // 1. Semak sama ada akaun admin dengan emel ini sudah wujud untuk elak ralat Duplicate Entry
        $existingAdmin = $this->db->table('admins')->where('email', $email)->get()->getRow();

        $data = [
            'name'       => 'System Administrator',
            'email'      => $email,
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($existingAdmin) {
            // Jika sudah wujud, kemas kini rekod sedia ada
            $this->db->table('admins')->where('email', $email)->update($data);
            echo "Admin account ({$email}) updated successfully.\n";
        } else {
            // Jika belum wujud, cipta rekod baharu
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->table('admins')->insert($data);
            echo "Admin account ({$email}) created successfully.\n";
        }
    }
}