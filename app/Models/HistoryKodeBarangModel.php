<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryKodeBarangModel extends Model
{
    protected $table      = 'kd_barang_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kd_barang'];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
