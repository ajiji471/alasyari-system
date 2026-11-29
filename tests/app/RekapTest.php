<?php

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class RekapTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected $setUpMethods = [
        'resetFactories',
        'resetServices',
        'mockCache',
        'mockEmail',
        'mockSession',
    ];

    private BaseConnection $conn;

    protected function setUp(): void
    {
        parent::setUp();

        $this->conn = \Config\Database::connect();
        $this->conn->query('DELETE FROM nilai');
        $this->conn->query('DELETE FROM nilai_audit');
        $this->conn->query('DELETE FROM absensi');
        $this->conn->query('DELETE FROM siswa');
        $this->conn->query('DELETE FROM kelas');
        $this->conn->query('DELETE FROM mapel');

        $sql = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql = preg_replace('/^--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $this->conn->query($stmt);
        }
    }

    private function asGuru(): static
    {
        return $this->withSession(['user_id' => 2, 'username' => 'guru1', 'nama' => 'Guru Satu', 'role' => 'guru']);
    }

    public function testTamuRekapRedirect(): void
    {
        $this->get('rekap')->assertRedirectTo(site_url('login'));
    }

    public function testViewNilaiAgregat(): void
    {
        $row = $this->conn->query('SELECT * FROM v_rekap_nilai WHERE siswa_id = 1')->getRowArray();

        $this->assertSame(2, (int) $row['jumlah_nilai']);
        $this->assertSame('177.50', $row['total_nilai']);
        $this->assertSame('88.75', $row['rata_nilai']);
        $this->assertSame('92.50', $row['nilai_tertinggi']);
        $this->assertSame('85.00', $row['nilai_terendah']);
    }

    public function testViewAbsensiAgregat(): void
    {
        $row = $this->conn->query('SELECT * FROM v_rekap_absensi WHERE siswa_id = 2')->getRowArray();

        $this->assertSame(2, (int) $row['total_absensi']);
        $this->assertSame(1, (int) $row['hadir']);
        $this->assertSame(0, (int) $row['sakit']);
        $this->assertSame(1, (int) $row['izin']);
        $this->assertSame(0, (int) $row['alpa']);

        $kosong = $this->conn->query('SELECT * FROM v_rekap_absensi WHERE siswa_id = 7')->getRowArray();
        $this->assertSame(0, (int) $kosong['total_absensi']);
        $this->assertSame(0, (int) $kosong['hadir']);
    }

    public function testHttpRekapTampilAgregat(): void
    {
        $result = $this->asGuru()->get('rekap');
        $result->assertStatus(200);
        $result->assertSee('88.75');
        $result->assertSee('177.50');
        $result->assertSee('8 siswa ditampilkan.');
    }

    public function testFilterLike(): void
    {
        $result = $this->asGuru()->get('rekap?q=Ahmad');
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('Ahmad Rizki');
        $result->assertDontSee('Budi Santoso');
        $result->assertSee('2 siswa ditampilkan.');
    }

    public function testFilterInKelas(): void
    {
        $result = $this->asGuru()->get('rekap?kelas[]=1');
        $result->assertSee('3 siswa ditampilkan.');
        $result->assertSee('Siti Aminah');
        $result->assertDontSee('Budi Santoso');
    }

    public function testFilterBetweenRata(): void
    {
        $result = $this->asGuru()->get('rekap?rata_dari=80&rata_sampai=90');
        $result->assertSee('2 siswa ditampilkan.');
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('Siti Aminah');
        $result->assertDontSee('Budi Santoso');
    }

    public function testFilterKombinasi(): void
    {
        $result = $this->asGuru()->get('rekap?q=Ahmad&kelas[]=1&rata_dari=80&rata_sampai=90');
        $result->assertSee('1 siswa ditampilkan.');
        $result->assertSee('Ahmad Fauzi');
        $result->assertDontSee('Ahmad Rizki');
    }
}