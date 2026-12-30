<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SuratKeluarModel;

class SuratKeluarController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('histori-keluar', 'Histori Register Naskah Dinas Keluar', true);

        $bidang = trim((string) ($this->request->getGet('bidang') ?? 'semua'));
        $q      = trim((string) ($this->request->getGet('q') ?? ''));

        $model = new SuratKeluarModel();
        $data['suratKeluar']  = $model->getWithUser(['bidang' => $bidang, 'q' => $q]);
        $data['totalSemua']   = $model->countAllResults();
        $data['filterBidang'] = $bidang;
        $data['searchQuery']  = $q;

        return view('admin/histori_keluar', $data);
    }

    public function delete(int $id)
    {
        $model = new SuratKeluarModel();
        $model->delete($id);

        return redirect()->to(site_url('admin/histori-keluar'))
            ->with('toast_info', 'Data register keluar berhasil dihapus.');
    }
}
