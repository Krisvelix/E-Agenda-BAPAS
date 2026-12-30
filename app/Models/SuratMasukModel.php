<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratMasukModel extends Model
{
    protected $table            = 'surat_masuk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'admin_id',
        'tanggal_terima',
        'kelompok',
        'jenis_naskah',
        'pengirim',
        'nomor_surat_asli',
        'tanggal_surat',
        'perihal',
        'kode_klasifikasi',
        'nomor_klasifikasi',
        'subnomor',
        'keamanan',
        'disposisi_kepada',
        'tindak_lanjut',
        'status_disposisi',
        'tautan_dokumen',
        'keterangan',
    ];

    public function getFiltered(array $filters = []): array
    {
        $builder = $this->db->table($this->table);

        if (! empty($filters['status']) && $filters['status'] !== 'semua') {
            $builder->where('status_disposisi', $filters['status']);
        }
        if (! empty($filters['tahun'])) {
            $builder->like('tanggal_terima', $filters['tahun'] . '-', 'after');
        }
        if (! empty($filters['q'])) {
            $q = trim($filters['q']);
            $builder->groupStart()
                ->like('nomor_surat_asli', $q)
                ->orLike('pengirim', $q)
                ->orLike('perihal', $q)
                ->orLike('disposisi_kepada', $q)
            ->groupEnd();
        }

        return $builder->orderBy('tanggal_terima', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
