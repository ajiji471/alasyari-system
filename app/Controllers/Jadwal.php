<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;

class Jadwal extends BaseController
{
    public function index()
    {
        $db    = db_connect();
        $hari  = (string) ($this->request->getGet('hari') ?? '');
        $guru  = (int) $this->request->getGet('guru');

        $base = $db->table('jadwal j')
            ->select('j.id, j.hari, j.jam_mulai, j.jam_selesai, g.nama AS guru, p.nama AS pelajaran, k.tingkat')
            ->join('guru g', 'g.id = j.guru_id')
            ->join('pelajaran p', 'p.id = j.pelajaran_id')
            ->join('kelas k', 'k.id = j.kelas_id');

        if ($hari !== '') {
            $base->where('j.hari', $hari);
        }
        if ($guru > 0) {
            $base->where('j.guru_id', $guru);
        }

        return view('admin/jadwal/index', [
            'jadwal' => $base->orderBy("FIELD(j.hari,'senin','selasa','rabu','kamis','jumat','sabtu','minggu')", '', false)
                ->orderBy('j.jam_mulai')->get()->getResultArray(),
            'guru'   => $db->table('guru')->orderBy('nama')->get()->getResultArray(),
            'filter' => ['hari' => $hari, 'guru' => $guru],
        ]);
    }

    public function create()
    {
        return view('admin/jadwal/form', ['jadwal' => null] + $this->options());
    }

    public function store()
    {
        $data = $this->validated();
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('errors', [$data]);
        }

        $db = db_connect();
        $db->table('jadwal')->insert($data);
        ActivityLog::record('tambah', 'jadwal', (int) $db->insertID(), 'Tambah jadwal');

        return redirect()->to('jadwal')->with('sukses', 'Jadwal ditambahkan.');
    }

    public function edit(int $id)
    {
        $jadwal = db_connect()->table('jadwal')->where('id', $id)->get()->getRowArray();
        if ($jadwal === null) {
            return redirect()->to('jadwal')->with('errors', ['Jadwal tidak ditemukan.']);
        }

        return view('admin/jadwal/form', ['jadwal' => $jadwal] + $this->options());
    }

    public function update(int $id)
    {
        $jadwal = db_connect()->table('jadwal')->where('id', $id)->get()->getRowArray();
        if ($jadwal === null) {
            return redirect()->to('jadwal')->with('errors', ['Jadwal tidak ditemukan.']);
        }

        $data = $this->validated($id);
        if (is_string($data)) {
            return redirect()->back()->withInput()->with('errors', [$data]);
        }

        db_connect()->table('jadwal')->where('id', $id)->update($data + ['updated_at' => date('Y-m-d H:i:s')]);
        ActivityLog::record('ubah', 'jadwal', $id, 'Ubah jadwal');

        return redirect()->to('jadwal')->with('sukses', 'Jadwal diperbarui.');
    }

    public function delete(int $id)
    {
        db_connect()->table('jadwal')->where('id', $id)->delete();
        ActivityLog::record('hapus', 'jadwal', $id, 'Hapus jadwal');

        return redirect()->to('jadwal')->with('sukses', 'Jadwal dihapus.');
    }

    private function options(): array
    {
        $db = db_connect();

        return [
            'guru'      => $db->table('guru')->orderBy('nama')->get()->getResultArray(),
            'pelajaran' => $db->table('pelajaran')->orderBy('nama')->get()->getResultArray(),
            'kelas'     => $db->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
        ];
    }

    /** @return array|string */
    private function validated(?int $exceptId = null)
    {
        if (! $this->validate([
            'guru_id'      => 'required|is_natural_no_zero',
            'pelajaran_id' => 'required|is_natural_no_zero',
            'kelas_id'     => 'required|is_natural_no_zero',
            'hari'         => 'required|in_list[senin,selasa,rabu,kamis,jumat,sabtu,minggu]',
            'jam_mulai'    => 'required',
            'jam_selesai'  => 'required',
        ])) {
            return array_values($this->validator->getErrors())[0] ?? 'Data jadwal tidak valid.';
        }

        $mulai   = (string) $this->request->getPost('jam_mulai');
        $selesai = (string) $this->request->getPost('jam_selesai');
        if ($selesai <= $mulai) {
            return 'Jam selesai harus lebih besar dari jam mulai.';
        }

        $data = [
            'guru_id'      => (int) $this->request->getPost('guru_id'),
            'pelajaran_id' => (int) $this->request->getPost('pelajaran_id'),
            'kelas_id'     => (int) $this->request->getPost('kelas_id'),
            'hari'         => (string) $this->request->getPost('hari'),
            'jam_mulai'    => $mulai,
            'jam_selesai'  => $selesai,
        ];

        $db = db_connect();
        foreach (['guru_id' => 'Guru', 'kelas_id' => 'Kelas'] as $kolom => $label) {
            $bentrok = $db->table('jadwal')
                ->where('hari', $data['hari'])
                ->where($kolom, $data[$kolom])
                ->where('jam_mulai <', $selesai)
                ->where('jam_selesai >', $mulai);
            if ($exceptId !== null) {
                $bentrok->where('id !=', $exceptId);
            }
            if ($bentrok->countAllResults() > 0) {
                return $label . ' sudah punya jadwal pada jam tersebut.';
            }
        }

        return $data;
    }
}