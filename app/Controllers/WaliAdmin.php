<?php

namespace App\Controllers;

use App\Libraries\Accounts;
use App\Libraries\ActivityLog;

class WaliAdmin extends BaseController
{
    public function index()
    {
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $base = db_connect()->table('wali w')
            ->select('w.id, w.nama, w.user_id, u.username, u.is_active, COUNT(ws.siswa_id) AS jumlah_anak')
            ->join('users u', 'u.id = w.user_id')
            ->join('wali_siswa ws', 'ws.wali_user_id = w.user_id', 'left');

        if ($q !== '') {
            $base->groupStart()->like('w.nama', $q)->orLike('u.username', $q)->groupEnd();
        }

        return view('admin/wali/index', [
            'wali'   => $base->groupBy('w.id')->orderBy('w.nama')->get()->getResultArray(),
            'filter' => ['q' => $q],
        ]);
    }

    public function create()
    {
        return view('admin/wali/form', ['wali' => null]);
    }

    public function store()
    {
        $rules = ['nama' => 'required|max_length[100]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $username = Accounts::usernameFromName($nama);

        $db        = db_connect();
        $pass      = Accounts::randomPassword();
        $db->transStart();
        $db->table('users')->insert([
            'username'      => $username,
            'password_hash' => Accounts::hash($pass),
            'role'          => 'wali',
            'is_active'     => 1,
        ]);
        $userId = (int) $db->insertID();
        $db->table('wali')->insert(['user_id' => $userId, 'nama' => $nama]);
        $waliId = (int) $db->insertID();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan data wali.']);
        }
        ActivityLog::record('tambah', 'wali', $waliId, 'Tambah wali ' . $nama);

        return redirect()->to('wali/' . $waliId)->with('sukses', 'Wali ditambahkan. Username: ' . $username . ', password awal: ' . $pass);
    }

    public function show(int $id)
    {
        $db   = db_connect();
        $wali = $db->table('wali w')
            ->select('w.*, u.username, u.is_active')
            ->join('users u', 'u.id = w.user_id')
            ->where('w.id', $id)->get()->getRowArray();

        if ($wali === null) {
            return redirect()->to('wali')->with('errors', ['Wali tidak ditemukan.']);
        }

        $anak = $db->table('wali_siswa ws')
            ->select('s.id, s.nis, s.nama, s.aktif, k.tingkat')
            ->join('siswa s', 's.id = ws.siswa_id')
            ->join('kelas k', 'k.id = s.kelas_id')
            ->where('ws.wali_user_id', $wali['user_id'])
            ->orderBy('s.nama')->get()->getResultArray();

        $kandidat = $db->table('siswa s')
            ->select('s.id, s.nis, s.nama, k.tingkat')
            ->join('kelas k', 'k.id = s.kelas_id')
            ->where('s.aktif', 1)
            ->whereNotIn('s.id', array_column($anak, 'id') ?: [0])
            ->orderBy('s.nama')->get()->getResultArray();

        return view('admin/wali/show', ['wali' => $wali, 'anak' => $anak, 'kandidat' => $kandidat]);
    }

    public function attach(int $id)
    {
        $db   = db_connect();
        $wali = $db->table('wali')->where('id', $id)->get()->getRowArray();
        if ($wali === null) {
            return redirect()->to('wali')->with('errors', ['Wali tidak ditemukan.']);
        }

        $siswaId = (int) $this->request->getPost('siswa_id');
        if ($siswaId <= 0 || $db->table('siswa')->where('id', $siswaId)->countAllResults() === 0) {
            return redirect()->to('wali/' . $id)->with('errors', ['Pilih siswa yang valid.']);
        }
        if ($db->table('wali_siswa')->where('wali_user_id', $wali['user_id'])->where('siswa_id', $siswaId)->countAllResults() > 0) {
            return redirect()->to('wali/' . $id)->with('errors', ['Siswa sudah tertaut.']);
        }

        $db->table('wali_siswa')->insert(['wali_user_id' => $wali['user_id'], 'siswa_id' => $siswaId]);
        ActivityLog::record('tautkan', 'wali_siswa', $id, 'Tautkan siswa #' . $siswaId);

        return redirect()->to('wali/' . $id)->with('sukses', 'Siswa ditautkan ke wali.');
    }

    public function detach(int $id, int $siswaId)
    {
        $wali = db_connect()->table('wali')->where('id', $id)->get()->getRowArray();
        if ($wali === null) {
            return redirect()->to('wali')->with('errors', ['Wali tidak ditemukan.']);
        }

        db_connect()->table('wali_siswa')->where('wali_user_id', $wali['user_id'])->where('siswa_id', $siswaId)->delete();
        ActivityLog::record('lepas', 'wali_siswa', $id, 'Lepas siswa #' . $siswaId);

        return redirect()->to('wali/' . $id)->with('sukses', 'Tautan siswa dilepas.');
    }

    public function toggle(int $id)
    {
        $db   = db_connect();
        $wali = $db->table('wali')->where('id', $id)->get()->getRowArray();
        if ($wali === null) {
            return redirect()->to('wali')->with('errors', ['Wali tidak ditemukan.']);
        }

        $user = $db->table('users')->where('id', $wali['user_id'])->get()->getRowArray();
        $db->table('users')->where('id', $wali['user_id'])->update([
            'is_active'  => (int) ! $user['is_active'],
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        ActivityLog::record('status', 'wali', $id, $user['is_active'] ? 'Nonaktifkan wali' : 'Aktifkan wali');

        return redirect()->to('wali/' . $id)->with('sukses', 'Status wali diperbarui.');
    }
}