<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login', ['title' => 'Login Admin']);
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $db    = \Config\Database::connect();
        $admin = $db->table('admin')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        if ($admin && password_verify($password, $admin['password'])) {
            session()->set([
                'admin_logged_in' => true,
                'admin_id'        => $admin['id'],
                'admin_nama'      => $admin['nama'],
            ]);
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->back()
            ->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin');
    }
}
