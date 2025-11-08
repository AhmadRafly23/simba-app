<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('profile');
    }

    public function updatePassword()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'old_password' => [
                'label'  => 'Password Lama',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} tidak boleh kosong',
                ]
            ],
            'new_password' => [
                'label'  => 'Password Baru',
                'rules'  => 'required|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/]',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                    'regex_match' => '{field} harus mengandung huruf besar, huruf kecil, angka, dan simbol minimal 8 karakter',
                ]
            ],
            'confirm_password' => [
                'label'  => 'Konfirmasi Password',
                'rules'  => 'required|matches[new_password]',
                'errors' => [
                    'required'   => '{field} tidak boleh kosong',
                    'matches'    => '{field} harus sama dengan password baru',
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            $message = [
                'title' => 'Gagal Disimpan',
                'texts'  => $validation->getErrors(),
            ];

            return redirect()->back()->withInput()->with('error', $message);
        }

        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $old = $this->request->getPost('old_password');
        $new = $this->request->getPost('new_password');
        $confirm = $this->request->getPost('confirm_password');

        if (!password_verify($old, $user['password'])) {
            $message = [
                'title' => 'Gagal Disimpan',
                'texts'  => ['Password lama tidak sesuai'],
            ];
            return redirect()->back()->with('error', $message);
        }

        $this->userModel->update($userId, ['password' => password_hash($new, PASSWORD_DEFAULT)]);

        return redirect()->to('/profile')->with('success', [
            'title' => 'Berhasil Disimpan',
            'text'  => 'Password berhasil diubah',
        ]);
    }

    function updateAvatar()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'avatar' => [
                'label'  => 'Avatar',
                'rules'  => 'uploaded[avatar]|max_size[avatar,1024]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded'   => '{field} harus diunggah',
                    'max_size'   => '{field} maksimal 1MB',
                    'is_image'   => '{field} harus berupa gambar',
                    'mime_in'    => '{field} harus berupa file JPG, JPEG, atau PNG',
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            $message = [
                'title' => 'Gagal Disimpan',
                'texts'  => $validation->getErrors(),
            ];
            return redirect()->back()->withInput()->with('error', $message);
        }

        $userId = session()->get('user_id');
        $file = $this->request->getFile('avatar');

       //Jika sudah ada avatar sebelumnya, hapus file tersebut
        $user = $this->userModel->find($userId);
        if ($user['avatar'] && file_exists(WRITEPATH . 'uploads/' . $user['avatar'])) {
            unlink(WRITEPATH . 'uploads/' . $user['avatar']);
        }
        //Pindahkan file yang diunggah ke direktori uploads
        $fileName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads', $fileName);

        //Update data user dengan nama file avatar baru
        $this->userModel->update($userId, ['avatar' => $fileName]);

        $mesage = [
            'title' => 'Berhasil Disimpan',
            'text'  => 'Avatar berhasil diubah',
        ];  

        return redirect()->to('/profile')->with('success', $mesage);
    }
}
