<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'    => 1,
                'kuliner_id' => 1,
                'rating'     => 5,
                'komentar'   => 'Bakso terenak! Porsinya besar, kuahnya gurih banget.',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 1,
                'kuliner_id' => 2,
                'rating'     => 4,
                'komentar'   => 'Pedasnya nampol! Sambalnya juara.',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'kuliner_id' => 1,
                'rating'     => 5,
                'komentar'   => 'Harga ramah di kantong, rasa bintang 5!',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'kuliner_id' => 3,
                'rating'     => 4,
                'komentar'   => 'Segar banget, duriannya asli!',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('review')->insertBatch($data);
    }
}