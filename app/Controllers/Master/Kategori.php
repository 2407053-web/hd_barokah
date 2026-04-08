<?php

namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\M_kategori;

class Kategori extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new M_kategori();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Kategori Produk',
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/kategori/index', $data);
    }

    public function create()
    {
        return view('master/kategori/create', ['title' => 'Tambah Kategori']);
    }

    public function store()
    {
        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);
        return redirect()->to(base_url('master/kategori'))->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Kategori',
            'kategori' => $this->kategoriModel->find($id)
        ];
        return view('master/kategori/edit', $data);
    }

    public function update($id)
    {
        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);
        return redirect()->to(base_url('master/kategori'))->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to(base_url('master/kategori'))->with('success', 'Kategori berhasil dihapus!');
    }
}
