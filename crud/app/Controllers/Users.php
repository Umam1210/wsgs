<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');

        if ($search) {
            $users = $this->userModel->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->orLike('phone', $search)
                ->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll();
        } else {
            $users = $this->userModel->orderBy('created_at', 'DESC')->findAll();
        }

        return view('users/index', [
            'title'  => 'Manajemen Pengguna',
            'users'  => $users,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('users/create', [
            'title'      => 'Tambah Pengguna',
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function store()
    {
        $rules = $this->userModel->getValidationRules();

        if (! $this->validate($rules)) {
            return view('users/create', [
                'title'      => 'Tambah Pengguna',
                'validation' => $this->validator,
            ]);
        }

        $this->userModel->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pengguna #$id tidak ditemukan.");
        }

        return view('users/edit', [
            'title'      => 'Edit Pengguna',
            'user'       => $user,
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pengguna #$id tidak ditemukan.");
        }

        // Update validation (allow same email for same user)
        $rules = $this->userModel->getValidationRules();
        $rules['email'] = "required|valid_email|max_length[150]|is_unique[users.email,user_id,$id]";

        if (! $this->validate($rules)) {
            return view('users/edit', [
                'title'      => 'Edit Pengguna',
                'user'       => $user,
                'validation' => $this->validator,
            ]);
        }

        $this->userModel->update($id, [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil diperbarui!');
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Pengguna #$id tidak ditemukan.");
        }

        $this->userModel->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus!');
    }
}
