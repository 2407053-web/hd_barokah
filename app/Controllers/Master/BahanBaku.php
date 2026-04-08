<?php

namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\M_bahanBaku;
use App\Models\M_kategori;

class BahanBaku extends BaseController
{
    protected $bahanModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->bahanModel = new M_bahanBaku();
        $this->kategoriModel = new M_kategori();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Bahan Baku',
            'bahan' => $this->bahanModel->findAll(),
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/bahan_baku/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Bahan Baku',
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/bahan_baku/create', $data);
    }

    public function store()
    {
        $this->bahanModel->save([
            'nama_bahan' => $this->request->getPost('nama_bahan'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'satuan' => $this->request->getPost('satuan')
        ]);
        return redirect()->to(base_url('master/bahanbaku'))->with('success', 'Bahan Baku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Bahan Baku',
            'bahan' => $this->bahanModel->find($id),
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('master/bahan_baku/edit', $data);
    }

    public function update($id)
    {
        $this->bahanModel->update($id, [
            'nama_bahan' => $this->request->getPost('nama_bahan'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'satuan' => $this->request->getPost('satuan')
        ]);
        return redirect()->to(base_url('master/bahanbaku'))->with('success', 'Bahan Baku berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->bahanModel->delete($id);
        return redirect()->to(base_url('master/bahanbaku'))->with('success', 'Bahan Baku berhasil dihapus!');
    }
}
