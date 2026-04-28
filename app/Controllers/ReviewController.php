<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ReviewModel;

class ReviewController extends BaseController
{
    protected $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        helper('form');
    }

    public function store()
    {
        if (!session()->get('id_user')) {
            return redirect()->to('/login');
        }

        $kulinerId = $this->request->getPost('kuliner_id');

        $rules = [
            'rating'   => 'required|integer|greater_than[0]|less_than[6]',
            'komentar' => 'required|min_length[3]|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->save([
            'user_id'    => session()->get('id_user'),
            'kuliner_id' => $kulinerId,
            'rating'     => $this->request->getPost('rating'),
            'komentar'   => $this->request->getPost('komentar'),
        ]);

        session()->setFlashdata('success', 'Review berhasil ditambahkan!');
        return redirect()->to('/kuliner/' . $kulinerId);
    }

    public function delete($id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            return redirect()->back();
        }

        if (session()->get('role') !== 'admin' && session()->get('id_user') != $review['user_id']) {
            return redirect()->to('/access-denied');
        }

        $kulinerId = $review['kuliner_id'];
        $this->reviewModel->delete($id);

        session()->setFlashdata('success', 'Review berhasil dihapus!');
        return redirect()->to('/kuliner/' . $kulinerId);
    }
}