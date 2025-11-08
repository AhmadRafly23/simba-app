<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PermohonanBarangModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    protected $barangModel;
    protected $userModel;
    protected $permohonanBarangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->userModel = new UserModel();
        $this->permohonanBarangModel = new PermohonanBarangModel();

        helper('role');
    }

    public function index()
    {
        $data = [];

        if(hasRole(1)){
            // Ambil data barang
            $data['barang'] = $this->barangModel->countAllResults();

            // Ambil data permohonan barang yang belum disetujui
            $data['permohonan'] = $this->permohonanBarangModel->where('status', 'disetujui')->countAllResults();
        }else if (hasRole(2)) {
            // Ambil data barang
            $data['barang'] = $this->barangModel->countAllResults();

            // Ambil data permohonan barang yang belum diproses
            $data['permohonan'] = $this->permohonanBarangModel->where('status', 'pending')->countAllResults();

            // Ambil data user
            $data['user'] = $this->userModel->countAllResults();
        } else if (hasRole(3)) {
            // Ambil data permohonan barang yang belum diproses
            $data['permohonan'] = $this->permohonanBarangModel
                ->where('id_user_pengaju', session()->get('user_id'))
                ->countAllResults();

            // Ambil data permohonan barang yang diapprove
            $data['permohonan_approved'] = $this->permohonanBarangModel
                ->where('status', 'disetujui')
                ->where('id_user_pengaju', session()->get('user_id'))
                ->countAllResults();

            // Ambil data permohonan barang yang ditolak
            $data['permohonan_rejected'] = $this->permohonanBarangModel
                ->where('status', 'ditolak')
                ->where('id_user_pengaju', session()->get('user_id'))
                ->countAllResults();
        }

        return view('dashboard/dashboard', ['data' => $data]);
    }
}
