<?php

namespace App\Models;

use CodeIgniter\Model;

class PermohonanBarangModel extends Model
{
    protected $table      = 'permohonan_barang';
    protected $primaryKey = 'kd_permohonan';
    protected $allowedFields = ['kd_permohonan', 'id_user_pengaju', 'id_user_approval', 'tanggal_permohonan', 'status', 'catatan'];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
