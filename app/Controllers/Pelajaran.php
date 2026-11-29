<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;

class Pelajaran extends BaseController
{
    public function index()
    {
        $pelajaran = db_connect()->table('pelajaran')->orderBy('nama')->get()->getResultArray();

        return view('admin/pelajaran/index', ['pelajaran' => $pelajaran]);
    }

    public function create()
    {
        return view('admin/pelajaran/form', ['pelajaran' => null]);
    }

    public function store()
    {
        if (! $this->validate(['nama' => 'required|max_length[100]|is_unique[pelajaran.nama]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->table('pelajaran')->insert(['nama' => trim((string) $this->request->getPost('nama'))]);
        ActivityLog::record('tambah', 'pelajaran', (int) $db->insertID(), 'Tambah pelajaran');

        return redirect()->to('pelajaran')->with('sukses', 'Pelajaran ditambahkan.');
    }

    public function edit(int $id)
    {
        $pelajaran = db_connect()->table('pelajaran')->where('id', $id)->get()->getRowArray();
        if ($pelajaran === null) {
            return redirect()->to('pelajaran')->with('errors', ['Pelajaran tidak ditemukan.']);
        }

        return view('admin/pelajaran/form', ['pelajaran' => $pelajaran]);
    }

    public function update(int $id)
    {
        $pelajaran = db_connect()->table('pelajaran')->where('id', $id)->get()->getRowArray();
        if ($pelajaran === null) {
            return redirect()->to('pelajaran')->with('errors', ['Pelajaran tidak ditemukan.']);
        }

        if (! $this->validate(['nama' => "required|max_length[100]|is_unique[pelajaran.nama,id,{$id}]"])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        db_connect()->table('pelajaran')->where('id', $id)->update(['nama' => trim((string) $this->request->getPost('nama'))]);
        ActivityLog::record('ubah', 'pelajaran', $id, 'Ubah pelajaran');

        return redirect()->to('pelajaran')->with('sukses', 'Pelajaran diperbarui.');
    }
}