<?php

namespace App\Models;

use CodeIgniter\Model;

class RekapModel extends Model
{
    protected $table      = 'v_rekap_nilai';
    protected $returnType = 'array';

    public function nilai(array $filter): array
    {
        $builder = $this->db->table('v_rekap_nilai');

        if (! empty($filter['q'])) {
            $builder->groupStart()
                ->like('nama_siswa', $filter['q'])
                ->orLike('nis', $filter['q'])
                ->groupEnd();
        }
        if (! empty($filter['kelas']) && is_array($filter['kelas'])) {
            $builder->whereIn('kelas_id', array_map('intval', $filter['kelas']));
        }
        $dari   = $filter['rata_dari'] ?? '';
        $sampai = $filter['rata_sampai'] ?? '';
        if ($dari !== '' && $sampai !== '') {
            $builder->where('rata_nilai BETWEEN ' . $this->db->escape((float) $dari) . ' AND ' . $this->db->escape((float) $sampai), null, false);
        } elseif ($dari !== '') {
            $builder->where('rata_nilai >=', (float) $dari);
        } elseif ($sampai !== '') {
            $builder->where('rata_nilai <=', (float) $sampai);
        }

        return $builder->orderBy('nama_siswa', 'ASC')->get()->getResultArray();
    }

    public function absensi(array $filter): array
    {
        $builder = $this->db->table('v_rekap_absensi');

        if (! empty($filter['q'])) {
            $builder->groupStart()
                ->like('nama_siswa', $filter['q'])
                ->orLike('nis', $filter['q'])
                ->groupEnd();
        }
        if (! empty($filter['kelas']) && is_array($filter['kelas'])) {
            $builder->whereIn('kelas_id', array_map('intval', $filter['kelas']));
        }
        if (($filter['rata_dari'] ?? '') !== '' || ($filter['rata_sampai'] ?? '') !== '') {
            $ids = array_column($this->nilai($filter), 'siswa_id');
            $builder->whereIn('siswa_id', $ids === [] ? [0] : $ids);
        }

        return $builder->orderBy('nama_siswa', 'ASC')->get()->getResultArray();
    }
}