<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterJenisModel extends Model
{
    protected $table            = 'master_jenis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kelompok',
        'subkelompok',
        'jenis_naskah',
        'pola_nomor',
        'format_nomor',
    ];

    private static bool $checked = false;

    /**
     * Pastikan tabel master_jenis selalu sinkron dengan 26 jenis resmi Excel MODEL BUKU AGENDA 2026-3.xlsx
     */
    public function ensureSynced(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        $rows = require APPPATH . 'Database/Data/master_jenis_excel.php';
        $count = $this->db->table($this->table)->countAllResults();
        $hasLegacy = $this->db->table($this->table)->where('jenis_naskah', 'Surat Tugas')->countAllResults();

        if ($count === count($rows) && $hasLegacy === 0) {
            return;
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('surat_keluar')->set(['jenis_id' => null])->where('jenis_id IS NOT NULL', null, false)->update();
        $this->db->table($this->table)->truncate();

        $batch = [];
        foreach ($rows as $r) {
            $batch[] = [
                'kelompok'     => $r[0],
                'subkelompok'  => $r[1],
                'jenis_naskah' => $r[2],
                'pola_nomor'   => $r[3],
                'format_nomor' => $r[4],
            ];
        }
        $this->db->table($this->table)->insertBatch($batch);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function getKelompokList(): array
    {
        return ['Arahan', 'Korespondensi', 'Khusus'];
    }

    public function getByKelompok(string $kelompok): array
    {
        $this->ensureSynced();

        return $this->where('kelompok', $kelompok)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function getGroupedByKelompok(): array
    {
        $this->ensureSynced();

        $grouped = ['Arahan' => [], 'Korespondensi' => [], 'Khusus' => []];
        foreach ($this->orderBy('id', 'ASC')->findAll() as $row) {
            $grouped[$row['kelompok']][] = $row['jenis_naskah'];
        }

        return $grouped;
    }
}
