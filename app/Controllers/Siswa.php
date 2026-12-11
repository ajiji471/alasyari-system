<?php

namespace App\Controllers;

use App\Libraries\Accounts;
use App\Libraries\ActivityLog;

class Siswa extends BaseController
{
    public function index()
    {
        $db     = db_connect();
        $q      = trim((string) ($this->request->getGet('q') ?? ''));
        $kelas  = (int) $this->request->getGet('kelas');
        $status = (string) ($this->request->getGet('status') ?? '');

        $base = $db->table('siswa s')
            ->select('s.id, s.nis, s.nama, s.aktif, k.tingkat, u.username, u.is_active')
            ->join('kelas k', 'k.id = s.kelas_id')
            ->join('users u', 'u.id = s.user_id');

        if ($q !== '') {
            $base->groupStart()->like('s.nama', $q)->orLike('s.nis', $q)->groupEnd();
        }
        if ($kelas > 0) {
            $base->where('s.kelas_id', $kelas);
        }
        if ($status === 'aktif') {
            $base->where('s.aktif', 1);
        } elseif ($status === 'nonaktif') {
            $base->where('s.aktif', 0);
        }

        $total   = (clone $base)->countAllResults(false);
        $perPage = 30;
        $page    = max(1, (int) $this->request->getGet('page'));
        $siswa   = $base->orderBy('k.tingkat', 'asc')->orderBy('s.nama', 'asc')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();

        return view('admin/siswa/index', [
            'siswa'  => $siswa,
            'kelas'  => $db->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
            'total'  => $total,
            'page'   => $page,
            'pages'  => max(1, (int) ceil($total / $perPage)),
            'filter' => ['q' => $q, 'kelas' => $kelas, 'status' => $status],
        ]);
    }

    public function create()
    {
        return view('admin/siswa/form', [
            'siswa' => null,
            'kelas' => db_connect()->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nis'      => 'required|max_length[30]|is_unique[siswa.nis]|is_unique[users.username]',
            'nama'     => 'required|max_length[100]',
            'kelas_id' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db   = db_connect();
        $pass = Accounts::randomPassword();
        $db->transStart();
        $db->table('users')->insert([
            'username'      => trim((string) $this->request->getPost('nis')),
            'password_hash' => Accounts::hash($pass),
            'role'          => 'murid',
            'is_active'     => 1,
        ]);
        $userId = (int) $db->insertID();
        $db->table('siswa')->insert([
            'user_id'  => $userId,
            'nis'      => trim((string) $this->request->getPost('nis')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'kelas_id' => (int) $this->request->getPost('kelas_id'),
            'aktif'    => 1,
        ]);
        $siswaId = (int) $db->insertID();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data siswa.']);
        }
        ActivityLog::record('tambah', 'siswa', $siswaId, 'Tambah siswa ' . $this->request->getPost('nama'));

        return redirect()->to('siswa')->with('sukses', 'Siswa ditambahkan. Username: ' . $this->request->getPost('nis') . ', password awal: ' . $pass);
    }

    public function edit(int $id)
    {
        $siswa = db_connect()->table('siswa')->where('id', $id)->get()->getRowArray();
        if ($siswa === null) {
            return redirect()->to('siswa')->with('errors', ['Siswa tidak ditemukan.']);
        }

        return view('admin/siswa/form', [
            'siswa' => $siswa,
            'kelas' => db_connect()->table('kelas')->orderBy('tingkat')->get()->getResultArray(),
        ]);
    }

    public function update(int $id)
    {
        $db    = db_connect();
        $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();
        if ($siswa === null) {
            return redirect()->to('siswa')->with('errors', ['Siswa tidak ditemukan.']);
        }

        $rules = [
            'nis'      => "required|max_length[30]|is_unique[siswa.nis,id,{$id}]|is_unique[users.username,id,{$siswa['user_id']}]",
            'nama'     => 'required|max_length[100]',
            'kelas_id' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db->transStart();
        $db->table('siswa')->where('id', $id)->update([
            'nis'      => trim((string) $this->request->getPost('nis')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'kelas_id' => (int) $this->request->getPost('kelas_id'),
        ]);
        $db->table('users')->where('id', $siswa['user_id'])->update([
            'username'   => trim((string) $this->request->getPost('nis')),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $db->transComplete();

        ActivityLog::record('ubah', 'siswa', $id, 'Ubah siswa ' . $this->request->getPost('nama'));

        return redirect()->to('siswa')->with('sukses', 'Data siswa diperbarui.');
    }

    public function toggle(int $id)
    {
        $db    = db_connect();
        $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();
        if ($siswa === null) {
            return redirect()->to('siswa')->with('errors', ['Siswa tidak ditemukan.']);
        }

        $aktif = (int) ! $siswa['aktif'];
        $db->transStart();
        $db->table('siswa')->where('id', $id)->update(['aktif' => $aktif]);
        $db->table('users')->where('id', $siswa['user_id'])->update([
            'is_active'  => $aktif,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $db->transComplete();

        ActivityLog::record('status', 'siswa', $id, $aktif ? 'Aktifkan siswa' : 'Nonaktifkan siswa');

        return redirect()->to('siswa')->with('sukses', 'Status siswa diperbarui.');
    }
}