<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('auth/register');
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'fullname' => [
                'label'  => 'Nama Lengkap',
                'rules'  => 'required',
                'errors' => [
                    'required'     => '{field} wajib diisi',
                ]
            ],
            'email' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'     => '{field} wajib diisi',
                    'valid_email'  => '{field} tidak valid',
                    'is_unique'    => '{field} sudah terdaftar'
                ]
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/]',
                'errors' => [
                    'required'     => '{field} wajib diisi',
                    'regex_match' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol minimal 8 karakter'
                ]
            ],
            'confirm_password' => [
                'label'  => 'Konfirmasi Password',
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => '{field} wajib diisi',
                    'matches'  => '{field} tidak sama dengan Password'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $validation->getErrors());
        }

        $userModel = new UserModel();

        $data = [
            'full_name' => strip_tags($this->request->getPost('fullname')),
            'email'     => strip_tags($this->request->getPost('email')),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'id_role'   => 3 
        ];

        if (!$userModel->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Gagal mendaftar, silakan coba lagi');
        }

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login');
    }
}
