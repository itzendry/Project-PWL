<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'      => 'Admin Kuliner',
                'email'     => 'admin@gmail.com',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'role'      => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'      => 'User Kuliner',
                'email'     => 'user@gmail.com',
                'password'  => password_hash('123456', PASSWORD_DEFAULT),
                'role'      => 'user',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}