<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['username', 'password_hash', 'role', 'is_super_admin', 'is_active', 'last_login_at'];
    protected $useTimestamps = true;

    public function findByUsername(string $username): ?array
    {
        $row = $this->db->table('users u')
            ->select('u.*, COALESCE(g.nama, s.nama, w.nama) AS nama, g.id AS guru_id, s.id AS siswa_id, w.id AS wali_id')
            ->join('guru g', 'g.user_id = u.id', 'left')
            ->join('siswa s', 's.user_id = u.id', 'left')
            ->join('wali w', 'w.user_id = u.id', 'left')
            ->where('u.username', $username)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }
}