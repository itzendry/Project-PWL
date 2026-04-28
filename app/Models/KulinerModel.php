<?php

namespace App\Models;

use CodeIgniter\Model;

class KulinerModel extends Model
{
    protected $table            = 'kuliner';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'nama', 'deskripsi', 'alamat', 'kategori', 'gambar'];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    
    protected $validationRules  = [
        'nama'      => 'required|min_length[3]|max_length[150]',
        'alamat'    => 'required|min_length[5]|max_length[255]',
        'kategori'  => 'required',
        'deskripsi' => 'permit_empty|max_length[1000]',
    ];

    public function getUserName()
    {
        return $this->select('kuliner.*, users.nama as user_nama')
                    ->join('users', 'users.id = kuliner.user_id')
                    ->orderBy('kuliner.created_at', 'DESC')
                    ->findAll();
    }
}