<?php

namespace App\Controllers;

use App\Models\M_user;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new M_user();
        helper(['form', 'url']);

        // ✅ Auto-create default admin if table is empty
        if ($this->userModel->countAll() == 0) {
            $this->userModel->insert([
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'super_admin'
            ]);
            // Opsional: tampilkan pesan di log
            log_message('info', 'Default super_admin account created: admin / admin123');
        }
    }

    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'role' => $user['role'],
                'logged_in' => true
            ]);
            return redirect()->to(base_url('dashboard'));
        } else {
            session()->setFlashdata('error', 'Username atau password salah');
            return redirect()->to(base_url('auth'));
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth'));
    }
}
