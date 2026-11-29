<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\SiswaModel;

class Siswa extends BaseController
{
    public function index()
    {
        $filter = [
            'q'            => trim((string) $this->request->getGet('q')),
            'kecuali'      => trim((string) $this->request->getGet('kecuali')),
            'kelas'        => $this->request->getGet('kelas') ?? [],
            'lahir_dari'   => (string) $this->request->getGet('lahir_dari'),
            'lahir_sampai' => (string) $this->request->getGet('lahir_sampai'),
        ];

        return view('siswa/index', [
            'rows'   => model(SiswaModel::class)->filtered($filter),
            'kelas'  => model(KelasModel::class)->orderBy('tingkat')->findAll(),
            'filter' => $filter,
            'isAdmin' => session()->get('role') === 'admin',
        ]);
    }

    public function create()
    {
        return view('siswa/form', ['row' => null, 'kelas' => model(KelasModel::class)->orderBy('tingkat')->findAll()]);
    }

    public function store()
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(SiswaModel::class)->insert($this->request->getPost(['nis', 'nama', 'jenis_kelamin', 'kelas_id', 'tanggal_lahir', 'alamat']));

        return redirect()->to('/siswa')->with('sukses', 'Siswa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = model(SiswaModel::class)->find($id);
        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('siswa/form', ['row' => $row, 'kelas' => model(KelasModel::class)->orderBy('tingkat')->findAll()]);
    }

    public function update(int $id)
    {
        if (! $this->validateData($this->request->getPost(), $this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(SiswaModel::class)->update($id, $this->request->getPost(['nis', 'nama', 'jenis_kelamin', 'kelas_id', 'tanggal_lahir', 'alamat']));

        return redirect()->to('/siswa')->with('sukses', 'Siswa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        model(SiswaModel::class)->delete($id);

        return redirect()->to('/siswa')->with('sukses', 'Siswa berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $unik = 'is_unique[siswa.nis' . ($id !== null ? ',id,' . $id : '') . ']';

        return [
            'nis' => [
                'label' => 'NIS',
                'rules' => 'required|max_length[20]|' . $unik,
                'errors' => [
                    'required'   => 'NIS wajib diisi.',
                    'max_length' => 'NIS maksimal 20 karakter.',
                    'is_unique'  => 'NIS sudah dipakai.',
                ],
            ],
            'nama' => [
                'label' => 'Nama',
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Nama wajib diisi.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'jenis_kelamin' => [
                'label' => 'Jenis kelamin',
                'rules' => 'required|in_list[L,P]',
                'errors' => [
                    'required' => 'Jenis kelamin wajib dipilih.',
                    'in_list'  => 'Jenis kelamin harus L atau P.',
                ],
            ],
            'kelas_id' => [
                'label' => 'Kelas',
                'rules' => 'required|is_not_unique[kelas.id]',
                'errors' => [
                    'required'      => 'Kelas wajib dipilih.',
                    'is_not_unique' => 'Kelas tidak ditemukan.',
                ],
            ],
            'tanggal_lahir' => [
                'label' => 'Tanggal lahir',
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'   => 'Tanggal lahir wajib diisi.',
                    'valid_date' => 'Tanggal lahir tidak valid (format YYYY-MM-DD).',
                ],
            ],
        ];
    }
}