<?php

namespace App\Controllers;

use App\Models\M_user;
use App\Models\M_bahanBaku;
use App\Models\M_produk;
use App\Models\M_konsumen;
use App\Models\M_produkKeluar;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth'));
        }

        $userModel = new M_user();
        $bahanModel = new M_bahanBaku();
        $produkModel = new M_produk();
        $konsumenModel = new M_konsumen();
        $produkKeluarModel = new M_produkKeluar();

        $data = [
            'title'           => 'Dashboard - CV HD Barokah',
            'username'        => session()->get('username'),
            'role'            => session()->get('role'),
            'total_user'      => $userModel->countAllResults(),
            'total_bahan'     => $bahanModel->countAllResults(),
            'total_produk'    => $produkModel->countAllResults(),
            'total_konsumen'  => $konsumenModel->countAllResults(),
            'total_keluar'    => $produkKeluarModel->countAllResults(),
        ];

        return view('dashboard', $data);
    }
}
