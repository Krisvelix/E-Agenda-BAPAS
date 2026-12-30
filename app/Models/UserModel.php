<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nama',
        'nip',
        'jabatan',
        'username',
        'password',
        'role',
        'foto_profil',
        'status_aktif',
    ];

    public function findByUsernameOrNip(string $identity): ?array
    {
        $clean = trim($identity);
        return $this->groupStart()
                ->where('username', $clean)
                ->orWhere('nip', $clean)
            ->groupEnd()
            ->where('status_aktif', 1)
            ->first();
    }

    public function getPegawaiList(): array
    {
        return $this->where('role !=', 'admin')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    public function getAdminSigner(): ?array
    {
        return $this->where('role', 'admin')
            ->where('status_aktif', 1)
            ->orderBy('id', 'ASC')
            ->first();
    }
}
