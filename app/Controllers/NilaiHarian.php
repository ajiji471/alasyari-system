<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;
use App\Libraries\Penilaian;

class NilaiHarian extends BaseController
{
    public function simpan(int $agendaId)
    {
        $agenda = $this->agenda($agendaId);
        if ($agenda === null) {
            return redirect()->to('agenda')->with('errors', ['Agenda tidak ditemukan.']);
        }
        if ((int) session()->get('guru_id') !== (int) $agenda['guru_id']) {
            return $this->forbidden('Agenda ini milik guru lain.');
        }

        $db    = db_connect();
        $siswa = array_column($db->table('siswa')->where(['kelas_id' => $agenda['kelas_id'], 'aktif' => 1])->get()->getResultArray(), null, 'id');
        $input = (array) $this->request->getPost('nilai');
        $notes = (array) $this->request->getPost('catatan');
        [$min, $max] = Penilaian::batas();

        $rows   = [];
        $errors = [];
        foreach ($input as $siswaId => $raw) {
            $siswaId = (int) $siswaId;
            $raw     = str_replace(',', '.', trim((string) $raw));
            if ($raw === '') {
                continue;
            }
            if (! isset($siswa[$siswaId])) {
                $errors[] = 'Nilai ditolak: siswa bukan anggota kelas agenda ini.';
                continue;
            }
            if (! preg_match('/^\d{1,3}(\.\d{1,2})?$/', $raw)) {
                $errors[] = 'Nilai ' . $siswa[$siswaId]['nama'] . ' harus angka dengan maksimal 2 desimal.';
                continue;
            }
            $nilai = (float) $raw;
            if ($nilai < $min || $nilai > $max) {
                $errors[] = 'Nilai ' . $siswa[$siswaId]['nama'] . ' harus di antara ' . $this->angka($min) . ' dan ' . $this->angka($max) . '.';
                continue;
            }
            $catatan = trim((string) ($notes[$siswaId] ?? ''));
            if (mb_strlen($catatan) > 255) {
                $errors[] = 'Catatan untuk ' . $siswa[$siswaId]['nama'] . ' maksimal 255 karakter.';
                continue;
            }
            $rows[] = ['siswa_id' => $siswaId, 'nilai' => $nilai, 'catatan' => $catatan === '' ? null : $catatan];
        }

        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', array_slice($errors, 0, 5));
        }
        if ($rows === []) {
            return redirect()->back()->withInput()->with('errors', ['Belum ada nilai yang diisi.']);
        }

        $db->transStart();
        foreach ($rows as $row) {
            $existing = $db->table('nilai_harian')
                ->where(['agenda_id' => $agendaId, 'siswa_id' => $row['siswa_id']])
                ->get()->getRowArray();
            if ($existing === null) {
                $db->table('nilai_harian')->insert([
                    'agenda_id' => $agendaId,
                    'siswa_id'  => $row['siswa_id'],
                    'nilai'     => $row['nilai'],
                    'catatan'   => $row['catatan'],
                ]);
            } else {
                $db->table('nilai_harian')->where('id', $existing['id'])->update([
                    'nilai'   => $row['nilai'],
                    'catatan' => $row['catatan'],
                ]);
            }
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            $db->resetTransStatus();

            return redirect()->back()->withInput()->with('errors', ['Nilai gagal disimpan.']);
        }

        ActivityLog::record('simpan', 'nilai', $agendaId, count($rows) . ' nilai harian disimpan');

