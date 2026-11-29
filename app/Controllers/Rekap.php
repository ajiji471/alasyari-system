<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\RekapModel;

class Rekap extends BaseController
{
    public function index()
    {
        $filter = [
            'q'           => (string) ($this->request->getGet('q') ?? ''),
            'kelas'       => $this->request->getGet('kelas') ?? [],
            'rata_dari'   => (string) ($this->request->getGet('rata_dari') ?? ''),
            'rata_sampai' => (string) ($this->request->getGet('rata_sampai') ?? ''),
        ];

        $model = model(RekapModel::class);

        return view('rekap/index', [
            'nilai'   => $model->nilai($filter),
            'absensi' => $model->absensi($filter),
            'kelas'   => model(KelasModel::class)->orderBy('nama')->findAll(),
            'filter'  => $filter,
        ]);
    }
}