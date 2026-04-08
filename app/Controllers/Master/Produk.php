<?php

namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\M_produk;
use App\Models\M_kategori;

class Produk extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel = new M_produk();
        $this->kategoriModel = new M_kategori();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Produk',
            'produk' => $this->produkModel->findAll(),
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/produk/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Produk',
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/produk/create', $data);
    }

    public function store()
    {
        $this->produkModel->save([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga')
        ]);
        return redirect()->to(base_url('master/produk'))->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Produk',
            'produk' => $this->produkModel->find($id),
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/produk/edit', $data);
    }

    public function update($id)
    {
        $this->produkModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga')
        ]);
        return redirect()->to(base_url('master/produk'))->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->produkModel->delete($id);
        return redirect()->to(base_url('master/produk'))->with('success', 'Produk berhasil dihapus!');
    }
}
