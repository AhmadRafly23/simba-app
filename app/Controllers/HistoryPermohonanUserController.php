<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PermohonanBarangDetailModel;
use App\Models\PermohonanBarangModel;
use CodeIgniter\HTTP\ResponseInterface;

class HistoryPermohonanUserController extends BaseController
{
    protected $permohonanBarangModel;
    protected $permohonanBarangDetailModel;
    protected $session;

    public function __construct()
    {
        $this->permohonanBarangModel = new PermohonanBarangModel();
        $this->permohonanBarangDetailModel = new PermohonanBarangDetailModel();
        $this->session = session();
    }

    public function index()
    {
        return view('history-permohonan-user');
    }

    public function list()
    {
        $request = service('request');
        $post = $request->getPost();

        $draw = intval($post['draw']);
        $start = intval($post['start']);
        $length = intval($post['length']);
        $searchValue = $post['search']['value'] ?? '';
        $order = $request->getPost('order');

        // Kolom untuk sorting
        $columns = ['permohonan_barang.kd_permohonan', 'permohonan_barang.kd_permohonan', 'permohonan_barang.tanggal_permohonan'];
        $orderColumnIndex = $order[0]['column'] ?? 0;
        $orderDirection = $order[0]['dir'] ?? 'desc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'permohonan_barang.tanggal_permohonan';

        $userId = $this->session->get('user_id');

        // === Builder untuk Total Records ===
        $totalBuilder = $this->permohonanBarangModel->builder();
        $totalBuilder->where('permohonan_barang.status', 'disetujui');
        $totalRecords = $totalBuilder->countAllResults();

        // === Builder untuk Filtered Records ===
        $filteredBuilder = $this->permohonanBarangModel->builder();
        $filteredBuilder->where('permohonan_barang.status', 'disetujui');

        if (!empty($searchValue)) {
            $filteredBuilder->groupStart()
                ->like('permohonan_barang.kd_permohonan', $searchValue)
                ->orLike('permohonan_barang.tanggal_permohonan', $searchValue)
                ->groupEnd();
        }

        $filteredRecords = $filteredBuilder->countAllResults();

        // === Builder untuk Ambil Data ===
        $dataBuilder = $this->permohonanBarangModel->builder();
        $dataBuilder->select('permohonan_barang.kd_permohonan, permohonan_barang.tanggal_permohonan, permohonan_barang.status');
        $dataBuilder->where('permohonan_barang.status', 'disetujui');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('permohonan_barang.kd_permohonan', $searchValue)
                ->orLike('permohonan_barang.tanggal_permohonan', $searchValue)
                ->groupEnd();
        }

        $dataBuilder->orderBy($orderColumn, $orderDirection)
            ->limit($length, $start);

        $data = $dataBuilder->get()->getResultArray();

        // Format data
        $no = $start + 1;
        foreach ($data as $i => $row) {
            $data[$i]['no'] = $no++;

            $data[$i]['aksi'] = '
            <div class="d-flex justify-content-center gap-2">
                <a class="btn btn-sm btn-primary rounded-5 btn-detail" data-id="' . esc($row['kd_permohonan']) . '">
                    <i class="bi bi-eye"></i>
                </a>
            </div>';
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            csrf_token() => csrf_hash(),
        ]);
    }

    public function detail($kd_permohonan)
    {
        $header = $this->permohonanBarangModel
            ->select('permohonan_barang.*, users.full_name as pengaju, approval.full_name as approval_by')
            ->join('users', 'users.id_user = permohonan_barang.id_user_pengaju', 'left')
            ->join('users as approval', 'approval.id_user = permohonan_barang.id_user_approval', 'left')
            ->where('permohonan_barang.kd_permohonan', $kd_permohonan)
            ->first();

        $details = $this->permohonanBarangDetailModel
            ->select('permohonan_barang_detail.*, barang.nama_barang, barang.satuan')
            ->join('barang', 'barang.kd_barang = permohonan_barang_detail.kd_barang')
            ->where('permohonan_barang_detail.kd_permohonan', $kd_permohonan)
            ->findAll();

        if (!$header) {
            return $this->response->setJSON([
                'error' => 'Permohonan tidak ditemukan',
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'header' => $header,
            'details' => $details,
        ])->setStatusCode(200);
    }
}
