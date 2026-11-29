<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = (string) session()->get('role');
        $db   = db_connect();

        $tahun = $db->table('tahun_ajaran')->where('aktif', 1)->orderBy('id', 'desc')->get()->getRowArray();

        $poin = function (int $siswaId) use ($db, $tahun): int {
            if ($tahun === null) {
                return 0;
            }

            return (int) ($db->table('point_log')
                ->selectSum('nilai', 'total')
                ->where('target_type', 'siswa')
                ->where('target_id', $siswaId)
                ->where('tahun_ajaran_id', $tahun['id'])
                ->where('dibatalkan', 0)
                ->get()->getRowArray()['total'] ?? 0);
        };

        $data = [
            'nama'     => session()->get('nama'),
            'role'     => $role,
            'tahun'    => $tahun['nama'] ?? null,
            'stats'    => [],
            'children' => [],
            'self'     => null,
        ];

        if (in_array($role, ['admin', 'guru'], true)) {
            $data['stats'] = [
                ['label' => 'Siswa aktif', 'value' => $db->table('siswa')->where('aktif', 1)->countAllResults()],
                ['label' => 'Guru', 'value' => $db->table('guru')->countAllResults()],
                ['label' => 'Agenda kelas', 'value' => $db->table('agenda_kelas')->countAllResults()],
                ['label' => 'Poin tercatat', 'value' => $db->table('point_log')->where('dibatalkan', 0)->countAllResults()],
            ];
        }

        if ($role === 'wali') {
            $children = $db->table('wali_siswa ws')
                ->select('s.id, s.nis, s.nama, k.tingkat')
                ->join('siswa s', 's.id = ws.siswa_id')
                ->join('kelas k', 'k.id = s.kelas_id')
                ->where('ws.wali_user_id', (int) session()->get('user_id'))
                ->orderBy('s.nama', 'asc')
                ->get()->getResultArray();

            foreach ($children as &$child) {
                $child['poin'] = $poin((int) $child['id']);
            }
            unset($child);

            $data['children'] = $children;
        }

        if ($role === 'murid' && session()->get('siswa_id')) {
            $self = $db->table('siswa s')
                ->select('s.id, s.nis, s.nama, k.tingkat')
                ->join('kelas k', 'k.id = s.kelas_id')
                ->where('s.id', (int) session()->get('siswa_id'))
                ->get()->getRowArray();

            if ($self !== null) {
                $self['poin']    = $poin((int) $self['id']);
                $data['self']    = $self;
            }
        }

        return view('dashboard', $data);
    }
}