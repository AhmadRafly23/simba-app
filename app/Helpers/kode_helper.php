<?php

use App\Models\HistoryKodeBarangModel;
use App\Models\HistoryKodePermohonanModel;
use App\Models\HistoryPermintaanModel;

if (!function_exists('generateKodeBarang')) {
    function generateKodeBarang()
    {
        $builder = new HistoryKodeBarangModel();

        $last = $builder->select('kd_barang')
            ->like('kd_barang', 'BR-', 'after')
            ->orderBy('kd_barang', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        $kodeBaru = 'BR-A0001';

        if ($last) {
            $lastKode = $last->kd_barang;
            $prefix = substr($lastKode, 3, 1); // 'A'
            $number = (int)substr($lastKode, 4); // 1, 2, ...

            if ($number >= 9999) {
                $prefix = chr(ord($prefix) + 1); // A -> B
                $number = 1;
            } else {
                $number++;
            }

            $kodeBaru = 'BR-' . $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
        }

        return $kodeBaru;
    }
}

if (!function_exists('generateKdPermintaan')) {
    function generateKdPermintaan()
    {
        $prefix = 'PM-';
        $year = date('y');
        $month = date('m');
        $kodeWaktu = $year . $month;

        $builder = new HistoryKodePermohonanModel();

        $builder->select('kd_permohonan');
        $builder->like('kd_permohonan', $prefix . $kodeWaktu, 'after');
        $builder->orderBy('kd_permohonan', 'DESC');
        $builder->limit(1);
        $lastRow = $builder->get()->getRow();

        if ($lastRow) {
            $lastId = $lastRow->kd_permohonan;
            $lastBatch = substr($lastId, 7, 1); // ✅ batch di index 7
            $lastNumber = (int) substr($lastId, 8, 4); // ✅ nomor urut di index 8–11

            if ($lastNumber >= 9999) {
                $nextBatch = chr(ord($lastBatch) + 1);
                $nextNumber = 1;
            } else {
                $nextBatch = $lastBatch;
                $nextNumber = $lastNumber + 1;
            }
        } else {
            $nextBatch = 'A';
            $nextNumber = 1;
        }

        $nextId = sprintf('%s%s%s%04d', $prefix, $kodeWaktu, $nextBatch, $nextNumber);
        return $nextId;
    }
}

