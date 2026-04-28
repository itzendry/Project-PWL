<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Admin - Lokasi Kuliner',
            'user'  => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role'),
            ]
        ];

        return view('admin/dashboard_admin', $data);
    }
}