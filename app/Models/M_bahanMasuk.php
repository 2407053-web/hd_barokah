<?php

namespace App\Models;
use CodeIgniter\Model;

class M_bahanMasuk extends Model
{
    protected $table = 'bahan_masuk';
    protected $primaryKey = 'id_bahan_masuk';
    protected $allowedFields = ['id_bahan_baku', 'jumlah', 'satuan', 'tanggal', 'harga'];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Join dengan tabel bahan_baku untuk menampilkan nama bahan
     */
    public function joinBahanBaku()
    {
        return $this->select('bahan_masuk.*, bahan_baku.nama_bahan_baku')
                    ->join('bahan_baku', 'bahan_masuk.id_bahan_baku = bahan_baku.id_bahan_baku', 'left');
    }
}
