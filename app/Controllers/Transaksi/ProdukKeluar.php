<?php

namespace App\Controllers\Transaksi;

use App\Controllers\BaseController;
use App\Models\M_produkKeluar;
use App\Models\M_produk;
use App\Models\M_konsumen;

class ProdukKeluar extends BaseController
{
    protected $produkKeluarModel;
    protected $produkModel;
    protected $konsumenModel;

    public function __construct()
    {
        $this->produkKeluarModel = new M_produkKeluar();
        $this->produkModel = new M_produk();
        $this->konsumenModel = new M_konsumen();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Produk Keluar',
            'produkkeluar' => $this->produkKeluarModel->joinProdukKonsumen()->findAll()
        ];

        return view('transaksi/produk_keluar/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Produk Keluar',
            'produk' => $this->produkModel->findAll(),
            'konsumen' => $this->konsumenModel->findAll()
        ];
        return view('transaksi/produk_keluar/create', $data);
    }

    public function store()
    {
        $this->produkKeluarModel->save([
            'id_produk' => $this->request->getPost('id_produk'),
            'id_konsumen' => $this->request->getPost('id_konsumen'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'tanggal' => $this->request->getPost('tanggal'),
            'harga' => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('transaksi/produkkeluar'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Produk Keluar',
            'produkkeluar' => $this->produkKeluarModel->find($id),
            'produk' => $this->produkModel->findAll(),
            'konsumen' => $this->konsumenModel->findAll()
        ];
        return view('transaksi/produk_keluar/edit', $data);
    }

    public function update($id)
    {
        $this->produkKeluarModel->update($id, [
            'id_produk' => $this->request->getPost('id_produk'),
            'id_konsumen' => $this->request->getPost('id_konsumen'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'tanggal' => $this->request->getPost('tanggal'),
            'harga' => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('transaksi/produkkeluar'))->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->produkKeluarModel->delete($id);
        return redirect()->to(base_url('transaksi/produkkeluar'))->with('success', 'Data berhasil dihapus');
    }
}
