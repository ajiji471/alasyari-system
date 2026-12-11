<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;
use App\Libraries\Penilaian;
use App\Libraries\Poin;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Agenda extends BaseController
{
    public function index()
    {
        $db      = db_connect();
        $role    = session()->get('role');
        $tanggal = trim((string) ($this->request->getGet('tanggal') ?? date('Y-m-d')));
        $kelasId = (int) $this->request->getGet('kelas_id');
        $guruId  = (int) $this->request->getGet('guru_id');

        $base = $db->table('agenda_kelas a')
            ->select('a.*, k.tingkat, p.nama AS pelajaran, g.nama AS guru')
            ->join('kelas k', 'k.id = a.kelas_id')
            ->join('pelajaran p', 'p.id = a.pelajaran_id')
            ->join('guru g', 'g.id = a.guru_id')
            ->orderBy('a.tanggal', 'desc')->orderBy('a.jam_mulai', 'asc');

        if ($role === 'guru') {
            $base->where('a.guru_id', (int) session()->get('guru_id'));
        } elseif ($guruId > 0) {
            $base->where('a.guru_id', $guruId);
        }
        if ($tanggal !== '') {
            $base->where('a.tanggal', $tanggal);
        }
        if ($kelasId > 0) {
            $base->where('a.kelas_id', $kelasId);
        }

        $rows   = $base->limit(100)->get()->getResultArray();
        $counts = [];
        if ($rows !== []) {
            $stats = $db->table('absensi_siswa')
                ->select('agenda_id, status, COUNT(*) AS jumlah')
                ->whereIn('agenda_id', array_column($rows, 'id'))
                ->groupBy(['agenda_id', 'status'])
                ->get()->getResultArray();
            foreach ($stats as $stat) {
                $counts[$stat['agenda_id']][$stat['status']] = (int) $stat['jumlah'];
            }
        }

        return view('agenda/index', [
            'title'  => 'Agenda kelas',
            'rows'   => $rows,
            'counts' => $counts,
            'kelas'  => $db->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
            'guru'   => $role === 'admin' ? $db->table('guru')->orderBy('nama')->get()->getResultArray() : [],
            'filter' => ['tanggal' => $tanggal, 'kelas_id' => $kelasId, 'guru_id' => $guruId],
            'isAdmin' => $role === 'admin',
        ]);
    }

    public function create()
    {
        return view('agenda/form', [
            'title'     => 'Agenda baru',
            'kelas'     => db_connect()->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
            'pelajaran' => db_connect()->table('pelajaran')->orderBy('nama')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $rules = [
            'kelas_id'         => 'required|is_natural_no_zero',
            'pelajaran_id'     => 'required|is_natural_no_zero',
            'tanggal'          => 'required|valid_date',
            'jam_mulai'        => 'required',
            'materi_hari_ini'  => 'required|max_length[5000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $guruId = (int) session()->get('guru_id');
        $tahun  = Poin::tahunAktif();
        if ($guruId <= 0 || $tahun === null) {
            return redirect()->back()->withInput()->with('errors', ['Tahun ajaran aktif belum tersedia.']);
        }

        $db       = db_connect();
        $kelasId  = (int) $this->request->getPost('kelas_id');
        $mapelId  = (int) $this->request->getPost('pelajaran_id');
        $tanggal  = (string) $this->request->getPost('tanggal');
        $jam      = (string) $this->request->getPost('jam_mulai');
        $hari     = [1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', 7 => 'minggu'][(int) date('N', strtotime($tanggal))] ?? 'senin';

        $jadwal = $db->table('jadwal')
            ->where(['guru_id' => $guruId, 'kelas_id' => $kelasId, 'pelajaran_id' => $mapelId, 'hari' => $hari, 'jam_mulai' => $jam])
            ->get()->getRowArray();

        $db->transStart();
        try {
            $db->table('agenda_kelas')->insert([
                'jadwal_id'        => $jadwal['id'] ?? null,
                'guru_id'          => $guruId,
                'kelas_id'         => $kelasId,
                'pelajaran_id'     => $mapelId,
                'tanggal'          => $tanggal,
                'jam_mulai'        => $jam,
                'materi_hari_ini'  => trim((string) $this->request->getPost('materi_hari_ini')),
                'materi_selanjutnya' => trim((string) $this->request->getPost('materi_selanjutnya')),
            ]);
            $agendaId = (int) $db->insertID();

            $nilai = Poin::nilai('poin_guru_hadir');
            if ($nilai !== 0) {
                Poin::catat([
                    'tahun_ajaran_id' => $tahun['id'],
                    'target_type'     => 'guru',
                    'target_id'       => $guruId,
                    'agenda_id'       => $agendaId,
                    'jenis'           => 'guru_hadir',
                    'nilai'           => $nilai,
                    'catatan'         => 'Hadir mengajar',
                    'created_by'      => (int) session()->get('user_id'),
                ]);
            }
        } catch (DatabaseException) {
            $db->transRollback();
            $db->resetTransStatus();

            return redirect()->back()->withInput()->with('errors', ['Agenda untuk kelas, pelajaran, dan jam tersebut sudah ada.']);
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            $db->resetTransStatus();

            return redirect()->back()->withInput()->with('errors', ['Agenda gagal disimpan.']);
        }

        ActivityLog::record('tambah', 'agenda', $agendaId, 'Agenda ' . $tanggal . ' ' . $jam);

        return redirect()->to('agenda/' . $agendaId)->with('sukses', 'Agenda tersimpan. Poin hadir mengajar dicatat.');
    }

    public function show(int $id)
    {
        $agenda = $this->agenda($id);
        if ($agenda === null) {
            return redirect()->to('agenda')->with('errors', ['Agenda tidak ditemukan.']);
        }

        $role  = session()->get('role');
        $owner = $role === 'guru' && (int) session()->get('guru_id') === (int) $agenda['guru_id'];
        if ($role === 'guru' && ! $owner) {
            return $this->forbidden('Agenda ini milik guru lain.');
        }

        $db     = db_connect();
        $siswa  = $db->table('siswa')->where(['kelas_id' => $agenda['kelas_id'], 'aktif' => 1])->orderBy('nama')->get()->getResultArray();
        $absensi = [];
        foreach ($db->table('absensi_siswa')->where('agenda_id', $id)->get()->getResultArray() as $row) {
            $absensi[$row['siswa_id']] = $row['status'];
        }

        $siswaNama = array_column($siswa, 'nama', 'id');
        $poinRows  = $db->table('point_log')->where('agenda_id', $id)->orderBy('id', 'asc')->get()->getResultArray();
        $points    = [];
        $guruHadir = false;
        $peduliDipakai = 0;
        foreach ($poinRows as $point) {
            $point['label'] = Poin::label($point['jenis']);
            $point['nama_target'] = $point['target_type'] === 'siswa'
                ? ($siswaNama[$point['target_id']] ?? 'Siswa')
                : $agenda['guru'];
            $points[] = $point;

            if ($point['target_type'] !== 'guru') {
                continue;
            }
            if ((int) $point['target_id'] !== (int) $agenda['guru_id'] || (int) $point['dibatalkan'] === 1) {
                continue;
            }
            if ($point['jenis'] === 'guru_hadir') {
                $guruHadir = true;
            } elseif ($point['jenis'] === 'guru_peduli') {
                $peduliDipakai++;
            }
        }

        $summary = ['hadir' => 0, 'alpa' => 0, 'izin' => 0, 'sakit' => 0, 'bolos' => 0];
        foreach ($siswa as $s) {
            $summary[$absensi[$s['id']] ?? 'hadir']++;
        }

        $maxPeduli = Poin::nilai('maks_poin_peduli_per_agenda');

        $nilaiRows = $db->table('nilai_harian')->where('agenda_id', $id)->get()->getResultArray();
        $nilaiMap  = array_column($nilaiRows, null, 'siswa_id');
        $nilaiRata = $nilaiRows === [] ? null : array_sum(array_column($nilaiRows, 'nilai')) / count($nilaiRows);
        [$nilaiMin, $nilaiMax] = Penilaian::batas();

        return view('agenda/show', [
            'title'         => 'Agenda ' . $agenda['pelajaran'],
            'agenda'        => $agenda,
            'siswa'         => $siswa,
            'absensi'       => $absensi,
            'points'        => $points,
            'manual'        => Poin::manualOptions(),
            'summary'       => $summary,
            'owner'         => $owner,
            'isAdmin'       => $role === 'admin',
            'guruHadir'     => $guruHadir,
            'peduliDipakai' => $peduliDipakai,
            'peduliMaks'    => $maxPeduli,
            'nilai'         => $nilaiMap,
            'nilaiRata'     => $nilaiRata,
            'nilaiMin'      => $nilaiMin,
            'nilaiMax'      => $nilaiMax,
        ]);
    }

    public function update(int $id)
    {
        $agenda = $this->agenda($id);
        if ($agenda === null) {
            return redirect()->to('agenda')->with('errors', ['Agenda tidak ditemukan.']);
        }
        if ((int) session()->get('guru_id') !== (int) $agenda['guru_id']) {
            return $this->forbidden('Agenda ini milik guru lain.');
        }

        $rules = [
            'materi_hari_ini'    => 'permit_empty|max_length[5000]',
            'materi_selanjutnya' => 'permit_empty|max_length[5000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        db_connect()->table('agenda_kelas')->where('id', $id)->update([
            'materi_hari_ini'    => trim((string) $this->request->getPost('materi_hari_ini')),
            'materi_selanjutnya' => trim((string) $this->request->getPost('materi_selanjutnya')),
        ]);
        ActivityLog::record('ubah', 'agenda', $id, 'Ubah materi agenda');

        return redirect()->to('agenda/' . $id)->with('sukses', 'Materi agenda diperbarui.');
    }

    public function simpanAbsensi(int $id)
    {
        $agenda = $this->agenda($id);
        if ($agenda === null) {
            return redirect()->to('agenda')->with('errors', ['Agenda tidak ditemukan.']);
        }
        if ((int) session()->get('guru_id') !== (int) $agenda['guru_id']) {
            return $this->forbidden('Agenda ini milik guru lain.');
        }

        $tahun = Poin::tahunAktif();
        if ($tahun === null) {
            return redirect()->back()->with('errors', ['Tahun ajaran aktif belum tersedia.']);
        }

        $db      = db_connect();
        $allowed = ['hadir', 'alpa', 'izin', 'sakit', 'bolos'];
        $siswa   = array_column($db->table('siswa')->where(['kelas_id' => $agenda['kelas_id'], 'aktif' => 1])->get()->getResultArray(), null, 'id');
        $statuses = (array) $this->request->getPost('status');

        // Prefetch data agenda sekali untuk menghindari query per-siswa di dalam loop.
        $absensiSekarang = [];
        foreach ($db->table('absensi_siswa')->where('agenda_id', $id)->get()->getResultArray() as $row) {
            $absensiSekarang[(int) $row['siswa_id']] = $row;
        }
        $poinSekarang = model(\App\Models\PoinModel::class)->aktifUntukAgenda($id);

        $hadirById = [];
        $bolosById = [];
        foreach ($poinSekarang as $point) {
            if ($point['target_type'] !== 'siswa') {
                continue;
            }
            if ($point['jenis'] === 'siswa_hadir') {
                $hadirById[(int) $point['target_id']] = $point;
            } elseif ($point['jenis'] === 'siswa_bolos') {
                $bolosById[(int) $point['target_id']] = $point;
            }
        }

        $db->transStart();
        foreach ($statuses as $siswaId => $status) {
            $siswaId = (int) $siswaId;
            $status  = (string) $status;
            if (! isset($siswa[$siswaId]) || ! in_array($status, $allowed, true)) {
                continue;
            }

            $existing = $absensiSekarang[$siswaId] ?? null;
            if ($existing === null) {
                $db->table('absensi_siswa')->insert([
                    'agenda_id' => $id,
                    'siswa_id'  => $siswaId,
                    'status'    => $status,
                ]);
                $absensiSekarang[$siswaId] = ['status' => $status];
            } else {
                $db->table('absensi_siswa')->where('id', $existing['id'])->update(['status' => $status]);
                $absensiSekarang[$siswaId]['status'] = $status;
            }

            $this->selaraskanPoin($id, $siswaId, $status, (int) $tahun['id'], $hadirById, $bolosById);
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            $db->resetTransStatus();

            return redirect()->back()->with('errors', ['Absensi gagal disimpan.']);
        }

        ActivityLog::record('ubah', 'absensi', $id, 'Simpan absensi agenda');

        return redirect()->to('agenda/' . $id)->with('sukses', 'Absensi tersimpan.');
    }

    private function selaraskanPoin(int $agendaId, int $siswaId, string $status, int $tahunId, array &$hadirById, array &$bolosById): void
    {
        $userId = (int) session()->get('user_id');

        $hadir = $hadirById[$siswaId] ?? null;
        if ($status === 'hadir') {
            if ($hadir === null && Poin::nilai('poin_siswa_hadir') !== 0) {
                Poin::catat([
                    'tahun_ajaran_id' => $tahunId,
                    'target_type'     => 'siswa',
                    'target_id'       => $siswaId,
                    'agenda_id'       => $agendaId,
                    'jenis'           => 'siswa_hadir',
                    'nilai'           => Poin::nilai('poin_siswa_hadir'),
                    'catatan'         => 'Status absensi: hadir',
                    'created_by'      => $userId,
                ]);
            }
        } elseif ($hadir !== null) {
            Poin::batalkan((int) $hadir['id'], $userId, 'Status absensi diubah');
            unset($hadirById[$siswaId]);
        }

        $bolos = $bolosById[$siswaId] ?? null;
        if ($status === 'bolos') {
            if ($bolos === null && Poin::nilai('poin_siswa_bolos') !== 0) {
                Poin::catat([
                    'tahun_ajaran_id' => $tahunId,
                    'target_type'     => 'siswa',
                    'target_id'       => $siswaId,
                    'agenda_id'       => $agendaId,
                    'jenis'           => 'siswa_bolos',
                    'nilai'           => Poin::nilai('poin_siswa_bolos'),
                    'catatan'         => 'Status absensi: bolos',
                    'created_by'      => $userId,
                ]);
            }
        } elseif ($bolos !== null) {
            Poin::batalkan((int) $bolos['id'], $userId, 'Status absensi diubah');
            unset($bolosById[$siswaId]);
        }
    }

    private function agenda(int $id): ?array
    {
        $row = db_connect()->table('agenda_kelas a')
            ->select('a.*, k.tingkat, p.nama AS pelajaran, g.nama AS guru')
            ->join('kelas k', 'k.id = a.kelas_id')
            ->join('pelajaran p', 'p.id = a.pelajaran_id')
            ->join('guru g', 'g.id = a.guru_id')
            ->where('a.id', $id)->get()->getRowArray();

        return $row ?: null;
    }

    private function forbidden(string $message)
    {
        return service('response')->setStatusCode(403)->setBody(view('errors/forbidden', ['message' => $message]));
    }
}