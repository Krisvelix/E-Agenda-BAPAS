<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MasterJenisModel;
use App\Models\MasterKlasifikasiModel;
use App\Models\SuratMasukModel;

class SuratMasukController extends BaseController
{
    public function index()
    {
        $data = $this->baseViewData('histori-masuk', 'Histori & Disposisi Register Masuk', false);

        $status = trim((string) ($this->request->getGet('status') ?? 'semua'));
        $q      = trim((string) ($this->request->getGet('q') ?? ''));

        $masukModel = new SuratMasukModel();
        $jenisModel = new MasterJenisModel();
        $klasModel  = new MasterKlasifikasiModel();

        $data['suratMasuk']         = $masukModel->getFiltered(['status' => $status, 'q' => $q]);
        $data['totalSemua']         = $masukModel->countAllResults();
        $data['filterStatus']       = $status;
        $data['searchQuery']        = $q;
        $data['kelompokList']       = $jenisModel->getKelompokList();
        $data['jenisByKelompok']    = $jenisModel->getGroupedByKelompok();
        $data['klasifikasiOptions'] = $klasModel->getAllLevel2Options();
        $data['openModal']          = $this->request->getGet('modal') === 'input';

        return view('admin/histori_masuk', $data);
    }

    public function inputPage()
    {
        return redirect()->to(site_url('admin/histori-masuk?modal=input'));
    }

    public function store()
    {
        $klasRaw = trim((string) $this->request->getPost('kode_klasifikasi'));
        $parts   = explode('.', $klasRaw);

        $payload = [
            'admin_id'          => (int) session()->get('user_id'),
            'tanggal_terima'    => trim((string) $this->request->getPost('tanggal_terima')) ?: date('Y-m-d'),
            'kelompok'          => trim((string) $this->request->getPost('kelompok')),
            'jenis_naskah'      => trim((string) $this->request->getPost('jenis_naskah')),
            'pengirim'          => trim((string) $this->request->getPost('pengirim')),
            'nomor_surat_asli'  => trim((string) $this->request->getPost('nomor_surat_asli')),
            'tanggal_surat'     => trim((string) $this->request->getPost('tanggal_surat')) ?: date('Y-m-d'),
            'perihal'           => trim((string) $this->request->getPost('perihal')),
            'kode_klasifikasi'  => $klasRaw ?: 'UM.01',
            'nomor_klasifikasi' => $parts[1] ?? '01',
            'subnomor'          => $parts[2] ?? '-',
            'keamanan'          => trim((string) $this->request->getPost('keamanan')) ?: 'B',
            'disposisi_kepada'  => trim((string) $this->request->getPost('disposisi_kepada')),
            'tindak_lanjut'     => trim((string) $this->request->getPost('tindak_lanjut')),
            'status_disposisi'  => trim((string) $this->request->getPost('status_disposisi')) ?: 'Belum Didisposisi',
            'tautan_dokumen'    => trim((string) $this->request->getPost('tautan_dokumen')),
            'keterangan'        => trim((string) $this->request->getPost('keterangan')),
        ];

        if ($payload['pengirim'] === '' || $payload['nomor_surat_asli'] === '' || $payload['perihal'] === '') {
            return redirect()->to(site_url('admin/histori-masuk?modal=input'))
                ->with('toast_error', 'Asal/Pengirim, Nomor Surat Pengirim, dan Perihal wajib diisi.');
        }

        $masukModel = new SuratMasukModel();
        $masukModel->insert($payload);

        return redirect()->to(site_url('admin/histori-masuk'))
            ->with('toast_success', 'Register surat masuk (14 kolom) berhasil disimpan.');
    }

    public function update(int $id)
    {
        $masukModel = new SuratMasukModel();
        if (! $masukModel->find($id)) {
            return redirect()->to(site_url('admin/histori-masuk'))
                ->with('toast_error', 'Data surat masuk tidak ditemukan.');
        }

        $klasRaw = trim((string) $this->request->getPost('kode_klasifikasi'));
        $parts   = explode('.', $klasRaw);

        $masukModel->update($id, [
            'tanggal_terima'    => trim((string) $this->request->getPost('tanggal_terima')),
            'kelompok'          => trim((string) $this->request->getPost('kelompok')),
            'jenis_naskah'      => trim((string) $this->request->getPost('jenis_naskah')),
            'pengirim'          => trim((string) $this->request->getPost('pengirim')),
            'nomor_surat_asli'  => trim((string) $this->request->getPost('nomor_surat_asli')),
            'tanggal_surat'     => trim((string) $this->request->getPost('tanggal_surat')),
            'perihal'           => trim((string) $this->request->getPost('perihal')),
            'kode_klasifikasi'  => $klasRaw ?: 'UM.01',
            'nomor_klasifikasi' => $parts[1] ?? '01',
            'subnomor'          => $parts[2] ?? '-',
            'keamanan'          => trim((string) $this->request->getPost('keamanan')) ?: 'B',
            'disposisi_kepada'  => trim((string) $this->request->getPost('disposisi_kepada')),
            'tindak_lanjut'     => trim((string) $this->request->getPost('tindak_lanjut')),
            'status_disposisi'  => trim((string) $this->request->getPost('status_disposisi')) ?: 'Belum Didisposisi',
            'tautan_dokumen'    => trim((string) $this->request->getPost('tautan_dokumen')),
            'keterangan'        => trim((string) $this->request->getPost('keterangan')),
        ]);

        return redirect()->to(site_url('admin/histori-masuk'))
            ->with('toast_success', 'Data register masuk & status disposisi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $masukModel = new SuratMasukModel();
        $masukModel->delete($id);

        return redirect()->to(site_url('admin/histori-masuk'))
            ->with('toast_info', 'Data register masuk berhasil dihapus.');
    }
}
