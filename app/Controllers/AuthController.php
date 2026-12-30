<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        return session()->get('user_role') === 'admin'
            ? redirect()->to(site_url('admin/dashboard'))
            : redirect()->to(site_url('pegawai/dashboard'));
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->index();
        }

        $loggedOutMsg = $this->request->getGet('logged_out') === '1'
            ? 'Anda telah keluar dari sesi E-Agenda. Silakan masuk kembali atau ganti akun.'
            : null;

        return view('auth/login', ['loggedOutMsg' => $loggedOutMsg]);
    }

    public function attemptLogin()
    {
        $identity = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->back()->withInput()
                ->with('toast_error', 'Username/NIP dan kata sandi wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->findByUsernameOrNip($identity);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()
                ->with('toast_error', 'Username/NIP atau kata sandi tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'user_role'  => $user['role'],
        ]);

        $target = $user['role'] === 'admin'
            ? site_url('admin/dashboard')
            : site_url('pegawai/dashboard');

        return redirect()->to($target)
            ->with('toast_success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['isLoggedIn', 'user_id', 'user_nama', 'user_role']);
        $session->destroy();

        $cookieName = config('Session')->cookieName ?? 'ci_session';
        $response   = redirect()->to(site_url('login?logged_out=1'));
        $response->deleteCookie($cookieName);

        return $response;
    }
}
