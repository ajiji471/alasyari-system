<?php

namespace App\Controllers;

use App\Models\MapelModel;
use App\Models\NilaiModel;
use App\Models\SiswaModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Nilai extends BaseController
{
    public function index()
    {
        return view('nilai/index', ['rows' => model(NilaiModel::class)->daftar()]);
    }

    public function create()
    {
        return view('nilai/form', [
            'row'   => null,
            'siswa' => model(SiswaModel::class)->orderBy('nama')->findAll(),
            'mapel' => model(MapelModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            model(NilaiModel::class)->tambahViaProcedure(
                (int) $this->request->getPost('siswa_id'),
                (int) $this->request->getPost('mapel_id'),
                (float) $this->request->getPost('nilai'),
                (string) $this->request->getPost('tanggal')
            );
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('errors', [$this->pesanProcedure($e->getMessage())]);
        }

        return redirect()->to('/nilai')->with('sukses', 'Nilai berhasil disimpan melalui procedure.');
    }

    public function edit(int $id)
    {
        $row = model(NilaiModel::class)->find($id);
        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('nilai/form', [
            'row'   => $row,
            'siswa' => model(SiswaModel::class)->orderBy('nama')->findAll(),
            'mapel' => model(MapelModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(NilaiModel::class)->update($id, $this->request->getPost(['siswa_id', 'mapel_id', 'nilai', 'tanggal']));

        return redirect()->to('/nilai')->with('sukses', 'Nilai berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        model(NilaiModel::class)->delete($id);

        return redirect()->to('/nilai')->with('sukses', 'Nilai berhasil dihapus.');
    }

    private function pesanProcedure(string $raw): string
    {
        if (preg_match('/MESSAGE_TEXT\s*=\s*\'([^\']+)\'|:\s*(.+)$/', $raw, $m)) {
            return trim($m[1] !== '' ? $m[1] : ($m[2] ?? $raw));
        }

        return $raw;
    }

    private function rules(): array
    {
        return [
            'siswa_id' => [
                'label' => 'Siswa',
                'rules' => 'required|is_not_unique[siswa.id]',
                'errors' => [
                    'required'      => 'Siswa wajib dipilih.',
                    'is_not_unique' => 'Siswa tidak ditemukan.',
                ],
            ],
            'mapel_id' => [
                'label' => 'Mata pelajaran',
                'rules' => 'required|is_not_unique[mapel.id]',
                'errors' => [
                    'required'      => 'Mata pelajaran wajib dipilih.',
                    'is_not_unique' => 'Mata pelajaran tidak ditemukan.',
                ],
            ],
            'nilai' => [
                'label' => 'Nilai',
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
                'errors' => [
                    'required'             => 'Nilai wajib diisi.',
                    'decimal'              => 'Nilai harus angka.',
                    'greater_than_equal_to' => 'Nilai harus antara 0 sampai 100.',
                    'less_than_equal_to'    => 'Nilai harus antara 0 sampai 100.',
                ],
            ],
            'tanggal' => [
                'label' => 'Tanggal',
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'   => 'Tanggal wajib diisi.',
                    'valid_date' => 'Tanggal tidak valid (format YYYY-MM-DD).',
                ],
            ],
        ];
    }
}