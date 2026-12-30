<?php

namespace App\Controllers;

use App\Models\MasterJenisModel;
use App\Models\MasterKlasifikasiModel;
use App\Models\SuratKeluarModel;
use App\Models\SuratMasukModel;

class ApiController extends BaseController
{
    public function detailSuratKeluar(int $id)
    {
        $model = new SuratKeluarModel();
        $row = $model->findDetailWithUser($id);
        if (! $row) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Data surat keluar tidak ditemukan.']);
        }

        // Pegawai hanya boleh melihat detail miliknya sendiri; Admin boleh melihat semua
        $role = session()->get('user_role');
        if ($role !== 'admin' && (int) $row['user_id'] !== (int) session()->get('user_id')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Akses ditolak.']);
        }

        return $this->response->setJSON(['ok' => true, 'data' => $row]);
    }

    public function detailSuratMasuk(int $id)
    {
        if (session()->get('user_role') !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Khusus Admin TU.']);
        }

        $model = new SuratMasukModel();
        $row = $model->find($id);
        if (! $row) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Data surat masuk tidak ditemukan.']);
        }

        return $this->response->setJSON(['ok' => true, 'data' => $row]);
    }

    public function jenisByKelompok()
    {
        $kelompok = trim((string) $this->request->getGet('kelompok'));
        $model = new MasterJenisModel();
        $rows = $kelompok !== '' ? $model->getByKelompok($kelompok) : [];

        return $this->response->setJSON(['ok' => true, 'data' => $rows]);
    }

    public function nomorByKode()
    {
        $kode = trim((string) $this->request->getGet('kode'));
        $role = (string) session()->get('user_role');
        $model = new MasterKlasifikasiModel();
        $rows = $kode !== '' ? $model->getDistinctNomor($kode, $role) : [];

        return $this->response->setJSON(['ok' => true, 'data' => $rows]);
    }

    public function subnomorByNomor()
    {
        $kode  = trim((string) $this->request->getGet('kode'));
        $nomor = trim((string) $this->request->getGet('nomor'));
        $role  = (string) session()->get('user_role');
        $model = new MasterKlasifikasiModel();
        $rows  = ($kode !== '' && $nomor !== '') ? $model->getSubnomorList($kode, $nomor, $role) : [];

        return $this->response->setJSON(['ok' => true, 'data' => $rows]);
    }

    public function previewNomor()
    {
        $payload = $this->request->getPost();
        if (empty($payload)) {
            $contentType = (string) $this->request->getHeaderLine('Content-Type');
            if (stripos($contentType, 'application/json') !== false) {
                $payload = $this->request->getJSON(true) ?: [];
            }
        }
        $role    = (string) session()->get('user_role');
        $kode    = strtoupper(trim((string) ($payload['kode_klasifikasi'] ?? '')));

        if ($role === 'teknisi_pk' && $kode !== '' && $kode !== 'PK') {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'         => false,
                'error'      => 'User Teknis (PK) hanya diperbolehkan menggunakan kode klasifikasi PK.',
                'csrf_token' => csrf_hash(),
            ]);
        }
        if ($role === 'umum' && $kode === 'PK') {
            return $this->response->setStatusCode(403)->setJSON([
                'ok'         => false,
                'error'      => 'User Umum hanya diperbolehkan menggunakan kode klasifikasi Non-PK.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $model = new SuratKeluarModel();
        $result = $model->computeAutoNumber($payload ?? []);

        return $this->response->setJSON([
            'ok'         => true,
            'result'     => $result,
            'csrf_token' => csrf_hash(),
        ]);
    }
}