        return redirect()->to('agenda/' . $agendaId)->with('sukses', count($rows) . ' nilai disimpan.');
    }

    public function siswa(int $siswaId)
    {
        $db    = db_connect();
        $siswa = $db->table('siswa s')
            ->select('s.id, s.nama, s.nis, s.aktif, k.tingkat')
            ->join('kelas k', 'k.id = s.kelas_id')
            ->where('s.id', $siswaId)
            ->get()->getRowArray();
        if ($siswa === null) {
            return redirect()->to('nilai/rekap')->with('errors', ['Siswa tidak ditemukan.']);
        }

        $rows = $db->table('nilai_harian n')
            ->select('n.nilai, n.catatan, a.tanggal, a.jam_mulai, p.nama AS pelajaran, g.nama AS guru')
            ->join('agenda_kelas a', 'a.id = n.agenda_id')
            ->join('pelajaran p', 'p.id = a.pelajaran_id')
            ->join('guru g', 'g.id = a.guru_id')
            ->where('n.siswa_id', $siswaId)
            ->orderBy('a.tanggal', 'desc')
            ->orderBy('a.jam_mulai', 'desc')
            ->get()->getResultArray();

        $perMapel = [];
        $total    = 0.0;
        foreach ($rows as $row) {
            $mapel = $row['pelajaran'];
            $perMapel[$mapel] ??= ['jumlah' => 0, 'total' => 0.0];
            $perMapel[$mapel]['jumlah']++;
            $perMapel[$mapel]['total'] += (float) $row['nilai'];
            $total += (float) $row['nilai'];
        }
        foreach ($perMapel as $mapel => $data) {
            $perMapel[$mapel]['rata'] = $data['total'] / $data['jumlah'];
        }

        return view('nilai/siswa', [
            'title'    => 'Riwayat nilai ' . $siswa['nama'],
            'siswa'    => $siswa,
            'rows'     => $rows,
            'perMapel' => $perMapel,
            'rata'     => $rows === [] ? null : $total / count($rows),
            'jumlah'   => count($rows),
        ]);
    }

    public function rekap()
    {
        $db          = db_connect();
        $kelasId     = (int) $this->request->getGet('kelas_id');
        $pelajaranId = (int) $this->request->getGet('pelajaran_id');
        $dari        = trim((string) ($this->request->getGet('dari') ?? ''));
        $sampai      = trim((string) ($this->request->getGet('sampai') ?? ''));

        $build = static function () use ($db) {
            return $db->table('nilai_harian n')
                ->join('agenda_kelas a', 'a.id = n.agenda_id')
                ->join('siswa s', 's.id = n.siswa_id')
                ->join('kelas k', 'k.id = s.kelas_id')
                ->join('pelajaran p', 'p.id = a.pelajaran_id');
        };

        $applyFilter = static function ($builder) use ($kelasId, $pelajaranId, $dari, $sampai) {
            if ($kelasId > 0) {
                $builder->where('s.kelas_id', $kelasId);
            }
            if ($pelajaranId > 0) {
                $builder->where('a.pelajaran_id', $pelajaranId);
            }
            if ($dari !== '') {
                $builder->where('a.tanggal >=', $dari);
            }
            if ($sampai !== '') {
                $builder->where('a.tanggal <=', $sampai);
            }

            return $builder;
        };

        $summary = $applyFilter($build())
            ->select('COUNT(*) AS jumlah, AVG(n.nilai) AS rata, COUNT(DISTINCT n.siswa_id) AS siswa')
            ->get()->getRowArray();

        $rows = $applyFilter($build())
            ->select('s.id AS siswa_id, s.nama, s.nis, k.tingkat, p.nama AS pelajaran, COUNT(*) AS jumlah, AVG(n.nilai) AS rata, MIN(n.nilai) AS terendah, MAX(n.nilai) AS tertinggi')
            ->groupBy(['s.id', 's.nama', 's.nis', 'k.tingkat', 'p.nama'])
            ->orderBy('k.tingkat', 'asc')
            ->orderBy('s.nama', 'asc')
            ->orderBy('p.nama', 'asc')
            ->limit(300)
            ->get()->getResultArray();

        return view('nilai/rekap', [
            'title'     => 'Rekap nilai',
            'rows'      => $rows,
            'summary'   => $summary,
            'kelas'     => $db->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
            'pelajaran' => $db->table('pelajaran')->orderBy('nama')->get()->getResultArray(),
            'filter'    => ['kelas_id' => $kelasId, 'pelajaran_id' => $pelajaranId, 'dari' => $dari, 'sampai' => $sampai],
        ]);
    }

    private function angka(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', ''), '0'), ',');
    }

    private function agenda(int $id): ?array
    {
        $row = db_connect()->table('agenda_kelas')->where('id', $id)->get()->getRowArray();

        return $row ?: null;
    }

    private function forbidden(string $message)
    {
        return service('response')->setStatusCode(403)->setBody(view('errors/forbidden', ['message' => $message]));
    }
}