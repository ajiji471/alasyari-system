<?php

namespace App\Controllers;

class KelasAdmin extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $kelas = $db->table('kelas k')
            ->select('k.id, k.tingkat, COUNT(s.id) AS jumlah')
            ->join('siswa s', 's.kelas_id = k.id AND s.aktif = 1', 'left')
            ->groupBy('k.id')
            ->orderBy('k.tingkat')
            ->get()->getResultArray();

        return view('admin/kelas/index', ['kelas' => $kelas]);
    }
}