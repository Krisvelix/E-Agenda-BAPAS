<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterKlasifikasiModel extends Model
{
    protected $table            = 'master_klasifikasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_klasifikasi',
        'nama_kode',
        'nomor_klasifikasi',
        'nama_nomor',
        'subnomor',
        'uraian',
        'kategori_role',
    ];

    private static bool $checked = false;

    /**
     * Pastikan tabel master_klasifikasi selalu sinkron dengan 303 baris hierarki Excel MODEL BUKU AGENDA 2026-3.xlsx
     */
    public function ensureSynced(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        $rows = require APPPATH . 'Database/Data/master_klasifikasi_excel.php';
        $count = $this->db->table($this->table)->countAllResults();

        if ($count === count($rows)) {
            return;
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('surat_keluar')->set(['klasifikasi_id' => null])->where('klasifikasi_id IS NOT NULL', null, false)->update();
        $this->db->table($this->table)->truncate();

        $batch = [];
        foreach ($rows as $r) {
            $batch[] = [
                'kode_klasifikasi'  => $r[0],
                'nama_kode'         => $r[1],
                'nomor_klasifikasi' => $r[2],
                'nama_nomor'        => $r[3],
                'subnomor'          => $r[4],
                'uraian'            => $r[5],
                'kategori_role'     => $r[6],
            ];
        }

        foreach (array_chunk($batch, 100) as $chunk) {
            $this->db->table($this->table)->insertBatch($chunk);
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function getDistinctKodeByRole(string $userRole): array
    {
        $this->ensureSynced();

        $builder = $this->db->table($this->table)
            ->select('kode_klasifikasi, nama_kode, MIN(id) AS sort_id')
            ->groupBy('kode_klasifikasi, nama_kode');

        if ($userRole === 'teknisi_pk') {
            $builder->where('kategori_role', 'teknisi');
        } elseif ($userRole === 'umum') {
            $builder->where('kategori_role', 'umum');
        }

        return $builder->orderBy('sort_id', 'ASC')->get()->getResultArray();
    }

    public function getDistinctNomor(string $kode, string $userRole): array
    {
        $this->ensureSynced();

        $builder = $this->db->table($this->table)
            ->select('nomor_klasifikasi, nama_nomor, MIN(id) AS sort_id')
            ->where('kode_klasifikasi', $kode)
            ->groupBy('nomor_klasifikasi, nama_nomor');

        if ($userRole === 'teknisi_pk') {
            $builder->where('kategori_role', 'teknisi');
        } elseif ($userRole === 'umum') {
            $builder->where('kategori_role', 'umum');
        }

        return $builder->orderBy('CAST(nomor_klasifikasi AS UNSIGNED)', 'ASC', false)
            ->orderBy('sort_id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getSubnomorList(string $kode, string $nomor, string $userRole): array
    {
        $this->ensureSynced();

        $builder = $this->db->table($this->table)
            ->select('id, subnomor, uraian')
            ->where('kode_klasifikasi', $kode)
            ->where('nomor_klasifikasi', $nomor);

        if ($userRole === 'teknisi_pk') {
            $builder->where('kategori_role', 'teknisi');
        } elseif ($userRole === 'umum') {
            $builder->where('kategori_role', 'umum');
        }

        $rows = $builder->orderBy('id', 'ASC')->get()->getResultArray();

        if (empty($rows)) {
            return [[
                'id'       => 0,
                'subnomor' => '-',
                'uraian'   => 'Tanpa Subnomor',
            ]];
        }

        return $rows;
    }

    /**
     * Daftar ringkas seluruh kode klasifikasi Level 2 (PR.01 .. PK.11) untuk referensi Input Register Masuk Admin
     */
    public function getAllLevel2Options(): array
    {
        $this->ensureSynced();

        return $this->db->table($this->table)
            ->select('kode_klasifikasi, nama_kode, nomor_klasifikasi, nama_nomor, MIN(id) AS sort_id')
            ->groupBy('kode_klasifikasi, nama_kode, nomor_klasifikasi, nama_nomor')
            ->orderBy('sort_id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
