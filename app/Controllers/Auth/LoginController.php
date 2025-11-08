<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                    'valid_email' => '{field} tidak valid',
                ]
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah');
        }

        // Simpan data user ke session
        session()->set([
            'user_id'    => $user['id_user'],
            'user_name'  => $user['full_name'],
            'user_email' => $user['email'],
            'user_role'  => $user['id_role'],
            'logged_in'  => true,
        ]);

        $message = [
            'title' => 'Berhasil Login!',
            'text'  => 'Selamat datang di Sistem Informasi Manajemen Barang (SIMBA). Silakan mulai menggunakan sistem',
        ];

        return redirect()->to('/dashboard')->with('success', $message);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
