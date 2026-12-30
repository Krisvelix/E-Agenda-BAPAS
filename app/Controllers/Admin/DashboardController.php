<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SuratKeluarModel;
use App\Models\SuratMasukModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('dashboard', 'Dashboard Utama Admin TU', false);

        $keluarModel = new SuratKeluarModel();
        $masukModel  = new SuratMasukModel();
        $userModel   = new UserModel();

        $allKeluar = $keluarModel->getWithUser();
        $keluarPK = 0;
        $keluarUmum = 0;
        foreach ($allKeluar as $k) {
            if (($k['role_pemohon'] ?? '') === 'teknisi_pk') {
                $keluarPK++;
            } else {
                $keluarUmum++;
            }
        }

        $data['totalKeluar']       = count($allKeluar);
        $data['keluarPK']          = $keluarPK;
        $data['keluarUmum']        = $keluarUmum;
        $data['totalMasuk']        = $masukModel->countAllResults();
        $data['belumDisposisi']    = $masukModel->where('status_disposisi', 'Belum Didisposisi')->countAllResults();
        $data['totalPegawaiAktif'] = $userModel->where('status_aktif', 1)->countAllResults();
        $data['recentKeluar']      = array_slice($allKeluar, 0, 6);

        return view('admin/dashboard', $data);
    }
}
