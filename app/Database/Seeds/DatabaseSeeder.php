<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UsersSeeder');
        $this->call('MasterJenisSeeder');
        $this->call('MasterKlasifikasiSeeder');
        $this->call('SampleAgendaSeeder');
    }
}
