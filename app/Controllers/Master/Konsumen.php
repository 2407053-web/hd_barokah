<?php

namespace App\Controllers\Master;
use App\Controllers\BaseController;
use App\Models\M_konsumen;

class Konsumen extends BaseController
{
    protected $konsumenModel;

    public function __construct()
    {
        $this->konsumenModel = new M_konsumen();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Konsumen',
            'konsumen' => $this->konsumenModel->findAll()
        ];
        return view('master/konsumen/index', $data);
    }

    public function create()
    {
        return view('master/konsumen/create', ['title' => 'Tambah Konsumen']);
    }

    public function store()
    {
        $this->konsumenModel->save([
            'nama_konsumen' => $this->request->getPost('nama_konsumen'),
            'alamat' => $this->request->getPost('alamat'),
            'telp' => $this->request->getPost('telp')
        ]);
        return redirect()->to(base_url('master/konsumen'))->with('success', 'Konsumen berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Konsumen',
            'konsumen' => $this->konsumenModel->find($id)
        ];
        return view('master/konsumen/edit', $data);
    }

    public function update($id)
    {
        $this->konsumenModel->update($id, [
            'nama_konsumen' => $this->request->getPost('nama_konsumen'),
            'alamat' => $this->request->getPost('alamat'),
            'telp' => $this->request->getPost('telp')
        ]);
        return redirect()->to(base_url('master/konsumen'))->with('success', 'Konsumen berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->konsumenModel->delete($id);
        return redirect()->to(base_url('master/konsumen'))->with('success', 'Konsumen berhasil dihapus!');
    }
}
