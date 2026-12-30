<?php

namespace App\Controllers\Pegawai;

use App\Controllers\BaseController;
use App\Models\SuratKeluarModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('dashboard', 'Dashboard Pegawai & Ringkasan Nomor', false);
        $userId = (int) session()->get('user_id');

        $model = new SuratKeluarModel();
        $myRecords = $model->getWithUser(['user_id' => $userId]);

        $data['totalSaya']     = count($myRecords);
        $data['recentRecords'] = array_slice($myRecords, 0, 5);

        return view('pegawai/dashboard', $data);
    }
}
