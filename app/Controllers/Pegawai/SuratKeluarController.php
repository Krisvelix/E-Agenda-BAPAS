<?php

namespace App\Controllers\Pegawai;

use App\Controllers\BaseController;
use App\Models\MasterJenisModel;
use App\Models\MasterKlasifikasiModel;
use App\Models\NotifikasiModel;
use App\Models\SuratKeluarModel;

class SuratKeluarController extends BaseController
{
    public function create()
    {
        $data = $this->baseViewData('ambil-nomor', 'Ambil Nomor Register Keluar Otomatis', true);

        $role = (string) session()->get('user_role');
        $jenisModel = new MasterJenisModel();
        $klasModel  = new MasterKlasifikasiModel();

        $data['kelompokList'] = $jenisModel->getKelompokList();
        $data['kodeList']     = $klasModel->getDistinctKodeByRole($role);
        $data['keamananList'] = [
            ['kode' => 'B',  'label' => 'B — Biasa'],
            ['kode' => 'S',  'label' => 'S — Segera'],
            ['kode' => 'SS', 'label' => 'SS — Sangat Segera'],
            ['kode' => 'R',  'label' => 'R — Rahasia'],
            ['kode' => 'SR', 'label' => 'SR — Sangat Rahasia'],
        ];

        return view('pegawai/ambil_nomor', $data);
    }

    public function store()
    {
        $userId = (int) session()->get('user_id');
        $role   = (string) session()->get('user_role');

        $params = [
            'tanggal_surat'     => trim((string) $this->request->getPost('tanggal_surat')),
            'kelompok'          => trim((string) $this->request->getPost('kelompok')),
            'jenis_naskah'      => trim((string) $this->request->getPost('jenis_naskah')),
            'kode_unit'         => rtrim(trim((string) $this->request->getPost('kode_unit')) ?: 'WP.9.PAS.17', '.'),
            'kode_klasifikasi'  => trim((string) $this->request->getPost('kode_klasifikasi')),
            'nomor_klasifikasi' => trim((string) $this->request->getPost('nomor_klasifikasi')),
            'subnomor'          => trim((string) $this->request->getPost('subnomor')),
            'keamanan'          => trim((string) $this->request->getPost('keamanan')),
        ];

        $perihal       = trim((string) $this->request->getPost('perihal'));
        $tujuan        = trim((string) $this->request->getPost('tujuan'));
        $penandatangan = trim((string) $this->request->getPost('penandatangan')) ?: 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung';
        $keterangan    = trim((string) $this->request->getPost('keterangan'));

        // Validasi hak akses klasifikasi berdasarkan role (PK vs Non-PK)
        if ($role === 'teknisi_pk' && strtoupper($params['kode_klasifikasi']) !== 'PK') {
            return redirect()->back()->withInput()
                ->with('toast_error', 'User Teknis (PK) hanya diperbolehkan menggunakan kode klasifikasi PK.');
        }
        if ($role === 'umum' && strtoupper($params['kode_klasifikasi']) === 'PK') {
            return redirect()->back()->withInput()
                ->with('toast_error', 'User Umum hanya diperbolehkan menggunakan kode klasifikasi Non-PK.');
        }

        if ($perihal === '' || $tujuan === '') {
            return redirect()->back()->withInput()
                ->with('toast_error', 'Perihal dan Tujuan surat wajib diisi.');
        }

        $keluarModel = new SuratKeluarModel();
        $jenisModel  = new MasterJenisModel();
        $klasModel   = new MasterKlasifikasiModel();
        $notifModel  = new NotifikasiModel();

        // Transaksi database agar nomor urut aman dari race-condition
        $db = \Config\Database::connect();
        $db->transStart();

        $computed = $keluarModel->computeAutoNumber($params);
        if (! $computed['ready']) {
            $db->transRollback();
            return redirect()->back()->withInput()
                ->with('toast_error', $computed['message']);
        }

        $jenisRow = $jenisModel->where('kelompok', $params['kelompok'])
            ->where('jenis_naskah', $params['jenis_naskah'])
            ->first();
        $klasRow = $klasModel->where('kode_klasifikasi', $params['kode_klasifikasi'])
            ->where('nomor_klasifikasi', $params['nomor_klasifikasi'])
            ->where('subnomor', $params['subnomor'])
            ->first();

        $insertId = $keluarModel->insert([
            'user_id'           => $userId,
            'jenis_id'          => $jenisRow['id'] ?? null,
            'klasifikasi_id'    => $klasRow['id'] ?? null,
            'tanggal_surat'     => $params['tanggal_surat'],
            'kelompok'          => $params['kelompok'],
            'jenis_naskah'      => $params['jenis_naskah'],
            'kode_unit'         => $params['kode_unit'],
            'kode_klasifikasi'  => $params['kode_klasifikasi'],
            'nomor_klasifikasi' => $params['nomor_klasifikasi'],
            'subnomor'          => $params['subnomor'],
            'keamanan'          => $params['keamanan'],
            'nomor_urut'        => $computed['nomor_urut'],
            'tahun'             => $computed['tahun'],
            'nomor_naskah_jadi' => $computed['nomor_naskah_jadi'],
            'perihal'           => $perihal,
            'tujuan'            => $tujuan,
            'penandatangan'     => $penandatangan,
            'status'            => 'Terbit',
            'keterangan'        => $keterangan,
        ]);

        // Picu notifikasi otomatis ke Admin TU
        $pemohonLabel = session()->get('user_nama') . ' (' . role_label($role) . ')';
        $notifModel->notifyAdmins((int) $insertId, $pemohonLabel, $computed['nomor_naskah_jadi'], $perihal);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()
                ->with('toast_error', 'Gagal menerbitkan nomor surat. Silakan coba kembali.');
        }

        $msg = $computed['is_disposisi']
            ? 'Catatan Disposisi berhasil disimpan (nomor dikosongkan sesuai aturan).'
            : 'Nomor berhasil diterbitkan: ' . $computed['nomor_naskah_jadi'];

        return redirect()->to(site_url('pegawai/riwayat'))
            ->with('toast_success', $msg);
    }

    public function riwayat()
    {
        $data = $this->baseViewData('riwayat-saya', 'Riwayat Pengajuan Nomor Saya', true);
        $userId = (int) session()->get('user_id');

        $model = new SuratKeluarModel();
        $data['myList'] = $model->getWithUser(['user_id' => $userId]);

        return view('pegawai/riwayat', $data);
    }
}
