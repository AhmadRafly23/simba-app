<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoryKodePermohonanModel extends Model
{
    protected $table      = 'kd_permohonan_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kd_permohonan'];
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
