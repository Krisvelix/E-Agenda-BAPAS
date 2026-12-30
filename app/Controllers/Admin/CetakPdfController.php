<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SuratKeluarModel;
use App\Models\SuratMasukModel;
use App\Models\UserModel;

class CetakPdfController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('cetak-pdf', 'Cetak Buku Agenda Resmi (Format PDF)', true);

        $printType   = $this->request->getGet('jenis') === 'masuk' ? 'masuk' : 'keluar';
        $printBidang = trim((string) ($this->request->getGet('bidang') ?? 'semua'));
        $printYear   = trim((string) ($this->request->getGet('tahun') ?? date('Y')));

        $keluarModel = new SuratKeluarModel();
        $masukModel  = new SuratMasukModel();
        $userModel   = new UserModel();

        if ($printType === 'keluar') {
            $rows = $keluarModel->getWithUser([
                'tahun'  => $printYear,
                'bidang' => $printBidang,
            ]);
            // Urutkan kronologis naik untuk buku agenda cetak resmi
            $rows = array_reverse($rows);
        } else {
            $rows = array_reverse($masukModel->getFiltered(['tahun' => $printYear]));
        }

        $data['printType']   = $printType;
        $data['printBidang'] = $printBidang;
        $data['printYear']   = $printYear;
        $data['rows']        = $rows;
        $data['adminSigner'] = $userModel->getAdminSigner() ?: $data['currentUser'];

        return view('admin/cetak_pdf', $data);
    }
}
