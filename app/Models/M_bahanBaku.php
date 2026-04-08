<?php
namespace App\Models;

use CodeIgniter\Model;

class M_bahanBaku extends Model
{
    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    protected $allowedFields = ['nama_bahan_baku','satuan'];
    protected $returnType = 'array';
    protected $useTimestamps = false; // jika tidak ada kolom created_at/updated_at

    /**
     * Bisa digunakan untuk join dengan tabel bahan_masuk
     */
    public function joinBahanMasuk()
    {
        return $this->select('bahan_baku.*, SUM(bahan_masuk.jumlah) as total_masuk')
                    ->join('bahan_masuk', 'bahan_masuk.id_bahan_baku = bahan_baku.id_bahan_baku', 'left')
                    ->groupBy('bahan_baku.id_bahan_baku');
    }
}
