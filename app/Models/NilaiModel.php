<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table         = 'nilai';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['siswa_id', 'mapel_id', 'nilai', 'tanggal'];
    protected $useTimestamps = true;

    public function tambahViaProcedure(int $siswaId, int $mapelId, float $nilai, string $tanggal): void
    {
        $this->db->query('CALL sp_tambah_nilai(?, ?, ?, ?)', [$siswaId, $mapelId, $nilai, $tanggal]);
    }

    public function daftar(): array
    {
        return $this->select('nilai.*, siswa.nama AS nama_siswa, kelas.nama AS nama_kelas, mapel.nama AS nama_mapel, fn_status_nilai(nilai.nilai) AS status')
            ->join('siswa', 'siswa.id = nilai.siswa_id')
            ->join('kelas', 'kelas.id = siswa.kelas_id')
            ->join('mapel', 'mapel.id = nilai.mapel_id')
            ->orderBy('nilai.tanggal', 'DESC')
            ->orderBy('siswa.nama', 'ASC')
            ->findAll();
    }
}