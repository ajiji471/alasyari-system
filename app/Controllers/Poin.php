<?php

namespace App\Controllers;

use App\Libraries\ActivityLog;
use App\Libraries\Poin as PoinLib;

class Poin extends BaseController
{
    public function simpan(int $agendaId)
    {
        $db     = db_connect();
        $agenda = $db->table('agenda_kelas')
            ->where(['id' => $agendaId, 'guru_id' => (int) session()->get('guru_id')])
            ->get()->getRowArray();
        if ($agenda === null) {
            return $this->forbidden('Agenda ini milik guru lain.');
        }

        $jenis   = (string) $this->request->getPost('jenis');
        $siswaId = (int) $this->request->getPost('siswa_id');
        if (! isset(PoinLib::MANUAL[$jenis])) {
            return redirect()->to('agenda/' . $agendaId)->with('errors', ['Kategori poin tidak dikenal.']);
        }

        $siswa = $db->table('siswa')
            ->where(['id' => $siswaId, 'kelas_id' => $agenda['kelas_id'], 'aktif' => 1])
            ->get()->getRowArray();
        if ($siswa === null) {
            return redirect()->to('agenda/' . $agendaId)->with('errors', ['Siswa tidak termasuk kelas agenda ini.']);
        }

        $tahun = PoinLib::tahunAktif();
        if ($tahun === null) {
            return redirect()->to('agenda/' . $agendaId)->with('errors', ['Tahun ajaran aktif belum tersedia.']);
        }

        $config = PoinLib::MANUAL[$jenis];
        $nilai  = PoinLib::nilai($config['key']);
        if ($nilai === 0) {
            return redirect()->to('agenda/' . $agendaId)->with('errors', ['Nilai poin untuk kategori ini belum diatur.']);
        }

        $userId = (int) session()->get('user_id');
        $db->transStart();

        $pointId = PoinLib::catat([
            'tahun_ajaran_id' => $tahun['id'],
            'target_type'     => 'siswa',
            'target_id'       => $siswaId,
            'agenda_id'       => $agendaId,
            'jenis'           => $jenis,
            'nilai'           => $nilai,
            'catatan'         => $config['label'],
            'created_by'      => $userId,
        ]);

        $pesan = 'Poin ' . ($nilai > 0 ? '+' : '') . $nilai . ' diberikan: ' . $config['label'] . '.';

        if ($jenis === 'siswa_bertanya') {
            $maks    = PoinLib::nilai('maks_poin_peduli_per_agenda');
            $dipakai = PoinLib::hitungAktif($agendaId, 'guru', (int) $agenda['guru_id'], 'guru_peduli');
            if ($maks > 0 && $dipakai < $maks) {
                $nilaiGuru = PoinLib::nilai('poin_guru_peduli');
                if ($nilaiGuru !== 0) {
                    PoinLib::catat([
                        'tahun_ajaran_id' => $tahun['id'],
                        'target_type'     => 'guru',
                        'target_id'       => (int) $agenda['guru_id'],
                        'agenda_id'       => $agendaId,
                        'ref_point_id'    => $pointId,
                        'jenis'           => 'guru_peduli',
                        'nilai'           => $nilaiGuru,
                        'catatan'         => 'Peduli: ' . $siswa['nama'],
                        'created_by'      => $userId,
                    ]);
                    $pesan .= ' Poin kepedulian guru +' . $nilaiGuru . '.';
                }
            } else {
                $pesan .= ' Batas poin kepedulian per pertemuan tercapai.';
            }
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            $db->resetTransStatus();

            return redirect()->to('agenda/' . $agendaId)->with('errors', ['Poin gagal disimpan.']);
        }

        ActivityLog::record('tambah', 'poin', $pointId, 'Poin ' . $jenis . ' untuk ' . $siswa['nama']);

        return redirect()->to('agenda/' . $agendaId)->with('sukses', $pesan);
    }

    public function batalkan(int $pointId)
    {
        $db    = db_connect();
        $point = $db->table('point_log')->where('id', $pointId)->get()->getRowArray();
        if ($point === null) {
            return redirect()->to('agenda')->with('errors', ['Poin tidak ditemukan.']);
        }

        $role   = session()->get('role');
        $userId = (int) session()->get('user_id');
        if ($role !== 'admin' && (int) $point['created_by'] !== $userId) {
            return $this->forbidden('Poin ini bukan milik Anda.');
        }
        if ((int) $point['dibatalkan'] === 1) {
            return redirect()->to('agenda/' . $point['agenda_id'])->with('errors', ['Poin sudah dibatalkan.']);
        }

        $alasan = $role === 'admin' ? 'Koreksi admin' : 'Dibatalkan guru';

        $db->transStart();
        PoinLib::batalkan($pointId, $userId, $alasan);

        if ($point['target_type'] === 'siswa') {
            $turunan = $db->table('point_log')
                ->where(['ref_point_id' => $pointId, 'dibatalkan' => 0])
                ->get()->getResultArray();
            foreach ($turunan as $child) {
                PoinLib::batalkan((int) $child['id'], $userId, 'Poin induk dibatalkan');
            }
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            $db->resetTransStatus();

            return redirect()->to('agenda/' . $point['agenda_id'])->with('errors', ['Poin gagal dibatalkan.']);
        }

        ActivityLog::record('batal', 'poin', $pointId, 'Batalkan poin ' . $point['jenis']);

        $target = $point['agenda_id'] !== null ? 'agenda/' . $point['agenda_id'] : 'agenda';

        return redirect()->to($target)->with('sukses', 'Poin dibatalkan.');
    }

    private function forbidden(string $message)
    {
        return service('response')->setStatusCode(403)->setBody(view('errors/forbidden', ['message' => $message]));
    }
}