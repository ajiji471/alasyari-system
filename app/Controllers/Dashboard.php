<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('dashboard', [
            'nama'  => session()->get('nama'),
            'role'  => session()->get('role'),
            'stats' => [
                ['label' => 'Siswa', 'value' => $db->table('siswa')->countAllResults(), 'href' => 'siswa'],
                ['label' => 'Kelas', 'value' => $db->table('kelas')->countAllResults(), 'href' => 'rekap'],
                ['label' => 'Nilai tercatat', 'value' => $db->table('nilai')->countAllResults(), 'href' => 'nilai'],
                ['label' => 'Absensi', 'value' => $db->table('absensi')->countAllResults(), 'href' => 'absensi'],
            ],
        ]);
    }
}