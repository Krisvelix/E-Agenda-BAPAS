<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEAgendaSchema extends Migration
{
    public function up()
    {
        // 1. users
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'nip'          => ['type' => 'VARCHAR', 'constraint' => 30],
            'jabatan'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'username'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'password'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'         => ['type' => 'ENUM', 'constraint' => ['admin', 'teknisi_pk', 'umum'], 'default' => 'umum'],
            'foto_profil'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status_aktif' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nip');
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);

        // 2. master_jenis
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelompok'     => ['type' => 'ENUM', 'constraint' => ['Arahan', 'Korespondensi', 'Khusus']],
            'subkelompok'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'jenis_naskah' => ['type' => 'VARCHAR', 'constraint' => 120],
            'pola_nomor'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'format_nomor' => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('kelompok');
        $this->forge->createTable('master_jenis', true, ['ENGINE' => 'InnoDB']);

        // 3. master_klasifikasi
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_klasifikasi'  => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama_kode'         => ['type' => 'VARCHAR', 'constraint' => 120],
            'nomor_klasifikasi' => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama_nomor'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'subnomor'          => ['type' => 'VARCHAR', 'constraint' => 10],
            'uraian'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'kategori_role'     => ['type' => 'ENUM', 'constraint' => ['teknisi', 'umum', 'semua'], 'default' => 'umum'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['kode_klasifikasi', 'nomor_klasifikasi', 'subnomor']);
        $this->forge->addKey('kategori_role');
        $this->forge->createTable('master_klasifikasi', true, ['ENGINE' => 'InnoDB']);

        // 4. surat_keluar (8 Parameter Auto-Numbering)
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'klasifikasi_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tanggal_surat'     => ['type' => 'DATE'],
            'kelompok'          => ['type' => 'ENUM', 'constraint' => ['Arahan', 'Korespondensi', 'Khusus']],
            'jenis_naskah'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'kode_unit'         => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'WP.9.PAS.17'],
            'kode_klasifikasi'  => ['type' => 'VARCHAR', 'constraint' => 10],
            'nomor_klasifikasi' => ['type' => 'VARCHAR', 'constraint' => 10],
            'subnomor'          => ['type' => 'VARCHAR', 'constraint' => 10],
            'keamanan'          => ['type' => 'ENUM', 'constraint' => ['B', 'R', 'SR', 'S', 'SS'], 'default' => 'B'],
            'nomor_urut'        => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'tahun'             => ['type' => 'YEAR'],
            'nomor_naskah_jadi' => ['type' => 'VARCHAR', 'constraint' => 140, 'null' => true],
            'perihal'           => ['type' => 'TEXT'],
            'tujuan'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'penandatangan'     => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung'],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'Terbit'],
            'tautan_dokumen'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'keterangan'        => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['tahun', 'kelompok', 'jenis_naskah', 'kode_unit', 'kode_klasifikasi', 'nomor_klasifikasi', 'subnomor', 'keamanan'], false, false, 'idx_8param_guard');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('jenis_id', 'master_jenis', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('klasifikasi_id', 'master_klasifikasi', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('surat_keluar', true, ['ENGINE' => 'InnoDB']);

        // 5. surat_masuk (14 Kolom & Status Disposisi)
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'admin_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal_terima'    => ['type' => 'DATE'],
            'kelompok'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'jenis_naskah'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'pengirim'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'nomor_surat_asli'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'tanggal_surat'     => ['type' => 'DATE'],
            'perihal'           => ['type' => 'TEXT'],
            'kode_klasifikasi'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'nomor_klasifikasi' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'subnomor'          => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'keamanan'          => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => 'B'],
            'disposisi_kepada'  => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'tindak_lanjut'     => ['type' => 'TEXT', 'null' => true],
            'status_disposisi'  => ['type' => 'ENUM', 'constraint' => ['Belum Didisposisi', 'Didisposisi', 'Selesai'], 'default' => 'Belum Didisposisi'],
            'tautan_dokumen'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'keterangan'        => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status_disposisi');
        $this->forge->addKey('tanggal_terima');
        $this->forge->addForeignKey('admin_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('surat_masuk', true, ['ENGINE' => 'InnoDB']);

        // 6. notifikasi
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'surat_keluar_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'judul'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'nomor_surat'     => ['type' => 'VARCHAR', 'constraint' => 140, 'null' => true],
            'pesan'           => ['type' => 'TEXT'],
            'is_read'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['is_read', 'created_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('surat_keluar_id', 'surat_keluar', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifikasi', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('notifikasi', true);
        $this->forge->dropTable('surat_masuk', true);
        $this->forge->dropTable('surat_keluar', true);
        $this->forge->dropTable('master_klasifikasi', true);
        $this->forge->dropTable('master_jenis', true);
        $this->forge->dropTable('users', true);
    }
}
