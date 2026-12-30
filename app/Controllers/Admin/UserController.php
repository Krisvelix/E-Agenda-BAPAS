<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('kelola-user', 'Kelola Akun User Pegawai (PK & Umum)', true);

        $userModel = new UserModel();
        $data['pegawaiList'] = $userModel->getPegawaiList();

        return view('admin/kelola_user', $data);
    }

    public function store()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $nip      = trim((string) $this->request->getPost('nip'));
        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $role     = (string) $this->request->getPost('role');

        if (! in_array($role, ['teknisi_pk', 'umum'], true)) {
            $role = 'umum';
        }

        if ($nama === '' || $nip === '' || $jabatan === '' || $username === '' || $password === '') {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'Seluruh kolom akun pegawai wajib diisi.');
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first()) {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'Username sudah digunakan oleh pegawai lain.');
        }
        if ($userModel->where('nip', $nip)->first()) {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'NIP tersebut sudah terdaftar.');
        }

        $userModel->insert([
            'nama'         => $nama,
            'nip'          => $nip,
            'jabatan'      => $jabatan,
            'username'     => $username,
            'password'     => password_hash($password, PASSWORD_BCRYPT),
            'role'         => $role,
            'status_aktif' => 1,
        ]);

        return redirect()->to(site_url('admin/kelola-user'))
            ->with('toast_success', 'Akun pegawai baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user || $user['role'] === 'admin') {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'Akun pegawai tidak ditemukan.');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $nip      = trim((string) $this->request->getPost('nip'));
        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $username = trim((string) $this->request->getPost('username'));
        $password = trim((string) $this->request->getPost('password'));
        $role     = (string) $this->request->getPost('role');

        if (! in_array($role, ['teknisi_pk', 'umum'], true)) {
            $role = $user['role'];
        }

        if ($userModel->where('username', $username)->where('id !=', $id)->first()) {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'Username sudah dipakai akun lain.');
        }
        if ($userModel->where('nip', $nip)->where('id !=', $id)->first()) {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'NIP sudah dipakai akun lain.');
        }

        $updateData = [
            'nama'     => $nama,
            'nip'      => $nip,
            'jabatan'  => $jabatan,
            'username' => $username,
            'role'     => $role,
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $userModel->update($id, $updateData);

        return redirect()->to(site_url('admin/kelola-user'))
            ->with('toast_success', 'Data akun pegawai berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user || $user['role'] === 'admin') {
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_error', 'Akun Admin tidak dapat dihapus dari menu ini.');
        }

        try {
            $userModel->delete($id);
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_info', 'Akun pegawai berhasil dihapus.');
        } catch (\Throwable $e) {
            // Jika sudah memiliki riwayat surat keluar, nonaktifkan akun agar integritas audit terjaga
            $userModel->update($id, ['status_aktif' => 0]);
            return redirect()->to(site_url('admin/kelola-user'))
                ->with('toast_info', 'Akun memiliki riwayat surat sehingga dinonaktifkan untuk menjaga jejak audit.');
        }
    }
}
