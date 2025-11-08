<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\HistoryKodePermohonanModel;
use App\Models\PermohonanBarangDetailModel;
use App\Models\PermohonanBarangModel;

class PengajuanPermohonanController extends BaseController
{
    protected $barangModel;
    protected $permohonanBarangModel;
    protected $permohonanBarangDetailModel;
    protected $historyKodePermohonanModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->permohonanBarangModel = new PermohonanBarangModel();
        $this->permohonanBarangDetailModel = new PermohonanBarangDetailModel();
        $this->historyKodePermohonanModel = new HistoryKodePermohonanModel();
        helper('kode');
    }

    public function index()
    {
        $data = [
            'kd_permohonan' => generateKdPermintaan()
        ];

        return view('pengajuan-permohonan', $data);
    }

    public function simpan()
    {
        $kd_permohonan = $this->request->getPost('kd_permohonan');
        $barang_ids = $this->request->getPost('barang_id');
        $jumlahs    = $this->request->getPost('jumlah');
        $tanggal    = $this->request->getPost('tanggal_permohonan');

        if (
            !is_array($barang_ids) || empty($barang_ids) ||
            !is_array($jumlahs) || empty($jumlahs) ||
            !$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)
        ) {
            $message = [
                'title' => 'Gagal Disimpan',
                'texts' => ['Data permohonan tidak lengkap atau tidak valid'],
            ];

            return redirect()->back()->withInput()->with('error', $message);
        }

        // Validasi lanjutan: pastikan jumlah barang dan id seimbang
        if (count($barang_ids) !== count($jumlahs)) {
            $message = [
                'title' => 'Gagal Disimpan',
                'texts' => ['Jumlah barang dan jumlah permintaan tidak sesuai'],
            ];

            return redirect()->back()->withInput()->with('error', $message);
        }

        // Validasi per barang: tidak boleh duplikat dan jumlah minimal 1
        $seen = [];
        foreach ($barang_ids as $i => $barang_id) {
            if (in_array($barang_id, $seen)) {
                $message = [
                    'title' => 'Gagal Disimpan',
                    'texts' => ['Barang tidak boleh duplikat dalam permohonan'],
                ];

                return redirect()->back()->withInput()->with('error', $message);
            }
            $seen[] = $barang_id;

            if (!is_numeric($jumlahs[$i]) || $jumlahs[$i] < 1) {
                $message = [
                    'title' => 'Gagal Disimpan',
                    'texts' => ['Jumlah tidak valid'],
                ];

                return redirect()->back()->withInput()->with('error', $message);
            }

            // Optional: validasi stok cukup
            $stok = $this->barangModel->find($barang_id)['stock'] ?? 0;
            if ($stok < $jumlahs[$i]) {
                $message = [
                    'title' => 'Gagal Disimpan',
                    'texts' => ["Stok untuk barang ID $barang_id tidak mencukupi"],
                ];

                return redirect()->back()->withInput()->with('error', $message);
            }
        }

        $tanggal = $tanggal ?? date('Y-m-d');

        try {
            // Simpan master
            $permohonanSaved = $this->permohonanBarangModel->insert([
                'kd_permohonan'      => $kd_permohonan,
                'id_user_pengaju'    => session()->get('user_id'),
                'tanggal_permohonan' => $tanggal,
                'status'             => 'pending',
            ]);

            if ($permohonanSaved === false) {
                throw new \Exception('Gagal menyimpan data permohonan');
            }

            // Simpan history
            $historySaved = $this->historyKodePermohonanModel->insert([
                'kd_permohonan' => $kd_permohonan,
            ]);

            if ($historySaved === false) {
                throw new \Exception('Gagal menyimpan riwayat permohonan');
            }

            // Simpan detail
            foreach ($barang_ids as $i => $barang_id) {
                $detailSaved = $this->permohonanBarangDetailModel->insert([
                    'kd_permohonan' => $kd_permohonan,
                    'kd_barang'     => $barang_id,
                    'jumlah'        => $jumlahs[$i],
                ]);

                if ($detailSaved === false) {
                    throw new \Exception("Gagal menyimpan detail untuk barang ID $barang_id");
                }
            }

            return redirect()->to('/pengajuan-permohonan')->with('success', [
                'title' => 'Sukses Disimpan',
                'text' => 'Permohonan berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal Disimpan',
                'texts' => [$e->getMessage()]
            ]);
        }
    }
}
