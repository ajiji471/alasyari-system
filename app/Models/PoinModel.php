<?php

namespace App\Models;

use CodeIgniter\Model;

class PoinModel extends Model
{
    protected $table      = 'point_log';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /**
     * Jumlah poin (net, yang tidak dibatalkan) per siswa dalam satu tahun ajaran,
     * dikembalikan sebagai [target_id => total]. Satu query untuk banyak siswa,
     * menggantikan satu query per siswa.
     *
     * @param int[] $siswaIds
     * @return array<int,int>
     */
    public function totalPerSiswa(array $siswaIds, int $tahunAjaranId): array
    {
        if ($siswaIds === []) {
            return [];
        }

        $rows = $this->select('target_id, SUM(nilai) AS total')
            ->where('target_type', 'siswa')
            ->whereIn('target_id', $siswaIds)
            ->where('tahun_ajaran_id', $tahunAjaranId)
            ->where('dibatalkan', 0)
            ->groupBy('target_id')
            ->get()->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['target_id']] = (int) $row['total'];
        }

        return $result;
    }

    /**
     * Ambil semua poin aktif milik sebuah agenda dalam satu query.
     *
     * @return array[]
     */
    public function aktifUntukAgenda(int $agendaId): array
    {
        return $this->where('agenda_id', $agendaId)
            ->where('dibatalkan', 0)
            ->get()->getResultArray();
    }
}