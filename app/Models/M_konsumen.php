<?php

namespace App\Models;
use CodeIgniter\Model;

class M_konsumen extends Model
{
    protected $table = 'konsumen';
    protected $primaryKey = 'id_konsumen';
    protected $allowedFields = ['nama_konsumen', 'alamat', 'telp'];
    protected $useTimestamps = false;
}
