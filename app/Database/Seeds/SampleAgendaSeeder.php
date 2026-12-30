<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleAgendaSeeder extends Seeder
{
    public function run()
    {
        $admin = $this->db->table('users')->where('username', 'admin')->get()->getRowArray();
        $budi  = $this->db->table('users')->where('username', 'budi.pk')->get()->getRowArray();
        $siti  = $this->db->table('users')->where('username', 'siti.umum')->get()->getRowArray();

        if (! $admin || ! $budi || ! $siti) {
            return;
        }

        if ($this->db->table('surat_keluar')->countAllResults() === 0) {
            $keluar = [
                [
                    'user_id'           => $budi['id'],
                    'tanggal_surat'     => '2026-01-12',
                    'kelompok'          => 'Korespondensi',
                    'jenis_naskah'      => 'Surat Dinas',
                    'kode_unit'         => 'WP.9.PAS.17',
                    'kode_klasifikasi'  => 'PK',
                    'nomor_klasifikasi' => '07',
                    'subnomor'          => '01.07',
                    'keamanan'          => 'B',
                    'nomor_urut'        => 1,
                    'tahun'             => 2026,
                    'nomor_naskah_jadi' => 'WP.9.PAS.17/B/PK.07.01/1/2026',
                    'perihal'           => 'Pengiriman Hasil Penelitian Kemasyarakatan (Litmas) Usulan Pembebasan Bersyarat a.n. Ahmad Fauzi',
                    'tujuan'            => 'Kepala Lembaga Pemasyarakatan Kelas I Bandar Lampung',
                    'penandatangan'     => 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung',
                    'status'            => 'Terbit',
                    'keterangan'        => 'Lampiran 1 berkas laporan Litmas PB',
                    'created_at'        => '2026-01-12 09:15:00',
                    'updated_at'        => '2026-01-12 09:15:00',
                ],
                [
                    'user_id'           => $siti['id'],
                    'tanggal_surat'     => '2026-01-15',
                    'kelompok'          => 'Korespondensi',
                    'jenis_naskah'      => 'Surat Undangan Internal',
                    'kode_unit'         => 'WP.9.PAS.17',
                    'kode_klasifikasi'  => 'UM',
                    'nomor_klasifikasi' => '03',
                    'subnomor'          => '01.03',
                    'keamanan'          => 'B',
                    'nomor_urut'        => 1,
                    'tahun'             => 2026,
                    'nomor_naskah_jadi' => 'WP.9.PAS.17/UM.03.01/1/2026',
                    'perihal'           => 'Undangan Rapat Koordinasi Evaluasi Capaian Kinerja Triwulan I Tahun 2026',
                    'tujuan'            => 'Seluruh Pejabat Struktural dan Jabatan Fungsional PK Bapas Bandar Lampung',
                    'penandatangan'     => 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung',
                    'status'            => 'Terbit',
                    'keterangan'        => 'Aula Bapas Kelas I Bandar Lampung',
                    'created_at'        => '2026-01-15 10:30:00',
                    'updated_at'        => '2026-01-15 10:30:00',
                ],
                [
                    'user_id'           => $budi['id'],
                    'tanggal_surat'     => '2026-01-20',
                    'kelompok'          => 'Arahan',
                    'jenis_naskah'      => 'Surat Perintah',
                    'kode_unit'         => 'WP.9.PAS.17',
                    'kode_klasifikasi'  => 'PK',
                    'nomor_klasifikasi' => '07',
                    'subnomor'          => '02.07',
                    'keamanan'          => 'R',
                    'nomor_urut'        => 1,
                    'tahun'             => 2026,
                    'nomor_naskah_jadi' => 'WP.9.PAS.17/PK.07.02/1',
                    'perihal'           => 'Surat Perintah Pendampingan Sidang Anak Berhadapan dengan Hukum di PN Tanjung Karang',
                    'tujuan'            => 'Pengadilan Negeri Tanjung Karang Kelas IA',
                    'penandatangan'     => 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung',
                    'status'            => 'Terbit',
                    'keterangan'        => 'Jadwal sidang 22 Januari 2026',
                    'created_at'        => '2026-01-20 08:45:00',
                    'updated_at'        => '2026-01-20 08:45:00',
                ],
                [
                    'user_id'           => $siti['id'],
                    'tanggal_surat'     => '2026-02-03',
                    'kelompok'          => 'Khusus',
                    'jenis_naskah'      => 'Laporan',
                    'kode_unit'         => 'WP.9.PAS.17',
                    'kode_klasifikasi'  => 'KU',
                    'nomor_klasifikasi' => '01',
                    'subnomor'          => '01.01',
                    'keamanan'          => 'B',
                    'nomor_urut'        => 1,
                    'tahun'             => 2026,
                    'nomor_naskah_jadi' => 'WP.9.PAS.17/KU.01.01/1/2026',
                    'perihal'           => 'Laporan Realisasi Penyerapan Anggaran Bulan Januari Tahun Anggaran 2026',
                    'tujuan'            => 'Kepala Kantor Wilayah Ditjen Pemasyarakatan Lampung',
                    'penandatangan'     => 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung',
                    'status'            => 'Terbit',
                    'keterangan'        => 'Tembusan Bagian Keuangan Kanwil',
                    'created_at'        => '2026-02-03 14:10:00',
                    'updated_at'        => '2026-02-03 14:10:00',
                ],
            ];

            $this->db->table('surat_keluar')->insertBatch($keluar);

            $latest = $this->db->table('surat_keluar')->orderBy('id', 'DESC')->limit(2)->get()->getResultArray();
            $notifs = [];
            foreach ($latest as $row) {
                $pemohon = $row['user_id'] == $budi['id'] ? $budi['nama'] . ' (User Teknis PK)' : $siti['nama'] . ' (User Umum)';
                $notifs[] = [
                    'user_id'         => $admin['id'],
                    'surat_keluar_id' => $row['id'],
                    'judul'           => $pemohon,
                    'nomor_surat'     => $row['nomor_naskah_jadi'],
                    'pesan'           => $row['perihal'],
                    'is_read'         => 0,
                    'created_at'      => $row['created_at'],
                ];
            }
            if (! empty($notifs)) {
                $this->db->table('notifikasi')->insertBatch($notifs);
            }
        }

        if ($this->db->table('surat_masuk')->countAllResults() === 0) {
            $masuk = [
                [
                    'admin_id'          => $admin['id'],
                    'tanggal_terima'    => '2026-01-14',
                    'kelompok'          => 'Korespondensi',
                    'jenis_naskah'      => 'Surat Dinas',
                    'pengirim'          => 'Kantor Wilayah Ditjen Pemasyarakatan Lampung',
                    'nomor_surat_asli'  => 'W.9-UM.01.01-108',
                    'tanggal_surat'     => '2026-01-12',
                    'perihal'           => 'Permintaan Data Rekapitulasi Klien Pemasyarakatan Aktif Semester II',
                    'kode_klasifikasi'  => 'UM.03.01',
                    'nomor_klasifikasi' => '03',
                    'subnomor'          => '01.03',
                    'keamanan'          => 'B',
                    'disposisi_kepada'  => 'Kasi Bimbingan Klien Dewasa & Anak',
                    'tindak_lanjut'     => 'Data rekapitulasi telah dikirimkan ke Kanwil Ditjenpas Lampung',
                    'status_disposisi'  => 'Selesai',
                    'tautan_dokumen'    => '',
                    'keterangan'        => 'Arsip lengkap',
                    'created_at'        => '2026-01-14 09:00:00',
                    'updated_at'        => '2026-01-16 15:00:00',
                ],
                [
                    'admin_id'          => $admin['id'],
                    'tanggal_terima'    => '2026-01-25',
                    'kelompok'          => 'Korespondensi',
                    'jenis_naskah'      => 'Surat Dinas',
                    'pengirim'          => 'Pengadilan Negeri Tanjung Karang Kelas IA',
                    'nomor_surat_asli'  => 'W9.U1/245/HK.01/I/2026',
                    'tanggal_surat'     => '2026-01-23',
                    'perihal'           => 'Pemberitahuan Jadwal Sidang Perkara Anak dan Permintaan Pendampingan PK',
                    'kode_klasifikasi'  => 'PK.07.02',
                    'nomor_klasifikasi' => '07',
                    'subnomor'          => '02.07',
                    'keamanan'          => 'R',
                    'disposisi_kepada'  => 'Subseksi Bimbingan Klien Anak',
                    'tindak_lanjut'     => 'Tugaskan PK Ahli Muda untuk pendampingan sidang anak',
                    'status_disposisi'  => 'Didisposisi',
                    'tautan_dokumen'    => '',
                    'keterangan'        => 'Segera ditindaklanjuti',
                    'created_at'        => '2026-01-25 11:20:00',
                    'updated_at'        => '2026-01-25 13:00:00',
                ],
                [
                    'admin_id'          => $admin['id'],
                    'tanggal_terima'    => '2026-02-05',
                    'kelompok'          => 'Arahan',
                    'jenis_naskah'      => 'Surat Edaran',
                    'pengirim'          => 'Sekretariat Jenderal Kementerian Imigrasi dan Pemasyarakatan RI',
                    'nomor_surat_asli'  => 'SEK-UM.04.01-19',
                    'tanggal_surat'     => '2026-02-02',
                    'perihal'           => 'Pedoman Penerapan Tata Naskah Dinas Elektronik dan Kode Unit Kerja Baru Tahun 2026',
                    'kode_klasifikasi'  => 'UM.01.01',
                    'nomor_klasifikasi' => '01',
                    'subnomor'          => '01.01',
                    'keamanan'          => 'B',
                    'disposisi_kepada'  => 'Kepala Urusan Tata Usaha',
                    'tindak_lanjut'     => 'Sosialisasikan kepada seluruh staf administrasi dan PK',
                    'status_disposisi'  => 'Belum Didisposisi',
                    'tautan_dokumen'    => '',
                    'keterangan'        => 'Menunggu arahan Kepala Bapas',
                    'created_at'        => '2026-02-05 08:30:00',
                    'updated_at'        => '2026-02-05 08:30:00',
                ],
            ];
            $this->db->table('surat_masuk')->insertBatch($masuk);
        }
    }
}
