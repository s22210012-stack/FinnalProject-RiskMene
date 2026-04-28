<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nama' => 'Admin Laundry',
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ];

        // Simple Queries
        $this->db->table('admin')->insert($data);
    }
}
