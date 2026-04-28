<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper('form');
    }

    public function login()
    {
        $data = [
            'title' => 'Login',
            'error' => null,
            'error_type' => null
        ];
        
        if (session()->get('id_user')) {
            return redirect()->to($this->getDashboardUrl());
        }

        return view('auth/login', $data);
    }

    public function processLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        $errors = [
            'email' => [
                'required'    => 'Email harus diisi!',
                'valid_email' => 'Format email tidak valid!',
            ],
            'password' => [
                'required'   => 'Password harus diisi!',
                'min_length' => 'Password minimal 6 karakter!',
            ],
        ];

        if (!$this->validate($rules, $errors)) {
            $data = [
                'title' => 'Login',
                'errors' => $this->validator->getErrors(),
                'error' => null,
                'error_type' => 'validation'
            ];
            return view('auth/login', $data);
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            $data = [
                'title' => 'Login',
                'error' => 'Login Gagal! Email tidak terdaftar.',
                'error_type' => 'email_not_found',
                'errors' => null,
                'old_email' => $email
            ];
            return view('auth/login', $data);
        }

        if (!password_verify($password, $user['password'])) {
            $data = [
                'title' => 'Login',
                'error' => 'Login Gagal! Password yang Anda masukkan salah.',
                'error_type' => 'wrong_password',
                'errors' => null,
                'old_email' => $email
            ];
            return view('auth/login', $data);
        }

        $sessionData = [
            'id_user' => $user['id'],
            'nama'    => $user['nama'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ];
        session()->set($sessionData);
        
        return redirect()->to($this->getDashboardUrl())
                        ->with('success', 'Login Berhasil! Selamat datang, ' . $user['nama'] . '!');
    }

    public function register()
    {
        $data = [
            'title' => 'Register',
            'errors' => null
        ];
        
        if (session()->get('id_user')) {
            return redirect()->to($this->getDashboardUrl());
        }

        return view('auth/register', $data);
    }

    public function processRegister()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ];

        $errors = [
            'nama' => [
                'required'   => 'Nama harus diisi!',
                'min_length' => 'Nama minimal 3 karakter!',
            ],
            'email' => [
                'required'    => 'Email harus diisi!',
                'valid_email' => 'Format email tidak valid!',
                'is_unique'   => 'Email sudah terdaftar! Gunakan email lain.',
            ],
            'password' => [
                'required'   => 'Password harus diisi!',
                'min_length' => 'Password minimal 6 karakter!',
            ],
        ];

        if (!$this->validate($rules, $errors)) {
            $data = [
                'title' => 'Register',
                'errors' => $this->validator->getErrors()
            ];
            return view('auth/register', $data);
        }

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ];

        $this->userModel->insert($data);

        return redirect()->to('/login')
                        ->with('success', 'Registrasi Berhasil! Silakan login dengan akun Anda.');
    }

    public function logout()
    {
        session()->destroy();
        
        return redirect()->to('/login')
                        ->with('success', 'Anda telah logout. Sampai jumpa lagi!');
    }

    public function accessDenied()
    {
        $data['title'] = 'Access Denied';
        return view('errors/access_denied', $data);
    }

    private function getDashboardUrl()
    {
        $role = session()->get('role');
        
        if ($role === 'admin') {
            return '/admin/dashboard';
        } else {
            return '/kuliner';
        }
    }
}