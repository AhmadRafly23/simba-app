<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RoleModel;

class RoleController extends BaseController
{
    protected $roleModel;
    protected $session;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
        $this->session = session();
    }

    public function search()
    {
        if (!$this->session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $page = (int)$this->request->getGet('page') ?: 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $builder = $this->roleModel->builder();
        $query = $builder->select('roles.id_role, roles.nama_role') // ✅ Fixed
            ->limit($limit, $offset)
            ->get();

        $items = [];
        foreach ($query->getResult() as $row) {
            $items[] = [
                'id' => $row->id_role,
                'text' => $row->nama_role
            ];
        }

        return $this->response->setJSON([
            'items' => $items,
            'hasMore' => count($items) === $limit
        ]);
    }
}
