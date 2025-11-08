<?php

namespace App\Models;

use CodeIgniter\Model;

class PermohonanBarangDetailModel extends Model
{
    protected $table      = 'permohonan_barang_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kd_permohonan', 'kd_barang', 'jumlah'];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
