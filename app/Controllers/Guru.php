<?php

namespace App\Controllers;

use App\Libraries\Accounts;
use App\Libraries\ActivityLog;

class Guru extends BaseController
{
    public function index()
    {
        $db     = db_connect();
        $q      = trim((string) ($this->request->getGet('q') ?? ''));
        $status = (string) ($this->request->getGet('status') ?? '');

        $base = $db->table('guru g')
            ->select('g.id, g.nama, g.nip, u.id AS user_id, u.username, u.is_active')
            ->join('users u', 'u.id = g.user_id');

        if ($q !== '') {
            $base->groupStart()->like('g.nama', $q)->orLike('g.nip', $q)->orLike('u.username', $q)->groupEnd();
        }
        if ($status === 'aktif') {
            $base->where('u.is_active', 1);
        } elseif ($status === 'nonaktif') {
            $base->where('u.is_active', 0);
        }

        return view('admin/guru/index', [
            'guru'   => $base->orderBy('g.nama', 'asc')->get()->getResultArray(),
            'filter' => ['q' => $q, 'status' => $status],
        ]);
    }

    public function create()
    {
        return view('admin/guru/form', ['guru' => null]);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'nip'      => 'permit_empty|max_length[30]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nip = trim((string) $this->request->getPost('nip'));
        if ($nip !== '' && db_connect()->table('guru')->where('nip', $nip)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('errors', ['nip' => 'NIP sudah dipakai.']);
        }

        $db   = db_connect();
        $pass = Accounts::randomPassword();
        $db->transStart();
        $db->table('users')->insert([
            'username'      => trim((string) $this->request->getPost('username')),
            'password_hash' => Accounts::hash($pass),
            'role'          => 'guru',
            'is_active'     => 1,
        ]);
        $userId = (int) $db->insertID();
        $db->table('guru')->insert([
            'user_id' => $userId,
            'nip'     => $nip !== '' ? $nip : null,
            'nama'    => trim((string) $this->request->getPost('nama')),
        ]);
        $guruId = (int) $db->insertID();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data guru.']);
        }
        ActivityLog::record('tambah', 'guru', $guruId, 'Tambah guru ' . $this->request->getPost('nama'));

        return redirect()->to('guru')->with('sukses', 'Guru ditambahkan. Password awal: ' . $pass);
    }

    public function edit(int $id)
    {
        $guru = db_connect()->table('guru g')
            ->select('g.*, u.username, u.is_active')
            ->join('users u', 'u.id = g.user_id')
            ->where('g.id', $id)->get()->getRowArray();

        if ($guru === null) {
            return redirect()->to('guru')->with('errors', ['Guru tidak ditemukan.']);
        }

        return view('admin/guru/form', ['guru' => $guru]);
    }

    public function update(int $id)
    {
        $db   = db_connect();
        $guru = $db->table('guru')->where('id', $id)->get()->getRowArray();
        if ($guru === null) {
            return redirect()->to('guru')->with('errors', ['Guru tidak ditemukan.']);
        }

        $rules = [
            'nama'     => 'required|max_length[100]',
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$guru['user_id']}]",
            'nip'      => 'permit_empty|max_length[30]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nip = trim((string) $this->request->getPost('nip'));
        if ($nip !== '' && $db->table('guru')->where('nip', $nip)->where('id !=', $id)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('errors', ['nip' => 'NIP sudah dipakai.']);
        }

        $db->transStart();
        $db->table('guru')->where('id', $id)->update([
            'nama' => trim((string) $this->request->getPost('nama')),
            'nip'  => $nip !== '' ? $nip : null,
        ]);
        $db->table('users')->where('id', $guru['user_id'])->update([
            'username'   => trim((string) $this->request->getPost('username')),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $db->transComplete();

        ActivityLog::record('ubah', 'guru', $id, 'Ubah guru ' . $this->request->getPost('nama'));

        return redirect()->to('guru')->with('sukses', 'Data guru diperbarui.');
    }

    public function toggle(int $id)
    {
        $db   = db_connect();
        $guru = $db->table('guru')->where('id', $id)->get()->getRowArray();
        if ($guru === null) {
            return redirect()->to('guru')->with('errors', ['Guru tidak ditemukan.']);
        }

        $user = $db->table('users')->where('id', $guru['user_id'])->get()->getRowArray();
        $db->table('users')->where('id', $guru['user_id'])->update([
            'is_active'  => (int) ! $user['is_active'],
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        ActivityLog::record('status', 'guru', $id, $user['is_active'] ? 'Nonaktifkan guru' : 'Aktifkan guru');

        return redirect()->to('guru')->with('sukses', 'Status guru diperbarui.');
    }
}