<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PermohonanBarangModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanPermohonanController extends BaseController
{
    protected $permohonanBarangModel;
    
    public function __construct()
    {
        $this->permohonanBarangModel = new PermohonanBarangModel();
    }

    public function index()
    {
        return view('laporan-permohonan');
    }

    public function permintaan()
    {
        $request = service('request');
        $tglAwal = $request->getGet('tgl_awal');
        $tglAkhir = $request->getGet('tgl_akhir');

        if (!$tglAwal || !$tglAkhir) {
            return $this->response->setJSON([
                'draw' => intval($request->getGet('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $model = $this->permohonanBarangModel;

        // Konversi format tanggal ke Y-m-d (jika perlu)
        $startDate = date('Y-m-d', strtotime($tglAwal));
        $endDate = date('Y-m-d', strtotime($tglAkhir));

        $builder = $model->builder()
            ->select('permohonan_barang.kd_permohonan, permohonan_barang.tanggal_permohonan, barang.nama_barang, permohonan_barang_detail.jumlah, barang.satuan, users.full_name as pengaju')
            ->join('permohonan_barang_detail', 'permohonan_barang_detail.kd_permohonan = permohonan_barang.kd_permohonan')
            ->join('barang', 'barang.kd_barang = permohonan_barang_detail.kd_barang')
            ->join('users', 'users.id_user = permohonan_barang.id_user_pengaju')
            ->where('permohonan_barang.status', 'disetujui')
            ->where('permohonan_barang.tanggal_permohonan >=', $startDate)
            ->where('permohonan_barang.tanggal_permohonan <=', $endDate);

        // DataTables parameters
        $draw = intval($request->getGet('draw'));
        $start = intval($request->getGet('start'));
        $length = intval($request->getGet('length'));

        $totalRecords = $builder->countAllResults(false);
        $data = $builder->limit($length, $start)->get()->getResult();

        $result = [];
        $no = $start + 1;
        foreach ($data as $row) {
            $result[] = [
                'no' => $no++,
                'kd_permintaan' => $row->kd_permohonan,
                'tanggal' => $row->tanggal_permohonan,
                'nama_barang' => $row->nama_barang,
                'jumlah' => $row->jumlah,
                'satuan' => $row->satuan,
                'pengaju' => $row->pengaju,
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $result
        ]);
    }

    public function exportExcel()
    {
        $request = service('request');
        $tglAwal = $request->getGet('tgl_awal');
        $tglAkhir = $request->getGet('tgl_akhir');

        $model = $this->permohonanBarangModel;

        $startDate = date('Y-m-d', strtotime($tglAwal));
        $endDate = date('Y-m-d', strtotime($tglAkhir));

        $data = $model->builder()
            ->select('permohonan_barang.kd_permohonan, permohonan_barang.tanggal_permohonan, barang.nama_barang, permohonan_barang_detail.jumlah, barang.satuan, users.full_name as pengaju')
            ->join('permohonan_barang_detail', 'permohonan_barang_detail.kd_permohonan = permohonan_barang.kd_permohonan')
            ->join('barang', 'barang.kd_barang = permohonan_barang_detail.kd_barang')
            ->join('users', 'users.id_user = permohonan_barang.id_user_pengaju')
            ->where('permohonan_barang.status', 'disetujui')
            ->where('permohonan_barang.tanggal_permohonan >=', $startDate)
            ->where('permohonan_barang.tanggal_permohonan <=', $endDate)
            ->get()
            ->getResult();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // === Style Definitions ===
        $titleStyle = [
            'font' => ['bold' => true, 'size' => 14],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $headerStyle = [
            'font' => ['bold' => true, 'size' => 12],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFC000'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];

        $bodyStyle = [
            'font' => ['size' => 12],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];

        // === Title Row ===
        $judul = 'Laporan Permohonan Disetujui ' . date('d-m-Y', strtotime($tglAwal)) . ' sampai ' . date('d-m-Y', strtotime($tglAkhir));
        $sheet->setCellValue('A1', $judul);
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->applyFromArray($titleStyle);

        // === Header Row (Row 3) ===
        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Kode Permintaan');
        $sheet->setCellValue('C3', 'Tanggal Permintaan');
        $sheet->setCellValue('D3', 'Nama Barang');
        $sheet->setCellValue('E3', 'Jumlah');
        $sheet->setCellValue('F3', 'Satuan');
        $sheet->setCellValue('G3', 'Pengaju');
        $sheet->getStyle('A3:G3')->applyFromArray($headerStyle);

        // === Data Rows (start from row 4) ===
        $row = 4;
        $no = 1;
        foreach ($data as $d) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d->kd_permohonan);
            $sheet->setCellValue('C' . $row, date('d-m-Y', strtotime($d->tanggal_permohonan)));
            $sheet->setCellValue('D' . $row, $d->nama_barang);
            $sheet->setCellValue('E' . $row, $d->jumlah);
            $sheet->setCellValue('F' . $row, $d->satuan);
            $sheet->setCellValue('G' . $row, $d->pengaju);
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray($bodyStyle);
            $row++;
        }

        // === Set Column Widths ===
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // === Output as Excel File ===
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="laporan_permohonan.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
