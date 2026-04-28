<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'review';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'kuliner_id', 'rating', 'komentar'];
    
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    
    protected $validationRules  = [
        'rating'   => 'required|integer|greater_than[0]|less_than[6]',
        'komentar' => 'required|min_length[3]|max_length[1000]',
    ];

    public function getReviewByKuliner($kulinerId)
    {
        return $this->select('review.*, users.nama as user_nama')
                    ->join('users', 'users.id = review.user_id')
                    ->where('kuliner_id', $kulinerId)
                    ->orderBy('review.created_at', 'DESC')
                    ->findAll();
    }

    public function getAverageRating($kulinerId)
    {
        $result = $this->selectAvg('rating')
                       ->where('kuliner_id', $kulinerId)
                       ->first();
        return round($result['rating'] ?? 0, 1);
    }

    public function getTotalReview($kulinerId)
    {
        return $this->where('kuliner_id', $kulinerId)->countAllResults();
    }
}