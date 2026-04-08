<?php

namespace App\Controllers\Transaksi;

use App\Controllers\BaseController;
use App\Models\M_produkJadi;
use App\Models\M_produk;

class ProdukJadi extends BaseController
{
    protected $produkJadiModel;
    protected $produkModel;

    public function __construct()
    {
        $this->produkJadiModel = new M_produkJadi();
        $this->produkModel = new M_produk();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Produk Jadi',
            'produkjadi' => $this->produkJadiModel->joinProduk()->findAll()
        ];

        return view('transaksi/produk_jadi/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Produk Jadi',
            'produk' => $this->produkModel->findAll()
        ];
        return view('transaksi/produk_jadi/create', $data);
    }

    public function store()
    {
        $this->produkJadiModel->save([
            'id_produk' => $this->request->getPost('id_produk'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'tanggal' => $this->request->getPost('tanggal')
        ]);

        return redirect()->to(base_url('transaksi/produkjadi'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Produk Jadi',
            'produkjadi' => $this->produkJadiModel->find($id),
            'produk' => $this->produkModel->findAll()
        ];
        return view('transaksi/produk_jadi/edit', $data);
    }

    public function update($id)
    {
        $this->produkJadiModel->update($id, [
            'id_produk' => $this->request->getPost('id_produk'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'tanggal' => $this->request->getPost('tanggal')
        ]);

        return redirect()->to(base_url('transaksi/produkjadi'))->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->produkJadiModel->delete($id);
        return redirect()->to(base_url('transaksi/produkjadi'))->with('success', 'Data berhasil dihapus');
    }
}
