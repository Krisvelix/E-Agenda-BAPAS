<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table            = 'notifikasi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;
    protected $allowedFields    = [
        'user_id',
        'surat_keluar_id',
        'judul',
        'nomor_surat',
        'pesan',
        'is_read',
        'created_at',
    ];

    public function getForAdmin(int $limit = 15): array
    {
        return $this->orderBy('is_read', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    public function countUnread(): int
    {
        return $this->where('is_read', 0)->countAllResults();
    }

    public function notifyAdmins(int $suratKeluarId, string $pemohonLabel, ?string $nomorSurat, string $perihal): void
    {
        $admins = $this->db->table('users')
            ->select('id')
            ->where('role', 'admin')
            ->where('status_aktif', 1)
            ->get()
            ->getResultArray();

        $now = date('Y-m-d H:i:s');
        foreach ($admins as $adm) {
            $this->insert([
                'user_id'         => $adm['id'],
                'surat_keluar_id' => $suratKeluarId,
                'judul'           => $pemohonLabel,
                'nomor_surat'     => $nomorSurat ?: '— Disposisi (Tanpa Nomor) —',
                'pesan'           => $perihal,
                'is_read'         => 0,
                'created_at'      => $now,
            ]);
        }
    }
}
