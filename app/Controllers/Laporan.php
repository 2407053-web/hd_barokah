<?php

namespace App\Controllers;

use App\Models\M_bahanBaku;
use App\Models\M_bahanMasuk;
use App\Models\M_produk;
use App\Models\M_produkJadi;
use App\Models\M_produkKeluar;
use App\Models\M_konsumen;

class Laporan extends BaseController
{
    protected $bahanBakuModel;
    protected $bahanMasukModel;
    protected $produkModel;
    protected $produkJadiModel;
    protected $produkKeluarModel;
    protected $konsumenModel;

    public function __construct()
    {
        $this->bahanBakuModel = new M_bahanBaku();
        $this->bahanMasukModel = new M_bahanMasuk();
        $this->produkModel = new M_produk();
        $this->produkJadiModel = new M_produkJadi();
        $this->produkKeluarModel = new M_produkKeluar();
        $this->konsumenModel = new M_konsumen();
    }

    public function index()
    {
        // Ringkasan stok bahan baku
        $bahanBaku = $this->bahanBakuModel->findAll();
        $bahanBakuStok = [];
        foreach ($bahanBaku as $b) {
            $totalMasuk = $this->bahanMasukModel->where('id_bahan_baku', $b['id_bahan_baku'])->selectSum('jumlah')->first()['jumlah'];
            $totalMasuk = $totalMasuk ?? 0;
            $bahanBakuStok[] = [
                'nama' => $b['nama_bahan_baku'],
                'satuan' => $b['satuan'],
                'stok' => $totalMasuk
            ];
        }

        // Ringkasan stok produk
        $produk = $this->produkModel->findAll();
        $produkStok = [];
        foreach ($produk as $p) {
            $totalMasuk = $this->produkJadiModel->where('id_produk', $p['id_produk'])->selectSum('jumlah')->first()['jumlah'] ?? 0;
            $totalKeluar = $this->produkKeluarModel->where('id_produk', $p['id_produk'])->selectSum('jumlah')->first()['jumlah'] ?? 0;
            $stok = $totalMasuk - $totalKeluar;
            $produkStok[] = [
                'nama' => $p['nama_produk'],
                'satuan' => $p['satuan'],
                'stok' => $stok,
                'totalKeluar' => $totalKeluar
            ];
        }

        // Produk paling laris
        $produkLaris = $this->produkKeluarModel
            ->select('id_produk, SUM(jumlah) as total_terjual')
            ->groupBy('id_produk')
            ->orderBy('total_terjual', 'DESC')
            ->first();

        $namaProdukLaris = '';
        if ($produkLaris) {
            $p = $this->produkModel->find($produkLaris['id_produk']);
            $namaProdukLaris = $p['nama_produk'] ?? '-';
        }

        $data = [
            'title' => 'Laporan Dashboard',
            'bahanBakuStok' => $bahanBakuStok,
            'produkStok' => $produkStok,
            'produkLaris' => $namaProdukLaris
        ];

        return view('laporan/index', $data);
    }
}
