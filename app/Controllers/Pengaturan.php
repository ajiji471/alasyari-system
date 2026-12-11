<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;

class Pengaturan extends BaseController
{
    private const GROUPS = [
        'Identitas madrasah' => [
            'nama_madrasah'        => 'Nama madrasah',
            'alamat_madrasah'      => 'Alamat',
            'desa'                 => 'Desa/kelurahan',
            'kecamatan'            => 'Kecamatan',
            'kontak_madrasah'      => 'Kontak',
            'akreditasi_madrasah'  => 'Akreditasi',
            'yayasan_nama'         => 'Nama yayasan',
            'kepala_madrasah_nama' => 'Nama kepala madrasah',
            'kepala_madrasah_nip'  => 'NIP kepala madrasah',
            'kota_ttd'             => 'Kota tanda tangan',
            'instansi_verifikasi'  => 'Instansi verifikasi',
            'verifikator_nama'     => 'Nama verifikator',
            'verifikator_nip'      => 'NIP verifikator',
        ],
        'Poin siswa' => [
            'poin_siswa_hadir'         => 'Hadir',
            'poin_siswa_bertanya'      => 'Aktif bertanya',
            'poin_siswa_maju'          => 'Maju ke depan',
            'poin_siswa_tugas'         => 'Mengerjakan tugas',
            'poin_siswa_tidur'         => 'Tidur di kelas',
            'poin_siswa_main_hp'       => 'Bermain ponsel',
            'poin_siswa_tidak_menulis' => 'Tidak menulis',
            'poin_siswa_sulit_diatur'  => 'Susah diatur',
            'poin_siswa_bolos'         => 'Bolos',
        ],
        'Poin guru' => [
            'poin_guru_hadir'            => 'Hadir mengajar',
            'poin_guru_peduli'           => 'Memberi poin positif ke siswa',
            'maks_poin_peduli_per_agenda' => 'Batas poin kepedulian per pertemuan',
        ],
        'Penilaian & bakat' => [
            'nilai_min'                    => 'Nilai minimum',
            'nilai_max'                    => 'Nilai maksimum',
            'ambang_bakat_min_nilai'       => 'Minimal nilai untuk analisis bakat',
            'ambang_bakat_min_pertemuan'   => 'Minimal pertemuan untuk analisis bakat',
            'bakat_persentil_atas'         => 'Batas atas bakat (%)',
            'bakat_persentil_bawah'        => 'Batas bawah bakat (%)',
        ],
        'Operasional' => [
            'tahun_ajaran'                 => 'Tahun ajaran',
            'semester_aktif'               => 'Semester aktif',
            'hari_belajar'                 => 'Hari belajar (1=Senin … 7=Minggu)',
            'menit_per_jp'                 => 'Menit per jam pelajaran',
            'polling_detik'                => 'Interval pembaruan dashboard (detik)',
            'pembiasaan_batas_mundur_hari' => 'Batas mundur input pembiasaan (hari)',
            'kbc_ambang_kampanye'          => 'Ambang kampanye budaya kerja',
        ],
    ];

    public function index()
    {
        $rows = db_connect()->table('pengaturan')->get()->getResultArray();
        $nilai = array_column($rows, 'value', 'key');

        $groups = [];
        foreach (self::GROUPS as $judul => $items) {
            $fields = [];
            foreach ($items as $key => $label) {
                $fields[] = ['key' => $key, 'label' => $label, 'value' => $nilai[$key] ?? ''];
            }
            $groups[$judul] = $fields;
        }

        return view('admin/pengaturan/index', ['groups' => $groups]);
    }

    public function update()
    {
        $allowed = [];
        foreach (self::GROUPS as $items) {
            $allowed = array_merge($allowed, array_keys($items));
        }

        $input  = (array) $this->request->getPost('setting');
        $db     = db_connect();
        $count  = 0;
        $errors = [];

        // Key yang harus berupa angka utuh/desimal dan punya rentang masuk akal.
        $numRules = [
            'poin_siswa_hadir'         => [0, 100],
            'poin_siswa_bertanya'      => [0, 100],
            'poin_siswa_maju'          => [0, 100],
            'poin_siswa_tugas'         => [0, 100],
            'poin_siswa_tidur'         => [0, -100],
            'poin_siswa_main_hp'       => [0, -100],
            'poin_siswa_tidak_menulis' => [0, -100],
            'poin_siswa_sulit_diatur'  => [0, -100],
            'poin_siswa_bolos'         => [0, -100],
            'poin_guru_hadir'          => [0, 100],
            'poin_guru_peduli'         => [0, 100],
            'maks_poin_peduli_per_agenda' => [1, 100],
            'nilai_min'                => [0, 100],
            'nilai_max'                => [0, 100],
            'ambang_bakat_min_nilai'   => [0, 100],
            'ambang_bakat_min_pertemuan' => [1, 365],
            'bakat_persentil_atas'     => [1, 100],
            'bakat_persentil_bawah'    => [1, 100],
            'menit_per_jp'             => [1, 240],
            'hari_belajar'             => [1, 7],
            'polling_detik'            => [3, 3600],
            'pembiasaan_batas_mundur_hari' => [1, 365],
            'kbc_ambang_kampanye'      => [1, 1000],
        ];

        foreach ($input as $key => $value) {
            if (! in_array($key, $allowed, true)) {
                continue;
            }

            $val = trim((string) $value);

            if (isset($numRules[$key])) {
                [$min, $max] = $numRules[$key];
                if ($val === '' || ! is_numeric($val)) {
                    $errors[] = self::GROUPS[$this->groupOf($key)][$key] . ' harus berupa angka.';
                    continue;
                }
                $num = (float) $val;
                $low  = min($min, $max);
                $high = max($min, $max);
                if ($num < $low || $num > $high) {
                    $errors[] = $key . ' harus antara ' . $low . ' dan ' . $high . '.';
                    continue;
                }
            }

            if (isset($input['nilai_min']) && isset($input['nilai_max'])
                && $key === 'nilai_max' && is_numeric($input['nilai_min'])
                && is_numeric($val) && (float) $val < (float) $input['nilai_min']) {
                $errors[] = 'Nilai maksimum tidak boleh kurang dari nilai minimum.';
                continue;
            }

            $exists = $db->table('pengaturan')->where('key', $key)->countAllResults() > 0;
            if ($exists) {
                $db->table('pengaturan')->where('key', $key)->update([
                    'value'      => $val,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $count++;
            }
        }

        if ($errors !== []) {
            return redirect()->to('pengaturan')->withInput()->with('errors', $errors);
        }

        ActivityLog::record('ubah', 'pengaturan', null, $count . ' pengaturan diperbarui');

        return redirect()->to('pengaturan')->with('sukses', 'Pengaturan disimpan.');
    }

    private function groupOf(string $key): string
    {
        foreach (self::GROUPS as $judul => $items) {
            if (isset($items[$key])) {
                return $judul;
            }
        }

        return $key;
    }
}