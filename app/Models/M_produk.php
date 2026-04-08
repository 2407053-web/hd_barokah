<?php

namespace App\Models;
use CodeIgniter\Model;

class M_produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = ['nama_produk', 'id_kategori', 'satuan', 'harga'];
    protected $useTimestamps = false;
}
