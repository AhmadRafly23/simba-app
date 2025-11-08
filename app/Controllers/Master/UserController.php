<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = model('UserModel');
    }

    public function index()
    {
        $data = [
            'isButton' => true,
            'buttonLink' => '/master-data/user/tambah',
            'isExport' => true,
            'exportLink' => '/master-data/user/export',
        ];

        return view('master/user/index', $data);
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
        $columns = ['users.id_user', 'users.full_name', 'users.email', 'roles.nama_role'];

        // Ambil kolom dan arah sort dari DataTables
        $orderColumnIndex = $order[0]['column'] ?? 0;
        $orderDirection = $order[0]['dir'] ?? 'asc';
        $orderColumn = $columns[$orderColumnIndex] ?? 'users.id_user';

        // Builder dengan join ke tabel satuan
        $builder = $this->userModel->builder();

        $builder->join('roles', 'roles.id_role = users.id_role', 'left');

        // Total semua data (sebelum filter)
        $totalRecords = $builder->countAllResults(false); // Jangan reset builder

        // Filter pencarian
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('users.full_name', $searchValue)
                ->orLike('users.email', $searchValue)
                ->orLike('roles.nama_role', $searchValue)
                ->groupEnd();
        }

        // Total setelah filter
        $filteredRecords = $builder->countAllResults(false); // Jangan reset builder lagi

        // Tambahkan order dan limit
        $builder->orderBy($orderColumn, $orderDirection)
            ->limit($length, $start);

        // Ambil data dengan select
        $data = $builder->select('users.id_user, users.full_name, users.email, roles.nama_role')->get()->getResultArray();

        // Format data
        $no = $start + 1;
        foreach ($data as $i => $row) {
            $data[$i]['no'] = $no++;

            $data[$i]['aksi'] = '
        <div class="d-flex justify-content-center gap-2">
            <a href="' . site_url('master-data/user/edit?id=' . $row['id_user']) . '" class="btn btn-sm btn-primary rounded-5">
                <i class="bi bi-pencil-square"></i>
            </a>
            <form action="' . site_url('master-data/user/delete/' . $row['id_user']) . '" method="post" class="d-inline form-hapus-user">
                ' . csrf_field() . '
                <button type="submit" class="btn btn-sm btn-danger rounded-5 btn-hapus-user">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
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

    public function tambah()
    {
        return view('master/user/tambah-user');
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
            'role' => [
                'label'  => 'Role',
                'rules'  => 'required',
                'errors' => [
                    'required' => '{field} wajib diisi',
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
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal',
                'texts'  => $validation->getErrors(),
            ]);
        }

        $userModel = $this->userModel;

        $data = [
            'full_name' => strip_tags($this->request->getPost('fullname')),
            'email'     => strip_tags($this->request->getPost('email')),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'id_role'   => strip_tags($this->request->getPost('role'))
        ];

        if (!$userModel->insert($data)) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal',
                'texts'  => ['Gagal menyimpan data, silakan coba lagi'],
            ]);
        }

        return redirect()->to('/master-data/user')->with('success', [
            'title' => 'Berhasil',
            'text'  => 'Data user berhasil ditambahkan',
        ]);
    }

    public function edit()
    {
        $id = $this->request->getGet('id');

        $dataUser = $this->userModel->builder()->select('id_user, users.id_user, users.full_name, users.email, users.id_role, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role', 'left')
            ->where('users.id_user', $id)
            ->get()
            ->getRowArray();

        if (!$dataUser) {
            return redirect()->to('/master-data/user')->with('error', [
                'title' => 'Gagal',
                'texts'  => ['User tidak ditemukan'],
            ]);
        }

        return view('master/user/edit-user', ['dataUser' => $dataUser]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->back()->with('error', [
                'title' => 'Gagal',
                'texts'  => ['User tidak ditemukan'],
            ]);
        }

        $validationRules = [
            'fullname' => 'required',
            'email'    => 'required|valid_email',
            'role'     => 'required',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', [
                'title' => 'Gagal',
                'texts'  => $this->validator->getErrors(),
            ]);
        }

        $data = [
            'full_name' => strip_tags($this->request->getPost('fullname')),
            'email'     => strip_tags($this->request->getPost('email')),
            'id_role'   => strip_tags($this->request->getPost('role')),
        ];

        $password = strip_tags($this->request->getPost('password'));
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $result = $this->userModel->update($id, $data);

        if (!$result) {
            return redirect()->back()->withInput()->with('error', [
                'title' => 'Gagal',
                'texts'  => ['Gagal memperbarui data user, silakan coba lagi'],
            ]);
        }

        return redirect()->to('/master-data/user')->with('success', [
            'title' => 'Berhasil',
            'text'  => 'Data user berhasil diperbarui',
        ]);
    }

    public function delete($id)
    {
        $user = $this->userModel->where('id_user', $id)->first();

        if (!$user) {
            return redirect()->to('/master-data/user')->with('error', [
                'title' => 'Gagal',
                'texts' => 'Data user tidak ditemukan',
            ]);
        }

        // Hapus file foto jika ada
        if (!empty($user['avatar'])) {
            $fotoPath = WRITEPATH . 'uploads/' . $user['avatar'];
            if (file_exists($fotoPath)) {
                unlink(WRITEPATH . 'uploads/' . $user['avatar']);
            }
        }

        // Hapus data dari database
        $this->userModel->where('id_user', $id)->delete();

        return redirect()->to('/master-data/user')->with('success', [
            'title' => 'Sukses',
            'text'  => 'Data user berhasil dihapus',
        ]);
    }

    public function export()
    {
        $model = $this->userModel;
        $data = $model->select('users.id_user, users.full_name, users.email, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role', 'left')
            ->findAll();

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
        $sheet->setCellValue('B1', 'Nama Lengkap');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Role');
        $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

        $row = 2;
        $no = 1;
        foreach ($data as $d) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d['full_name']);
            $sheet->setCellValue('C' . $row, $d['email']);
            $sheet->setCellValue('D' . $row, $d['nama_role']);
            $sheet->getStyle("A{$row}:D{$row}")->applyFromArray($bodyStyle);
            $row++;
        }

        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="data_user.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
