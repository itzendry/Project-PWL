<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KulinerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'    => 2,
                'nama'       => 'Bakso Pak Kumis',
                'deskripsi'  => 'Bakso urat legendaris dengan kuah kaldu sapi asli. Porsi jumbo dengan harga terjangkau.',
                'alamat'     => 'Jl. Merdeka No. 45, Jakarta Pusat',
                'kategori'   => 'Makanan',
                'gambar'     => 'bakso-pak-kumis.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'nama'       => 'Sate Taichan Goreng',
                'deskripsi'  => 'Sate ayam dengan sambal pedas khas. Bisa digoreng atau dibakar.',
                'alamat'     => 'Jl. Sudirman No. 12, Bandung',
                'kategori'   => 'Makanan',
                'gambar'     => 'sate-taichan.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'nama'       => 'Nasi Goreng Spesial',
                'deskripsi'  => 'Nasi goreng dengan telur mata sapi, ayam suwir, dan kerupuk.',
                'alamat'     => 'Jl. Asia Afrika No. 20, Jakarta Selatan',
                'kategori'   => 'Makanan',
                'gambar'     => 'nasi-goreng.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'nama'       => 'Es Cendol Durian',
                'deskripsi'  => 'Minuman segar cendol dengan topping durian asli Medan.',
                'alamat'     => 'Jl. Malioboro No. 8, Yogyakarta',
                'kategori'   => 'Minuman',
                'gambar'     => 'es-cendol.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'    => 2,
                'nama'       => 'Es Teh Susu Boba',
                'deskripsi'  => 'Teh susu kekinian dengan boba kenyal dan gula aren.',
                'alamat'     => 'Jl. Braga No. 15, Bandung',
                'kategori'   => 'Minuman',
                'gambar'     => 'boba.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('kuliner')->insertBatch($data);
    }
}