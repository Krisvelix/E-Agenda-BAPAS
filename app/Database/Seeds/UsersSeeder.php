<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $hash123 = password_hash('123', PASSWORD_BCRYPT);

        $users = [
            [
                'nama'         => 'Rina Kartika, S.H.',
                'nip'          => '198604122010122001',
                'jabatan'      => 'Kepala Urusan Tata Usaha',
                'username'     => 'admin',
                'password'     => $hash123,
                'role'         => 'admin',
                'foto_profil'  => null,
                'status_aktif' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'nama'         => 'Budi Santoso, S.H.',
                'nip'          => '199108172017121002',
                'jabatan'      => 'Pembimbing Kemasyarakatan Ahli Muda',
                'username'     => 'budi.pk',
                'password'     => $hash123,
                'role'         => 'teknisi_pk',
                'foto_profil'  => null,
                'status_aktif' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'nama'         => 'Siti Aminah, S.Sos.',
                'nip'          => '199311052019022003',
                'jabatan'      => 'Pengelola Administrasi Kepegawaian',
                'username'     => 'siti.umum',
                'password'     => $hash123,
                'role'         => 'umum',
                'foto_profil'  => null,
                'status_aktif' => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($users as $u) {
            $exists = $this->db->table('users')->where('username', $u['username'])->countAllResults();
            if ($exists === 0) {
                $this->db->table('users')->insert($u);
            }
        }
    }
}
