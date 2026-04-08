<?php

namespace App\Models;
use CodeIgniter\Model;

class M_produkJadi extends Model
{
    protected $table = 'produk_jadi';
    protected $primaryKey = 'id_produk_jadi';
    protected $allowedFields = ['id_produk', 'jumlah', 'satuan', 'tanggal', 'harga'];
    protected $useTimestamps = false;

    /**
     * Join dengan tabel produk untuk menampilkan nama produk
     */
    public function joinProduk()
    {
        return $this->select('produk_jadi.*, produk.nama_produk')
                    ->join('produk', 'produk.id_produk = produk_jadi.id_produk');
    }

    /**
     * Hitung stok total produk jadi
     */
    public function totalProduk($id_produk = null)
    {
        $builder = $this->selectSum('jumlah');
        if($id_produk){
            $builder->where('id_produk', $id_produk);
        }
        return $builder->first()['jumlah'];
    }
}
