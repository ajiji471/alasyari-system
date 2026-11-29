<?php

namespace App\Controllers;

use App\Models\MapelModel;

class Mapel extends BaseController
{
    public function index()
    {
        return view('mapel/index', ['rows' => model(MapelModel::class)->orderBy('nama')->findAll()]);
    }

    public function create()
    {
        return view('mapel/form', ['row' => null]);
    }

    public function store()
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(MapelModel::class)->insert($this->request->getPost(['kode', 'nama']));

        return redirect()->to('/mapel')->with('sukses', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = model(MapelModel::class)->find($id);
        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('mapel/form', ['row' => $row]);
    }

    public function update(int $id)
    {
        if (! $this->validateData($this->request->getPost(), $this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(MapelModel::class)->update($id, $this->request->getPost(['kode', 'nama']));

        return redirect()->to('/mapel')->with('sukses', 'Mata pelajaran berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        model(MapelModel::class)->delete($id);

        return redirect()->to('/mapel')->with('sukses', 'Mata pelajaran berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $unik = 'is_unique[mapel.kode' . ($id !== null ? ',id,' . $id : '') . ']';

        return [
            'kode' => [
                'label' => 'Kode',
                'rules' => 'required|max_length[10]|' . $unik,
                'errors' => [
                    'required'   => 'Kode wajib diisi.',
                    'max_length' => 'Kode maksimal 10 karakter.',
                    'is_unique'  => 'Kode sudah dipakai.',
                ],
            ],
            'nama' => [
                'label' => 'Nama mata pelajaran',
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Nama mata pelajaran wajib diisi.',
                    'max_length' => 'Nama mata pelajaran maksimal 100 karakter.',
                ],
            ],
        ];
    }
}