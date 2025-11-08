<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\HistoryKodeBarangModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BarangController extends BaseController
{
    protected $barangModel;
    protected $historykodeBarangModel;
    protected $session;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->historykodeBarangModel = new HistoryKodeBarangModel();
        $this->session = session();
        helper('kode');
    }

    public function index()
    {
        $data = [
            'buttonLink' => '/master-data/barang/tambah',
            'isExport' => true,
            'exportLink' => '/master-data/barang/export',
        ];

        hasRole(2) ? $data['isButton'] = true : $data['isButton'] = false;

        return view('master/barang//index', $data);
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
        $columns = ['barang.kd_barang', 'barang.kd_barang', 'barang.nama_barang', 'barang.stock', 'barang.satuan'];

        // Ambil kolom dan arah sort dari DataTables
        $orderColumnIndex = $order[0]['column'] ?? 0;
        $orderDirection = $order[0]['dir'] ?? 'desc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'barang.kd_barang';

        // Builder dengan join ke tabel satuan
        $builder = $this->barangModel->builder();

        // Total semua data (sebelum filter)
        $totalRecords = $builder->countAllResults(false); // Jangan reset builder

        // Filter pencarian
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('barang.nama_barang', $searchValue)
                ->orLike('barang.kd_barang', $searchValue)
                ->orLike('barang.satuan', $searchValue)
                ->groupEnd();
        }

        // Total setelah filter
        $filteredRecords = $builder->countAllResults(false); // Jangan reset builder lagi

        // Tambahkan order dan limit
        $builder->orderBy($orderColumn, $orderDirection)
            ->limit($length, $start);

        // Ambil data dengan select
        $data = $builder->select('barang.kd_barang, barang.nama_barang, barang.stock, barang.satuan')
            ->get()
            ->getResultArray();

        // Format data
        $no = $start + 1;
        foreach ($data as $i => $row) {
            $data[$i]['no'] = $no++;

            if (hasRole(2)) {
                $data[$i]['aksi'] = '
        <div class="d-flex justify-content-center gap-2">
            <a href="' . site_url('master-data/barang/edit?kd_barang=' . $row['kd_barang']) . '" class="btn btn-sm btn-primary rounded-5">
                <i class="bi bi-pencil-square"></i>
            </a>
            <form action="' . site_url('master-data/barang/delete/' . $row['kd_barang']) . '" method="post" class="d-inline form-hapus-barang">
                ' . csrf_field() . '
                <button type="submit" class="btn btn-sm btn-danger rounded-5 btn-hapus-barang">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>';
            } else if (hasRole(1)) {
                $data[$i]['aksi'] = '
        <div class="d-flex justify-content-center gap-2">
            <a href="' . site_url('master-data/barang/detail?kd_barang=' . $row['kd_barang']) . '" class="btn btn-sm btn-primary rounded-5">
                <i class="bi bi-eye"></i>
            </a>
        </div>';
            }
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
        $data = [
            'generateKodeBarang' => generateKodeBarang(),
        ];

        return view('master/barang/tambah-barang', $data);
    }

    public function simpan()
    {
        $validation = \Config\Services::validation();
        $foto = $this->request->getFile('foto');

        $rules = [
            'kd_barang' => [
                'label'  => 'Kode Barang',
                'rules'  => 'required|is_unique[barang.kd_barang]',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                    'is_unique'   => '{field} sudah ada',
                ]
            ],
            'nama_barang' => [
                'label'  => 'Nama Barang',
                'rules'  => 'required|is_unique[barang.nama_barang]',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                    'is_unique'   => '{field} sudah ada',
                ]
            ],
            'satuan' => [
                'label'  => 'Satuan',
                'rules'  => 'required',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                ]
            ],
            'jenis_barang' => [
                'label'  => 'Jenis Barang',
                'rules'  => 'required',
                'errors' => [
                    'required'    => '{field} tidak boleh kosong',
                ]
            ],
        ];

        if ($foto->getError() === 0) {
            $rules['foto'] = [

                'label'  => 'Foto',
                'rules'  => 'max_size[foto,1024]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size'    => '{field} harus berukuran maksimal 1 MB',
                    'is_image'    => '{field} harus berupa gambar',
                    'mime_in'     => '{field} harus berupa file JPG atau PNG',
                ]
            ];
        }

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', ['title' => 'Gagal disimpan', 'texts' => $validation->getErrors()]);
            return redirect()->back()->withInput();
        }

        $newName = null;

        if ($foto->getError() === 0) {
            $newName = $foto->getRandomName();

            if ($foto->isValid() && !$foto->hasMoved()) {
                $foto->move(WRITEPATH . 'uploads', $newName);
            } else {
                return redirect()->back()->withInput()->with('error', ['title' => 'Gagal disimpan', 'texts' => 'Gagal mengunggah foto barang']);
            }
        }

        $data = [
            'kd_barang' => strip_tags($this->request->getPost('kd_barang')),
            'nama_barang' => strip_tags($this->request->getPost('nama_barang')),
            'jenis_barang' => strip_tags($this->request->getPost('jenis_barang')),
            'satuan' => strip_tags($this->request->getPost('satuan')),
            'image' => $newName,
        ];

        $historyData = [
            'kd_barang' => strip_tags($this->request->getPost('kd_barang')),
        ];

        $resultHistory = $this->historykodeBarangModel->insert($historyData);

        if ($resultHistory === false) {
            $message = [
                'title' => 'Gagal',
                'texts'  => 'Gagal menambahkan data barang',
            ];
            return redirect()->back()->withInput()->with('error', $message);
        }

        $result = $this->barangModel->insert($data);

        if ($result !== false) {
            $message = [
                'title' => 'Sukses',
                'text'  => 'Data Barang berhasil ditambahkan',
            ];

            return redirect()->to('/master-data/barang')->with('success', $message);
        } else {
            $message = [
                'title' => 'Gagal',
                'texts'  => 'Gagal menambahkan data barang',
            ];

            return redirect()->back()->withInput()->with('error', $message);
        }
    }

    public function export()
    {
        $model = $this->barangModel;
        $data = $model->select('*')->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headerStyle = [
            'font' => [
                'bold' => true,
                'size' => 12,
            ],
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

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Kode Barang');
        $sheet->setCellValue('C1', 'Nama Barang');
        $sheet->setCellValue('D1', 'Stok');
        $sheet->setCellValue('E1', 'Satuan');
        $sheet->getStyle('A1:E1')->applyFromArray($headerStyle);

        $row = 2;
        $no = 1;
        foreach ($data as $d) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['kd_barang']);
            $sheet->setCellValue('C' . $row, $d['nama_barang']);
            $sheet->setCellValue('D' . $row, $d['stock']);
            $sheet->setCellValue('E' . $row, $d['satuan']);
            $sheet->getStyle("A{$row}:E{$row}")->applyFromArray($bodyStyle);
            $row++;
        }

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="data_barang.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function edit()
    {
        $kd_barang = $this->request->getGet('kd_barang');
        $barang = $this->barangModel->where('kd_barang', $kd_barang)->first();

        if (!$barang) {
            return redirect()->to('/master-data/barang')->with('error', [
                'title' => 'Gagal',
                'texts' => 'Data barang tidak ditemukan',
            ]);
        }

        return view('master/barang/edit-barang', [
            'barang' => $barang
        ]);
    }


    public function update($kd_barang)
    {
        $barang = $this->barangModel->where('kd_barang', $kd_barang)->first();

        if (!$barang) {
            return redirect()->to('/master-data/barang')->with('error', [
                'title' => 'Gagal',
                'texts' => 'Data barang tidak ditemukan',
            ]);
        }

        $validation = \Config\Services::validation();

        $rules = [
            'nama_barang'   => 'required',
            'jenis_barang'  => 'required',
            'satuan'        => 'required',
            'foto'          => 'is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,1024]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $foto = $this->request->getFile('foto');
        $fotoBaru = $barang['image'];

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama
            if ($barang['image'] && file_exists(WRITEPATH . 'uploads/' . $barang['image'])) {
                unlink(WRITEPATH . 'uploads/' . $barang['image']);
            }

            $newName = $foto->getRandomName();
            $foto->move('uploads/', $newName);
            $fotoBaru = $newName;
        }

        $data = [
            'nama_barang'   => strip_tags($this->request->getPost('nama_barang')),
            'jenis_barang'  => strip_tags($this->request->getPost('jenis_barang')),
            'satuan'        => strip_tags($this->request->getPost('satuan')),
            'image'         => $fotoBaru,
        ];

        $result = $this->barangModel->where('kd_barang', $kd_barang)->set($data)->update();

        if ($result === false) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal disimpan',
                'texts' => 'Gagal memperbarui data barang',
            ]);
        }

        return redirect()->to('/master-data/barang')->with('success', [
            'title' => 'Sukses',
            'text'  => 'Data barang berhasil diperbarui',
        ]);
    }

    public function delete($kd_barang)
    {
        $barang = $this->barangModel->where('kd_barang', $kd_barang)->first();

        if (!$barang) {
            return redirect()->to('/master-data/barang')->with('error', [
                'title' => 'Gagal',
                'texts' => 'Data barang tidak ditemukan',
            ]);
        }

        // Hapus file foto jika ada
        if (!empty($barang['image'])) {
            $fotoPath = WRITEPATH . 'uploads/' . $barang['image'];
            if (file_exists($fotoPath)) {
                unlink(WRITEPATH . 'uploads/' . $barang['image']);
            }
        }

        // Hapus data dari database
        $this->barangModel->where('kd_barang', $kd_barang)->delete();

        return redirect()->to('/master-data/barang')->with('success', [
            'title' => 'Sukses',
            'text'  => 'Data barang berhasil dihapus',
        ]);
    }

    public function search()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $page = (int)$this->request->getGet('page') ?: 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $builder = new BarangModel();
        $query = $builder->select('kd_barang, nama_barang')
            ->limit($limit, $offset)
            ->get();

        $items = [];
        foreach ($query->getResult() as $row) {
            $items[] = [
                'id' => $row->kd_barang,
                'text' => $row->nama_barang
            ];
        }

        return $this->response->setJSON([
            'items' => $items,
            'hasMore' => count($items) === $limit
        ]);
    }

    public function getStok($kdBarang)
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $barang = $this->barangModel->find($kdBarang);

        if (!$barang) {
            return $this->response->setJSON(['stok' => 0]);
        }

        return $this->response->setJSON(['stok' => $barang['stock']]);
    }

    public function detail()
    {
        $kd_barang = $this->request->getGet('kd_barang');

        // Ambil data barang dari model berdasarkan ID
        $barang = $this->barangModel
            ->select('*')
            ->where('kd_barang', $kd_barang)
            ->first();

        if (!$barang) {
            return redirect()->to('/barang')->with('error', [
                'title' => 'Gagal',
                'texts' => 'Data barang tidak ditemukan',
            ]);
        }

        // Tampilkan view dengan data barang
        return view('master/barang/detail-barang', [
            'barang' => $barang
        ]);
    }
}
