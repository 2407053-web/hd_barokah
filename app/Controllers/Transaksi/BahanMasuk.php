<?php

namespace App\Controllers\Transaksi;

use App\Controllers\BaseController;
use App\Models\M_bahanMasuk;
use App\Models\M_bahanBaku;

class BahanMasuk extends BaseController
{
    protected $bahanMasukModel;
    protected $bahanBakuModel;

    public function __construct()
    {
        $this->bahanMasukModel = new M_bahanMasuk();
        $this->bahanBakuModel = new M_bahanBaku();
        helper(['form', 'url']);
    }

    // Halaman index
    public function index()
    {
        $bahanMasuk = $this->bahanMasukModel
            ->select('bahan_masuk.*, bahan_baku.nama_bahan_baku, bahan_baku.satuan as satuan_baku')
            ->join('bahan_baku', 'bahan_baku.id_bahan_baku = bahan_masuk.id_bahan_baku', 'left')
            ->orderBy('bahan_masuk.tanggal', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Bahan Masuk',
            'bahanmasuk' => $bahanMasuk
        ];

        return view('transaksi/bahan_masuk/index', $data);
    }

    // Halaman tambah
    public function create()
    {
        $data = [
            'title' => 'Tambah Bahan Masuk',
            'bahan_baku' => $this->bahanBakuModel->findAll()
        ];
        return view('transaksi/bahan_masuk/create', $data);
    }

    // Simpan data
    public function store()
    {
        $this->bahanMasukModel->save([
            'id_bahan_baku' => $this->request->getPost('id_bahan_baku'),
            'jumlah'        => $this->request->getPost('jumlah'),
            'satuan'        => $this->request->getPost('satuan'),
            'tanggal'       => $this->request->getPost('tanggal'),
            'harga'         => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('transaksi/bahanmasuk'))->with('success', 'Data berhasil ditambahkan');
    }

    // Halaman edit
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Bahan Masuk',
            'bahan_masuk' => $this->bahanMasukModel->find($id),
            'bahan_baku' => $this->bahanBakuModel->findAll()
        ];
        return view('transaksi/bahan_masuk/edit', $data);
    }

    // Update data
    public function update($id)
    {
        $this->bahanMasukModel->update($id, [
            'id_bahan_baku' => $this->request->getPost('id_bahan_baku'),
            'jumlah'        => $this->request->getPost('jumlah'),
            'satuan'        => $this->request->getPost('satuan'),
            'tanggal'       => $this->request->getPost('tanggal'),
            'harga'         => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('transaksi/bahanmasuk'))->with('success', 'Data berhasil diperbarui');
    }

    // Hapus data
    public function delete($id)
    {
        $this->bahanMasukModel->delete($id);
        return redirect()->to(base_url('transaksi/bahanmasuk'))->with('success', 'Data berhasil dihapus');
    }
}
