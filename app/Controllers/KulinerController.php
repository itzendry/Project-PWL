<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KulinerModel;
use App\Models\ReviewModel;

class KulinerController extends BaseController
{
    protected $kulinerModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->kulinerModel = new KulinerModel();
        $this->reviewModel = new ReviewModel();
        helper('form');
    }

    public function index()
    {
        $data = [
            'title'    => 'Daftar Kuliner',
            'kuliner'  => $this->kulinerModel->getUserName(),
            'user'     => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role'),
            ]
        ];

        return view('kuliner/index', $data);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/access-denied');
        }

        $data = [
            'title'  => 'Tambah Kuliner Baru',
            'errors' => null,
            'user'   => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role'),
            ]
        ];

        return view('kuliner/create', $data);
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/access-denied');
        }

        $rules = [
            'nama'      => 'required|min_length[3]|max_length[150]',
            'alamat'    => 'required|min_length[5]|max_length[255]',
            'kategori'  => 'required',
            'deskripsi' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->kulinerModel->save([
            'user_id'   => session()->get('id_user'),
            'nama'      => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'alamat'    => $this->request->getPost('alamat'),
            'kategori'  => $this->request->getPost('kategori'),
            'gambar'    => 'default.jpg',
        ]);

        session()->setFlashdata('success', 'Kuliner berhasil ditambahkan!');
        return redirect()->to('/kuliner');
    }

    public function detail($id)
    {
        $kuliner = $this->kulinerModel->find($id);

        if (!$kuliner) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'        => $kuliner['nama'],
            'kuliner'      => $kuliner,
            'reviews'      => $this->reviewModel->getReviewByKuliner($id),
            'avgRating'    => $this->reviewModel->getAverageRating($id),
            'totalReview'  => $this->reviewModel->getTotalReview($id),
            'user'         => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role'),
                'id'   => session()->get('id_user'),
            ],
            'errors'       => null,
        ];

        return view('kuliner/detail', $data);
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/access-denied');
        }

        $this->kulinerModel->delete($id);
        session()->setFlashdata('success', 'Kuliner berhasil dihapus!');
        return redirect()->to('/kuliner');
    }
}