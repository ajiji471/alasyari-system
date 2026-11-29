<?php

namespace App\Controllers;

class QrAbsensi extends BaseController
{
    public function index()
    {
        return view('admin/qr/index', $this->summary() + ['title' => 'QR Absensi']);
    }

    public function status()
    {
        return $this->response->setJSON($this->summary());
    }

    private function todayToken(): array
    {
        $db      = db_connect();
        $tanggal = date('Y-m-d');
        $row     = $db->table('qr_token')->where('tanggal', $tanggal)->get()->getRowArray();

        if ($row === null) {
            $db->query(
                'INSERT INTO qr_token (tanggal, token, created_by) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE id = id',
                [$tanggal, bin2hex(random_bytes(32)), session()->get('user_id')]
            );
            $row = $db->table('qr_token')->where('tanggal', $tanggal)->get()->getRowArray();
        }

        return $row;
    }

    private function summary(): array
    {
        $db    = db_connect();
        $token = $this->todayToken();

        $guru = $db->table('guru g')
            ->select('g.id, g.nama, a.jam_scan')
            ->join('users u', 'u.id = g.user_id')
            ->join('absensi_guru_harian a', 'a.guru_id = g.id AND a.tanggal = ' . $db->escape($token['tanggal']), 'left')
            ->where('u.is_active', 1)
            ->orderBy('g.nama', 'asc')
            ->get()->getResultArray();

        $hadir = 0;
        foreach ($guru as &$g) {
            $g['hadir'] = $g['jam_scan'] !== null;
            if ($g['hadir']) {
                $hadir++;
            }
        }
        unset($g);

        return [
            'token'         => $token['token'],
            'tanggal'       => $token['tanggal'],
            'tanggal_label' => date('d/m/Y', strtotime($token['tanggal'])),
            'guru'          => $guru,
            'hadir'         => $hadir,
            'total'         => count($guru),
        ];
    }
}