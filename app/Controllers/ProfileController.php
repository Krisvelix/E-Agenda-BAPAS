<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('', 'Profil Saya & Pengaturan Akun', true);
        $isAdmin = ($data['currentUser']['role'] ?? '') === 'admin';
        $data['activeTab'] = $isAdmin && $this->request->getGet('tab') === 'password'
            ? 'password'
            : 'biodata';

        if ($isAdmin) {
            return view('admin/profil', $data);
        }

        return view('profil/index', $data);
    }

    public function updateBiodata()
    {
        $userId = (int) session()->get('user_id');
        $role = (string) session()->get('user_role');

        if ($role !== 'admin') {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Biodata pegawai bersifat Read-Only. Hubungi Admin Tata Usaha untuk perubahan data.');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $username = trim((string) $this->request->getPost('username'));
        $nip      = trim((string) $this->request->getPost('nip'));
        $jabatan  = trim((string) $this->request->getPost('jabatan'));

        if ($nama === '' || $username === '' || $nip === '' || $jabatan === '') {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Nama, Username, NIP, dan Jabatan Admin TU wajib diisi.');
        }

        $userModel = new UserModel();
        $dupUser = $userModel->where('username', $username)->where('id !=', $userId)->first();
        if ($dupUser) {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Username tersebut sudah digunakan oleh pegawai lain.');
        }

        $dupNip = $userModel->where('nip', $nip)->where('id !=', $userId)->first();
        if ($dupNip) {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'NIP tersebut sudah terdaftar pada akun lain.');
        }

        $userModel->update($userId, [
            'nama'     => $nama,
            'username' => $username,
            'nip'      => $nip,
            'jabatan'  => $jabatan,
        ]);

        session()->set('user_nama', $nama);

        return redirect()->to(site_url('profil'))
            ->with('toast_success', 'Biodata profil Admin TU berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('user_role');

        if ($role !== 'admin') {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Reset kata sandi pegawai dikelola oleh Admin Tata Usaha.');
        }

        $oldPass     = (string) $this->request->getPost('old_password');
        $newPass     = (string) $this->request->getPost('new_password');
        $confirmPass = (string) $this->request->getPost('confirm_password');

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user || ! password_verify($oldPass, $user['password'])) {
            return redirect()->to(site_url('profil?tab=password'))
                ->with('toast_error', 'Kata sandi lama Admin tidak sesuai.');
        }
        if (strlen($newPass) < 8) {
            return redirect()->to(site_url('profil?tab=password'))
                ->with('toast_error', 'Kata sandi baru minimal 8 karakter.');
        }
        if ($newPass !== $confirmPass) {
            return redirect()->to(site_url('profil?tab=password'))
                ->with('toast_error', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $userModel->update($userId, [
            'password' => password_hash($newPass, PASSWORD_BCRYPT),
        ]);

        return redirect()->to(site_url('profil'))
            ->with('toast_success', 'Kata sandi Admin TU berhasil diperbarui.');
    }

    public function uploadPhoto()
    {
        $userId = (int) session()->get('user_id');
        $file = $this->request->getFile('foto_profil');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Berkas foto tidak valid atau gagal diunggah.');
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Format foto harus JPG, PNG, atau WEBP.');
        }

        if ($file->getSizeByUnit('mb') > 2) {
            return redirect()->to(site_url('profil'))
                ->with('toast_error', 'Ukuran foto maksimal 2 MB.');
        }

        $targetDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profiles';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! empty($user['foto_profil'])) {
            $oldPath = FCPATH . ltrim($user['foto_profil'], '/');
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $newName = 'profile_' . $userId . '_' . time() . '.' . $ext;
        $file->move($targetDir, $newName);

        $userModel->update($userId, [
            'foto_profil' => 'uploads/profiles/' . $newName,
        ]);

        return redirect()->to(site_url('profil'))
            ->with('toast_success', 'Foto profil berhasil diperbarui.');
    }

    public function removePhoto()
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! empty($user['foto_profil'])) {
            $oldPath = FCPATH . ltrim($user['foto_profil'], '/');
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
            $userModel->update($userId, ['foto_profil' => null]);
        }

        return redirect()->to(site_url('profil'))
            ->with('toast_info', 'Foto profil dihapus dan dikembalikan ke inisial.');
    }
}
