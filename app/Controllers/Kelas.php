<?php

namespace App\Controllers;

use App\Models\KelasModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Kelas extends BaseController
{
    public function index()
    {
        return view('kelas/index', ['rows' => model(KelasModel::class)->orderBy('tingkat')->orderBy('nama')->findAll()]);
    }

    public function create()
    {
        return view('kelas/form', ['row' => null]);
    }

    public function store()
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(KelasModel::class)->insert($this->request->getPost(['nama', 'tingkat']));

        return redirect()->to('/kelas')->with('sukses', 'Kelas berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = model(KelasModel::class)->find($id);
        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('kelas/form', ['row' => $row]);
    }

    public function update(int $id)
    {
        if (! $this->validateData($this->request->getPost(), $this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(KelasModel::class)->update($id, $this->request->getPost(['nama', 'tingkat']));

        return redirect()->to('/kelas')->with('sukses', 'Kelas berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        try {
            model(KelasModel::class)->delete($id);
        } catch (DatabaseException) {
            return redirect()->to('/kelas')->with('errors', ['Kelas tidak bisa dihapus karena masih memiliki siswa.']);
        }

        return redirect()->to('/kelas')->with('sukses', 'Kelas berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $unik = 'is_unique[kelas.nama' . ($id !== null ? ',id,' . $id : '') . ']';

        return [
            'nama' => [
                'label' => 'Nama kelas',
                'rules' => 'required|max_length[20]|' . $unik,
                'errors' => [
                    'required'   => 'Nama kelas wajib diisi.',
                    'max_length' => 'Nama kelas maksimal 20 karakter.',
                    'is_unique'  => 'Nama kelas sudah dipakai.',
                ],
            ],
            'tingkat' => [
                'label' => 'Tingkat',
                'rules' => 'required|integer|greater_than[0]|less_than[13]',
                'errors' => [
                    'required'     => 'Tingkat wajib diisi.',
                    'integer'      => 'Tingkat harus angka.',
                    'greater_than' => 'Tingkat harus antara 1 sampai 12.',
                    'less_than'    => 'Tingkat harus antara 1 sampai 12.',
                ],
            ],
        ];
    }
}