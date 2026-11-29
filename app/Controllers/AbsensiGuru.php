<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;
use CodeIgniter\Database\Exceptions\DatabaseException;

class AbsensiGuru extends BaseController
{
    public function scan()
    {
        $guruId = (int) session()->get('guru_id');
        $sudah  = db_connect()->table('absensi_guru_harian')
            ->where(['guru_id' => $guruId, 'tanggal' => date('Y-m-d')])
            ->get()->getRowArray();

        return view('guru/scan', [
            'title' => 'Scan Absensi',
            'sudah' => $sudah,
        ]);
    }

    public function submitScan()
    {
        $db      = db_connect();
        $guruId  = (int) session()->get('guru_id');
        $tanggal = date('Y-m-d');
        $input   = trim((string) $this->request->getPost('token'));

        $token = $db->table('qr_token')->where('tanggal', $tanggal)->get()->getRowArray();
        if ($token === null) {
            return redirect()->to('scan-absensi')->with('errors', ['QR hari ini belum tersedia. Minta admin membuka halaman QR absensi.']);
        }
        if ($input === '' || ! hash_equals($token['token'], $input)) {
            return redirect()->to('scan-absensi')->with('errors', ['Kode QR tidak dikenali atau sudah kedaluwarsa.']);
        }

        $sudah = $db->table('absensi_guru_harian')
            ->where(['guru_id' => $guruId, 'tanggal' => $tanggal])
            ->get()->getRowArray();
        if ($sudah !== null) {
            return redirect()->to('scan-absensi')->with('errors', ['Anda sudah absen hari ini pukul ' . substr($sudah['jam_scan'], 0, 5) . '.']);
        }

        $jam = date('H:i:s');
        try {
            $db->table('absensi_guru_harian')->insert([
                'guru_id'  => $guruId,
                'tanggal'  => $tanggal,
                'jam_scan' => $jam,
            ]);
        } catch (DatabaseException) {
            return redirect()->to('scan-absensi')->with('errors', ['Anda sudah absen hari ini.']);
        }

        ActivityLog::record('absen', 'guru', $guruId, 'Scan QR absensi harian');

        return redirect()->to('scan-absensi')->with('sukses', 'Absensi tercatat pukul ' . substr($jam, 0, 5) . '. Terima kasih.');
    }

    public function riwayat()
    {
        $db      = db_connect();
        $role    = session()->get('role');
        $tanggal = trim((string) ($this->request->getGet('tanggal') ?? ''));
        $guruId  = (int) $this->request->getGet('guru_id');

        $base = $db->table('absensi_guru_harian a')
            ->select('a.tanggal, a.jam_scan, g.nama AS guru')
            ->join('guru g', 'g.id = a.guru_id')
            ->orderBy('a.tanggal', 'desc')->orderBy('a.jam_scan', 'desc');

        if ($role === 'guru') {
            $base->where('a.guru_id', (int) session()->get('guru_id'));
        } else {
            if ($tanggal !== '') {
                $base->where('a.tanggal', $tanggal);
            }
            if ($guruId > 0) {
                $base->where('a.guru_id', $guruId);
            }
        }

        return view('absensi/riwayat', [
            'title'  => 'Riwayat Absensi',
            'rows'   => $base->limit(200)->get()->getResultArray(),
            'guru'   => $role === 'admin'
                ? $db->table('guru')->orderBy('nama')->get()->getResultArray()
                : [],
            'filter' => ['tanggal' => $tanggal, 'guru_id' => $guruId],
            'isAdmin' => $role === 'admin',
        ]);
    }
}