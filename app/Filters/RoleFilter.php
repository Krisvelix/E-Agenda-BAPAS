<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = session()->get('user_role');

        if (! $role) {
            return redirect()->to(site_url('login'));
        }

        if ($arguments && ! in_array($role, $arguments, true)) {
            $home = $role === 'admin' ? site_url('admin/dashboard') : site_url('pegawai/dashboard');
            return redirect()->to($home)
                ->with('toast_error', 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
