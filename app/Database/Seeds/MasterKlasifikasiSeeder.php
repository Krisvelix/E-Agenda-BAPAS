<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterKlasifikasiSeeder extends Seeder
{
    public function run()
    {
        $rows = require APPPATH . 'Database/Data/master_klasifikasi_excel.php';
        $currentCount = $this->db->table('master_klasifikasi')->countAllResults();

        if ($currentCount === count($rows)) {
            return;
        }

        // Sinkronisasi aman 303 baris hierarki klasifikasi Excel tanpa menghapus surat_keluar
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('surat_keluar')->set(['klasifikasi_id' => null])->where('klasifikasi_id IS NOT NULL', null, false)->update();
        $this->db->table('master_klasifikasi')->truncate();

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
            $this->db->table('master_klasifikasi')->insertBatch($chunk);
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
