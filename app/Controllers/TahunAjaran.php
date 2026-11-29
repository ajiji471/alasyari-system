<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;

class TahunAjaran extends BaseController
{
    public function index()
    {
        $db    = db_connect();
        $tahun = $db->table('tahun_ajaran')->orderBy('id', 'desc')->get()->getResultArray();

        return view('admin/tahun/index', ['tahun' => $tahun]);
    }

    public function store()
    {
        if (! $this->validate([
            'nama'     => 'required|max_length[30]|is_unique[tahun_ajaran.nama]',
            'semester' => 'required|in_list[ganjil,genap]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->table('tahun_ajaran')->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'semester' => (string) $this->request->getPost('semester'),
            'aktif'    => 0,
        ]);
        ActivityLog::record('tambah', 'tahun_ajaran', (int) $db->insertID(), 'Tambah tahun ajaran');

        return redirect()->to('tahun-ajaran')->with('sukses', 'Tahun ajaran ditambahkan. Aktifkan bila siap dipakai.');
    }

    public function activate(int $id)
    {
        $db    = db_connect();
        $tahun = $db->table('tahun_ajaran')->where('id', $id)->get()->getRowArray();
        if ($tahun === null) {
            return redirect()->to('tahun-ajaran')->with('errors', ['Tahun ajaran tidak ditemukan.']);
        }

        $db->transStart();
        $db->table('tahun_ajaran')->where('aktif', 1)->update(['aktif' => 0]);
        $db->table('tahun_ajaran')->where('id', $id)->update(['aktif' => 1]);
        $db->transComplete();

        ActivityLog::record('aktifkan', 'tahun_ajaran', $id, 'Aktifkan ' . $tahun['nama']);

        return redirect()->to('tahun-ajaran')->with('sukses', 'Tahun ajaran ' . $tahun['nama'] . ' diaktifkan.');
    }

    public function promotion()
    {
        $db     = db_connect();
        $aktif  = $db->table('tahun_ajaran')->where('aktif', 1)->get()->getRowArray();
        $kelas  = $db->table('kelas')->orderBy('tingkat')->get()->getResultArray();
        $counts = [];

        foreach ($kelas as $k) {
            $counts[(int) $k['tingkat']] = $db->table('siswa')->where('kelas_id', $k['id'])->where('aktif', 1)->countAllResults();
        }

        return view('admin/tahun/kenaikan', ['aktif' => $aktif, 'counts' => $counts]);
    }

    public function promote()
    {
        $db    = db_connect();
        $aktif = $db->table('tahun_ajaran')->where('aktif', 1)->get()->getRowArray();
        if ($aktif === null) {
            return redirect()->to('tahun-ajaran')->with('errors', ['Belum ada tahun ajaran aktif.']);
        }

        if (! $this->validate([
            'nama'     => 'required|max_length[30]|is_unique[tahun_ajaran.nama]',
            'semester' => 'required|in_list[ganjil,genap]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->request->getPost('konfirmasi') !== 'ya') {
            return redirect()->back()->with('errors', ['Centang konfirmasi sebelum menjalankan kenaikan kelas.']);
        }

        $kelas = $db->table('kelas')->get()->getResultArray();
        $byTingkat = [];
        foreach ($kelas as $k) {
            $byTingkat[(int) $k['tingkat']] = (int) $k['id'];
        }

        $db->transStart();
        $db->table('tahun_ajaran')->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'semester' => (string) $this->request->getPost('semester'),
            'aktif'    => 1,
        ]);
        $newId = (int) $db->insertID();
        $db->table('tahun_ajaran')->where('id !=', $newId)->where('aktif', 1)->update(['aktif' => 0]);

        $lulus = isset($byTingkat[9])
            ? $db->table('siswa')->select('user_id')->where('kelas_id', $byTingkat[9])->where('aktif', 1)->get()->getResultArray()
            : [];

        if (isset($byTingkat[9])) {
            $db->table('siswa')->where('kelas_id', $byTingkat[8])->where('aktif', 1)->update(['kelas_id' => $byTingkat[9]]);
        }
        if (isset($byTingkat[8])) {
            $db->table('siswa')->where('kelas_id', $byTingkat[7])->where('aktif', 1)->update(['kelas_id' => $byTingkat[8]]);
        }

        if ($lulus !== []) {
            $db->table('siswa')->whereIn('user_id', array_column($lulus, 'user_id'))->update(['aktif' => 0]);
            $db->table('users')->whereIn('id', array_column($lulus, 'user_id'))->update(['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('tahun-ajaran')->with('errors', ['Kenaikan kelas gagal diproses.']);
        }
        ActivityLog::record('kenaikan-kelas', 'tahun_ajaran', $newId, 'Kenaikan kelas ke ' . $this->request->getPost('nama'));

        return redirect()->to('tahun-ajaran')->with('sukses', 'Kenaikan kelas selesai. Tahun ajaran baru: ' . $this->request->getPost('nama'));
    }
}