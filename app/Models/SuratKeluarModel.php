<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table            = 'surat_keluar';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'jenis_id',
        'klasifikasi_id',
        'tanggal_surat',
        'kelompok',
        'jenis_naskah',
        'kode_unit',
        'kode_klasifikasi',
        'nomor_klasifikasi',
        'subnomor',
        'keamanan',
        'nomor_urut',
        'tahun',
        'nomor_naskah_jadi',
        'perihal',
        'tujuan',
        'penandatangan',
        'status',
        'tautan_dokumen',
        'keterangan',
    ];

    /**
     * Format kode klasifikasi bersih dari 3 level (Kode, Nomor, Subnomor).
     * - Jika subnomor '-' / kosong (misal PK 01) => "PK.01"
     * - Jika subnomor '01.07' untuk nomor '07'    => "PK.07.01"
     * - Jika subnomor '01.13' untuk nomor '01'    => "UM.01.13"
     */
    private function buildKlasifikasiSegment(string $kode, string $nomor, string $sub): string
    {
        $kode  = strtoupper(trim($kode));
        $nomor = trim($nomor);
        $sub   = trim($sub);

        if ($sub === '' || $sub === '-') {
            return $kode . '.' . $nomor;
        }

        if (str_contains($sub, '.')) {
            [$p1, $p2] = explode('.', $sub, 2);
            if ($p2 === $nomor) {
                $sub = $p1;
            } elseif ($p1 === $nomor) {
                $sub = $p2;
            }
        }

        return $kode . '.' . $nomor . '.' . $sub;
    }

    /**
     * Mesin Penomoran Otomatis 100% sesuai sheet Master Jenis, Aturan Penomoran & Register Keluar
     * pada MODEL BUKU AGENDA 2026-3.xlsx:
     *
     * 1. Pengaturan (Peraturan perundang-undangan, Instruksi, Surat Edaran, SOP Administrasi Pemerintahan):
     *    Nomor [nomor_urut] Tahun [tahun]
     * 2. Penetapan (Keputusan):
     *    [Kode Unit]/[nomor_urut]/[Kode Klasifikasi].[Nomor].[Subnomor]/[tahun]
     * 3. Penugasan (Surat Perintah):
     *    [Kode Unit]/[Kode Klasifikasi].[Nomor].[Subnomor]/[nomor_urut]
     * 4. Korespondensi Internal (Nota Dinas, Memorandum, Surat Undangan Internal):
     *    [Kode Unit]/[Kode Klasifikasi].[Nomor].[Subnomor]/[nomor_urut]/[tahun]
     * 5. Korespondensi Eksternal (Surat Dinas):
     *    [Kode Unit]/[Keamanan]/[Kode Klasifikasi].[Nomor].[Subnomor]/[nomor_urut]/[tahun]
     * 6. Naskah Dinas Khusus (15 jenis khusus):
     *    [Kode Unit]/[Kode Klasifikasi].[Nomor].[Subnomor]/[nomor_urut]/[tahun]
     * 7. Disposisi:
     *    Tidak menghasilkan nomor otomatis (kosong / NULL).
     */
    public function computeAutoNumber(array $params): array
    {
        $tanggal   = trim((string) ($params['tanggal_surat'] ?? ''));
        $tahun     = $tanggal !== '' ? (int) substr($tanggal, 0, 4) : (int) date('Y');
        $kelompok  = trim((string) ($params['kelompok'] ?? ''));
        $jenis     = trim((string) ($params['jenis_naskah'] ?? ''));
        $kodeUnit  = rtrim(trim((string) ($params['kode_unit'] ?? 'WP.9.PAS.17')), '.');
        $kodeKlas  = strtoupper(trim((string) ($params['kode_klasifikasi'] ?? '')));
        $nomorKlas = trim((string) ($params['nomor_klasifikasi'] ?? ''));
        $subnomor  = trim((string) ($params['subnomor'] ?? ''));
        $keamanan  = strtoupper(trim((string) ($params['keamanan'] ?? '')));

        if (strcasecmp($jenis, 'Disposisi') === 0) {
            return [
                'ready'             => true,
                'is_disposisi'      => true,
                'pola_label'        => 'Disposisi (Tanpa Nomor Otomatis)',
                'tahun'             => $tahun,
                'nomor_urut'        => null,
                'nomor_naskah_jadi' => null,
                'message'           => 'Disposisi tidak menggunakan penomoran otomatis sesuai ketentuan Tata Naskah Dinas.',
            ];
        }

        if (
            $tanggal === '' || $kelompok === '' || $jenis === '' || $kodeUnit === '' ||
            $kodeKlas === '' || $nomorKlas === '' || $subnomor === '' || $keamanan === ''
        ) {
            return [
                'ready'             => false,
                'is_disposisi'      => false,
                'pola_label'        => '',
                'tahun'             => $tahun,
                'nomor_urut'        => null,
                'nomor_naskah_jadi' => null,
                'message'           => 'Lengkapi seluruh 8 parameter di atas untuk menampilkan nomor urut otomatis.',
            ];
        }

        // Hitung MAX(nomor_urut) + 1 berdasarkan kunci kode unit, klasifikasi (3 level), dan tahun sesuai Excel COUNTIFS
        $row = $this->db->table($this->table)
            ->selectMax('nomor_urut', 'max_urut')
            ->where('tahun', $tahun)
            ->where('kode_unit', $kodeUnit)
            ->where('kode_klasifikasi', $kodeKlas)
            ->where('nomor_klasifikasi', $nomorKlas)
            ->where('subnomor', $subnomor)
            ->where('jenis_naskah !=', 'Disposisi')
            ->get()
            ->getRowArray();

        $nextUrut  = ((int) ($row['max_urut'] ?? 0)) + 1;
        $klasFull  = $this->buildKlasifikasiSegment($kodeKlas, $nomorKlas, $subnomor);
        $polaLabel = 'Naskah Dinas Khusus';

        if (strcasecmp($kelompok, 'Arahan') === 0) {
            if (strcasecmp($jenis, 'Keputusan') === 0) {
                $polaLabel = 'Penetapan (Keputusan)';
                $nomorJadi = sprintf('%s/%d/%s/%d', $kodeUnit, $nextUrut, $klasFull, $tahun);
            } elseif (strcasecmp($jenis, 'Surat Perintah') === 0) {
                $polaLabel = 'Penugasan (Surat Perintah)';
                $nomorJadi = sprintf('%s/%s/%d', $kodeUnit, $klasFull, $nextUrut);
            } else {
                // Peraturan perundang-undangan, Instruksi, Surat Edaran, SOP Administrasi Pemerintahan
                $polaLabel = 'Pengaturan';
                $nomorJadi = sprintf('Nomor %d Tahun %d', $nextUrut, $tahun);
            }
        } elseif (strcasecmp($kelompok, 'Korespondensi') === 0) {
            if (strcasecmp($jenis, 'Surat Dinas') === 0) {
                $polaLabel = 'Korespondensi Eksternal (Surat Dinas)';
                $nomorJadi = sprintf('%s/%s/%s/%d/%d', $kodeUnit, $keamanan, $klasFull, $nextUrut, $tahun);
            } else {
                // Nota Dinas, Memorandum, Surat Undangan Internal
                $polaLabel = 'Korespondensi Internal';
                $nomorJadi = sprintf('%s/%s/%d/%d', $kodeUnit, $klasFull, $nextUrut, $tahun);
            }
        } else {
            // Kelompok Khusus (15 jenis)
            $polaLabel = 'Naskah Dinas Khusus';
            $nomorJadi = sprintf('%s/%s/%d/%d', $kodeUnit, $klasFull, $nextUrut, $tahun);
        }

        return [
            'ready'             => true,
            'is_disposisi'      => false,
            'pola_label'        => $polaLabel,
            'tahun'             => $tahun,
            'nomor_urut'        => $nextUrut,
            'nomor_naskah_jadi' => $nomorJadi,
            'message'           => 'Nomor siap diterbitkan sesuai pola ' . $polaLabel . '.',
        ];
    }

    public function getWithUser(array $filters = []): array
    {
        $builder = $this->db->table($this->table . ' sk')
            ->select('sk.*, u.nama AS pemohon_nama, u.nip AS pemohon_nip, u.jabatan AS pemohon_jabatan, u.role AS role_pemohon')
            ->join('users u', 'u.id = sk.user_id', 'left');

        if (! empty($filters['user_id'])) {
            $builder->where('sk.user_id', (int) $filters['user_id']);
        }
        if (! empty($filters['bidang']) && $filters['bidang'] !== 'semua') {
            $builder->where('u.role', $filters['bidang']);
        }
        if (! empty($filters['tahun'])) {
            $builder->where('sk.tahun', (int) $filters['tahun']);
        }
        if (! empty($filters['q'])) {
            $q = trim($filters['q']);
            $builder->groupStart()
                ->like('sk.nomor_naskah_jadi', $q)
                ->orLike('sk.perihal', $q)
                ->orLike('sk.tujuan', $q)
                ->orLike('u.nama', $q)
            ->groupEnd();
        }

        $builder->orderBy('sk.tanggal_surat', 'DESC')->orderBy('sk.id', 'DESC');

        if (! empty($filters['limit'])) {
            $builder->limit((int) $filters['limit']);
        }

        return $builder->get()->getResultArray();
    }

    public function findDetailWithUser(int $id): ?array
    {
        $row = $this->db->table($this->table . ' sk')
            ->select('sk.*, u.nama AS pemohon_nama, u.nip AS pemohon_nip, u.jabatan AS pemohon_jabatan, u.role AS role_pemohon')
            ->join('users u', 'u.id = sk.user_id', 'left')
            ->where('sk.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }
}
