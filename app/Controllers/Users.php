<?php

namespace App\Controllers;

use App\Libraries\Accounts;
use App\Libraries\ActivityLog;

class Users extends BaseController
{
    public function index()
    {
        $db     = db_connect();
        $role   = (string) ($this->request->getGet('role') ?? '');
        $status = (string) ($this->request->getGet('status') ?? '');
        $q      = trim((string) ($this->request->getGet('q') ?? ''));

        $base = $db->table('users u')
            ->select('u.id, u.username, u.role, u.is_active, u.is_super_admin, u.last_login_at, COALESCE(g.nama, s.nama, w.nama) AS profil')
            ->join('guru g', 'g.user_id = u.id', 'left')
            ->join('siswa s', 's.user_id = u.id', 'left')
            ->join('wali w', 'w.user_id = u.id', 'left');

        if (in_array($role, ['admin', 'guru', 'wali', 'murid'], true)) {
            $base->where('u.role', $role);
        }
        if ($status === 'aktif') {
            $base->where('u.is_active', 1);
        } elseif ($status === 'nonaktif') {
            $base->where('u.is_active', 0);
        }
        if ($q !== '') {
            $base->groupStart()->like('u.username', $q)->orLike('g.nama', $q)->orLike('s.nama', $q)->orLike('w.nama', $q)->groupEnd();
        }

        $total   = (clone $base)->countAllResults(false);
        $perPage = 25;
        $page    = max(1, (int) $this->request->getGet('page'));
        $users   = $base->orderBy('u.role', 'asc')->orderBy('u.username', 'asc')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();

        return view('admin/users/index', [
            'users'  => $users,
            'total'  => $total,
            'page'   => $page,
            'pages'  => max(1, (int) ceil($total / $perPage)),
            'filter' => ['role' => $role, 'status' => $status, 'q' => $q],
        ]);
    }

    public function create()
    {
        if (! session()->get('is_super_admin')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat menambah admin baru.']);
        }

        return view('admin/users/form', ['user' => null]);
    }

    public function store()
    {
        if (! session()->get('is_super_admin')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat menambah admin baru.']);
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password' => 'permit_empty|min_length[3]|max_length[100]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $password = (string) ($this->request->getPost('password') ?: Accounts::randomPassword());
        $db       = db_connect();
        $db->table('users')->insert([
            'username'       => trim((string) $this->request->getPost('username')),
            'password_hash'  => Accounts::hash($password),
            'role'           => 'admin',
            'is_super_admin' => 0,
            'is_active'      => 1,
        ]);
        $id = (int) $db->insertID();
        ActivityLog::record('tambah', 'users', $id, 'Tambah admin ' . $this->request->getPost('username'));

        return redirect()->to('users')->with('sukses', 'Admin baru dibuat. Password awal: ' . $password);
    }

    public function edit(int $id)
    {
        $user = db_connect()->table('users')->where('id', $id)->get()->getRowArray();
        if ($user === null) {
            return redirect()->to('users')->with('errors', ['Pengguna tidak ditemukan.']);
        }
        if ($user['role'] === 'admin' && ! session()->get('is_super_admin') && $id !== (int) session()->get('user_id')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat mengubah admin lain.']);
        }

        return view('admin/users/form', ['user' => $user]);
    }

    public function update(int $id)
    {
        $user = db_connect()->table('users')->where('id', $id)->get()->getRowArray();
        if ($user === null) {
            return redirect()->to('users')->with('errors', ['Pengguna tidak ditemukan.']);
        }
        if ($user['role'] === 'admin' && $id !== (int) session()->get('user_id') && ! session()->get('is_super_admin')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat mengubah admin lain.']);
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        db_connect()->table('users')->where('id', $id)->update([
            'username'  => trim((string) $this->request->getPost('username')),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        ActivityLog::record('ubah', 'users', $id, 'Ubah username');

        return redirect()->to('users')->with('sukses', 'Pengguna diperbarui.');
    }

    public function reset(int $id)
    {
        $user = db_connect()->table('users')->where('id', $id)->get()->getRowArray();
        if ($user === null) {
            return redirect()->to('users')->with('errors', ['Pengguna tidak ditemukan.']);
        }
        if ($user['role'] === 'admin' && $id !== (int) session()->get('user_id') && ! session()->get('is_super_admin')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat mereset admin lain.']);
        }

        $password = (string) ($this->request->getPost('password') ?: Accounts::randomPassword());
        db_connect()->table('users')->where('id', $id)->update([
            'password_hash' => Accounts::hash($password),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        ActivityLog::record('reset-password', 'users', $id, 'Password direset');

        return redirect()->to('users')->with('sukses', 'Password baru: ' . $password);
    }

    public function toggle(int $id)
    {
        $db   = db_connect();
        $user = $db->table('users')->where('id', $id)->get()->getRowArray();
        if ($user === null) {
            return redirect()->to('users')->with('errors', ['Pengguna tidak ditemukan.']);
        }
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('users')->with('errors', ['Tidak dapat menonaktifkan akun sendiri.']);
        }
        if ($user['role'] === 'admin' && ! session()->get('is_super_admin')) {
            return redirect()->to('users')->with('errors', ['Hanya admin utama yang dapat menonaktifkan admin.']);
        }

        $db->table('users')->where('id', $id)->update([
            'is_active'  => (int) ! $user['is_active'],
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        ActivityLog::record('status', 'users', $id, $user['is_active'] ? 'Nonaktifkan akun' : 'Aktifkan akun');

        return redirect()->to('users')->with('sukses', 'Status pengguna diperbarui.');
    }
}