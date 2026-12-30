<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterJenisSeeder extends Seeder
{
    public function run()
    {
        $rows = require APPPATH . 'Database/Data/master_jenis_excel.php';
        $currentCount = $this->db->table('master_jenis')->countAllResults();

        if ($currentCount === count($rows)) {
            $hasSuratTugas = $this->db->table('master_jenis')
                ->where('jenis_naskah', 'Surat Tugas')
                ->countAllResults();
            if ($hasSuratTugas === 0) {
                return;
            }
        }

        // Sinkronisasi aman tanpa menghapus data surat_keluar yang sudah ada
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('surat_keluar')->set(['jenis_id' => null])->where('jenis_id IS NOT NULL', null, false)->update();
        $this->db->table('master_jenis')->truncate();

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
        $this->db->table('master_jenis')->insertBatch($batch);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
