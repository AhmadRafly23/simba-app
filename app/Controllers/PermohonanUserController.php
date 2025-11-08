<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\PermohonanBarangDetailModel;
use App\Models\PermohonanBarangModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class PermohonanUserController extends BaseController
{
    protected $permohonanBarangModel;
    protected $permohonanBarangDetailModel;
    protected $barangModel;

    public function __construct()
    {
        $this->permohonanBarangModel = new PermohonanBarangModel();
        $this->permohonanBarangDetailModel = new PermohonanBarangDetailModel();
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        return view('permohonan-user');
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

        // Gunakan nama tabel yang jelas untuk kolom sorting
        $columns = ['permohonan_barang.kd_permohonan', 'permohonan_barang.kd_permohonan', 'permohonan_barang.tanggal_permohonan', 'permohonan_barang.status', 'users.full_name'];

        // Ambil kolom dan arah sort dari DataTables
        $orderColumnIndex = $order[0]['column'] ?? 0;
        $orderDirection = $order[0]['dir'] ?? 'asc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'permohonan_barang.tanggal_permohonan';

        // Builder dengan join ke tabel satuan
        $builder = $this->permohonanBarangModel->builder();

        $builder->join('users', 'users.id_user = permohonan_barang.id_user_pengaju', 'left')
            ->where('permohonan_barang.status', 'pending');

        // Total semua data (sebelum filter)
        $totalRecords = $builder->countAllResults(false); // Jangan reset builder

        // Filter pencarian
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->where('permohonan_barang.status', 'pending')
                ->like('permohonan_barang.kd_barang', $searchValue)
                ->orLike('permohonan_barang.tanggal_permohonan', $searchValue)
                ->orLike('users.full_name', $searchValue)
                ->groupEnd();
        }

        // Total setelah filter
        $filteredRecords = $builder->countAllResults(false); // Jangan reset builder lagi

        // Tambahkan order dan limit
        $builder->orderBy($orderColumn, $orderDirection)
            ->limit($length, $start);

        // Ambil data dengan select
        $data = $builder->select('permohonan_barang.*, users.full_name')

            ->get()
            ->getResultArray();

        // Format data
        $no = $start + 1;
        foreach ($data as $i => $row) {
            $data[$i]['no'] = $no++;

            $data[$i]['aksi'] = '
            <button class="btn btn-outline-primary btn-sm btn-approve" data-id="' . esc($row['kd_permohonan']) . '">
                <i class="bi bi-check-circle"></i> Tinjau
            </button>';
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            csrf_token() => csrf_hash(),
        ]);
    }

    public function approve()
    {
        $db = \Config\Database::connect();

        $kdPermohonan = $this->request->getPost('kodePermohonan');
        $status = $this->request->getPost('status');
        $catatan = $this->request->getPost('catatanApproval');
        $lastUpdated = $this->request->getPost('lastUpdated');

        if (!in_array($status, ['disetujui', 'ditolak'])) {
            return redirect()->back()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => ['Status tidak valid. Pilih disetujui atau ditolak'],
            ]);
        }

        $permohonan = $this->permohonanBarangModel->find($kdPermohonan);

        if (!$permohonan) {
            return redirect()->back()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => ['Permohonan tidak ditemukan'],
            ]);
        }

        if ($lastUpdated && $lastUpdated !== $permohonan['updated_at']) {
            return redirect()->back()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => ['Data telah diperbarui oleh orang lain. Silakan muat ulang halaman'],
            ]);
        }

        if ($permohonan['status'] !== 'pending') {
            return redirect()->back()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => ['Permohonan sudah diproses sebelumnya'],
            ]);
        }

        // Ambil detail barang yang dimohonkan
        $detailPermohonan = $this->permohonanBarangDetailModel
            ->select('*')
            ->where('permohonan_barang_detail.kd_permohonan', $kdPermohonan)
            ->get()
            ->getResultArray();

        if ($status === 'disetujui') {
            foreach ($detailPermohonan as $detail) {
                $barang = $this->barangModel->select('*')->where('kd_barang', $detail['kd_barang'])->get()->getRow();

                if (!$barang) {
                    return redirect()->back()->with('error', [
                        'title' => 'Gagal Disimpan',
                        'texts' => ['Barang dengan ID ' . $detail['kd_barang'] . ' tidak ditemukan'],
                    ]);
                }

                if ($barang->stock < $detail['jumlah']) {
                    return redirect()->back()->with('error', [
                        'title' => 'Gagal Disimpan',
                        'texts' => ['Stok barang "' . $barang->nama_barang . '" tidak mencukupi'],
                    ]);
                }
            }
        }

        try {
            $db->transStart();

            // Update status permohonan
            $this->permohonanBarangModel->update($kdPermohonan, [
                'status'           => $status,
                'id_user_approval' => session()->get('user_id'),
                'catatan'          => $catatan,
            ]);

            // Jika disetujui, kurangi stok barang
            if ($status === 'disetujui') {
                foreach ($detailPermohonan as $detail) {
                    $this->barangModel->builder()
                        ->set('stock', 'stock - ' . $detail['jumlah'], false)
                        ->where('kd_barang', $detail['kd_barang'])
                        ->update();
                }
            }

            $db->transComplete();

            return redirect()->to('/permohonan-user')->with('success', [
                'title' => 'Berhasil',
                'text'  => 'Permintaan berhasil di' . ($status === 'disetujui' ? 'setujui' : 'tolak'),
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => ['Terjadi kesalahan saat menyimpan data. Silakan coba lagi'],
            ]);
        }
    }
}
