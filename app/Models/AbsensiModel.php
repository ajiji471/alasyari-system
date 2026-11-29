<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table         = 'absensi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['siswa_id', 'tanggal', 'status', 'keterangan'];
    protected $useTimestamps = true;

    public function simpanViaProcedure(int $siswaId, string $tanggal, string $status, ?string $keterangan): void
    {
        $this->db->query('CALL sp_simpan_absensi(?, ?, ?, ?)', [$siswaId, $tanggal, $status, $keterangan]);
    }

    public function daftar(string $tanggal): array
    {
        return $this->select('absensi.*, siswa.nama AS nama_siswa, siswa.nis AS nis, kelas.nama AS nama_kelas')
            ->join('siswa', 'siswa.id = absensi.siswa_id')
            ->join('kelas', 'kelas.id = siswa.kelas_id')
            ->where('absensi.tanggal', $tanggal)
            ->orderBy('siswa.nama', 'ASC')
            ->findAll();
    }

    public function tanggalTerbaru(): ?string
    {
        $row = $this->select('tanggal')->orderBy('tanggal', 'DESC')->first();

        return $row['tanggal'] ?? null;
    }
}