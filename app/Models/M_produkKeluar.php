<?php

namespace App\Models;
use CodeIgniter\Model;

class M_produkKeluar extends Model
{
    protected $table = 'produk_keluar';
    protected $primaryKey = 'id_produk_keluar';
    protected $allowedFields = ['id_produk', 'id_konsumen', 'jumlah', 'satuan', 'tanggal', 'harga'];
    protected $useTimestamps = false;

    /**
     * Join dengan tabel produk dan konsumen untuk menampilkan nama lengkap
     */
    public function joinProdukKonsumen()
    {
        return $this->select('produk_keluar.*, produk.nama_produk, konsumen.nama_konsumen')
                    ->join('produk', 'produk.id_produk = produk_keluar.id_produk')
                    ->join('konsumen', 'konsumen.id_konsumen = produk_keluar.id_konsumen');
    }

    public function joinProduk()
{
    return $this->select('produk_keluar.*, produk.nama_produk')
                ->join('produk', 'produk.id_produk = produk_keluar.id_produk');
}


    /**
     * Hitung total produk keluar
     */
    public function totalProdukKeluar($id_produk = null)
    {
        $builder = $this->selectSum('jumlah');
        if($id_produk){
            $builder->where('id_produk', $id_produk);
        }
        return $builder->first()['jumlah'];
    }
}
