<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table         = 'siswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nis', 'nama', 'jenis_kelamin', 'kelas_id', 'tanggal_lahir', 'alamat'];
    protected $useTimestamps = true;

    public function filtered(array $f): array
    {
        $builder = $this->select('siswa.*, kelas.nama AS nama_kelas')
            ->join('kelas', 'kelas.id = siswa.kelas_id');

        if (! empty($f['q'])) {
            $builder->groupStart()
                ->like('siswa.nama', $f['q'])
                ->orLike('siswa.nis', $f['q'])
                ->groupEnd();
        }

        if (! empty($f['kecuali'])) {
            $builder->notLike('siswa.nama', $f['kecuali']);
        }

        if (! empty($f['kelas']) && is_array($f['kelas'])) {
            $builder->whereIn('siswa.kelas_id', array_map('intval', $f['kelas']));
        }

        $dari   = $f['lahir_dari'] ?? '';
        $sampai = $f['lahir_sampai'] ?? '';
        if ($dari !== '' && $sampai !== '') {
            $builder->where(
                'siswa.tanggal_lahir BETWEEN ' . $this->db->escape($dari) . ' AND ' . $this->db->escape($sampai),
                null,
                false
            );
        } elseif ($dari !== '') {
            $builder->where('siswa.tanggal_lahir >=', $dari);
        } elseif ($sampai !== '') {
            $builder->where('siswa.tanggal_lahir <=', $sampai);
        }

        return $builder->orderBy('siswa.nama', 'ASC')->findAll();
    }
}