<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangMasukModel;
use App\Models\BarangModel;

class BarangMasukController extends BaseController
{
    protected $barangMasukModel;
    protected $barangModel;

    public function __construct()
    {
        $this->barangMasukModel = new BarangMasukModel();
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        $data = [
            'isButton' => true,
            'buttonLink' => 'barang-masuk/tambah',
        ];

        return view('barang-masuk/index', $data);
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
        $columns = ['barang_masuk.id_barang_masuk', 'barang_masuk.kd_barang', 'barang_masuk.jumlah', 'barang_masuk.tanggal_barang_masuk', 'users.full_name'];

        // Ambil kolom dan arah sort dari DataTables
        $orderColumnIndex = $order[0]['column'] ?? 0;
        $orderDirection = $order[0]['dir'] ?? 'desc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'barang_masuk.tanggal_barang_masuk';

        // Builder dengan join ke tabel satuan
        $builder = $this->barangMasukModel->builder();

        $builder->join('users', 'users.id_user = barang_masuk.id_user_input', 'left');

        // Total semua data (sebelum filter)
        $totalRecords = $builder->countAllResults(false); // Jangan reset builder

        // Filter pencarian
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('barang_masuk.kd_barang', $searchValue)
                ->orLike('barang_masuk.tanggal_barang_masuk', $searchValue)
                ->orLike('users.full_name', $searchValue)
                ->groupEnd();
        }

        // Total setelah filter
        $filteredRecords = $builder->countAllResults(false); // Jangan reset builder lagi

        // Tambahkan order dan limit
        $builder->orderBy($orderColumn, $orderDirection)
            ->limit($length, $start);

        // Ambil data dengan select
        $data = $builder->select('barang_masuk.*, users.full_name')
            ->get()
            ->getResultArray();

        // Format data
        $no = $start + 1;
        foreach ($data as $key => $row) {
            $data[$key]['no'] = $no++;
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            csrf_token() => csrf_hash(),
        ]);
    }

    public function tambah()
    {
        return view('barang-masuk/tambah-barang-masuk');
    }

    public function simpan()
    {
        $kd_barang = strip_tags($this->request->getPost('barang'));
        $jumlah = strip_tags($this->request->getPost('jumlah_masuk'));
        $jumlah = (int) $jumlah;
        $tanggal = strip_tags($this->request->getPost('tanggal_masuk'));


        // Validasi sederhana
        if (!$kd_barang || $jumlah <= 0) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal disimpan',
                'text'  => 'Barang dan jumlah masuk tidak boleh kosong atau kurang dari 1'
            ]);
        }

        // Simpan ke tabel barang_masuk
        $result = $this->barangMasukModel->insert([
            'kd_barang' => $kd_barang,
            'jumlah' => $jumlah,
            'tanggal_barang_masuk' => $tanggal,
            'id_user_input' => session()->get('user_id'),
        ]);

        if (!$result) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal disimpan',
                'text'  => 'Terjadi kesalahan saat menyimpan data barang masuk'
            ]);
        }

        // Update stock di tabel barang
        $resultUpdate =  $this->barangModel
            ->where('kd_barang', $kd_barang)
            ->set('stock', 'stock + ' . $jumlah, false) // false = biar tidak escape sebagai string
            ->update();

        if (!$resultUpdate) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal disimpan',
                'text'  => 'Terjadi kesalahan saat memperbarui stok barang'
            ]);
        }

        return redirect()->to('/barang-masuk')->with('success', [
            'title' => 'Sukses',
            'text'  => 'Data barang masuk berhasil disimpan'
        ]);
    }
}
