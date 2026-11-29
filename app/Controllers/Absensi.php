<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\SiswaModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Absensi extends BaseController
{
    public function index()
    {
        $model   = model(AbsensiModel::class);
        $tanggal = (string) ($this->request->getGet('tanggal') ?? '');
        if ($tanggal === '') {
            $tanggal = $model->tanggalTerbaru() ?? date('Y-m-d');
        }

        return view('absensi/index', [
            'rows'    => $model->daftar($tanggal),
            'tanggal' => $tanggal,
            'isAdmin' => session()->get('role') === 'admin',
        ]);
    }

    public function create()
    {
        return view('absensi/form', [
            'siswa' => model(SiswaModel::class)->orderBy('nama')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validateData($this->request->getPost(), $this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            model(AbsensiModel::class)->simpanViaProcedure(
                (int) $this->request->getPost('siswa_id'),
                (string) $this->request->getPost('tanggal'),
                (string) $this->request->getPost('status'),
                $this->request->getPost('keterangan') ?: null
            );
        } catch (DatabaseException $e) {
            return redirect()->back()->withInput()->with('errors', [$this->pesanProcedure($e->getMessage())]);
        }

        return redirect()->to('/absensi')->with('sukses', 'Absensi berhasil disimpan melalui procedure.');
    }

    public function delete(int $id)
    {
        model(AbsensiModel::class)->delete($id);

        return redirect()->to('/absensi')->with('sukses', 'Absensi berhasil dihapus.');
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
            'tanggal' => [
                'label' => 'Tanggal',
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'   => 'Tanggal wajib diisi.',
                    'valid_date' => 'Tanggal tidak valid (format YYYY-MM-DD).',
                ],
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[H,S,I,A]',
                'errors' => [
                    'required' => 'Status wajib dipilih.',
                    'in_list'  => 'Status harus H, S, I, atau A.',
                ],
            ],
            'keterangan' => [
                'label' => 'Keterangan',
                'rules' => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'Keterangan maksimal 255 karakter.',
                ],
            ],
        ];
    }
}