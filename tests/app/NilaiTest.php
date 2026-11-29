<?php

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class NilaiTest extends CIUnitTestCase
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

    private function csrfField(): array
    {
        $security = config('Security');
        $token    = str_repeat('ab', 16);
        service('superglobals')->setCookie($security->cookieName, $token);

        return [$security->tokenName => $token];
    }

    private function asGuru(): static
    {
        return $this->withSession(['user_id' => 2, 'username' => 'guru1', 'nama' => 'Guru Satu', 'role' => 'guru']);
    }

    public function testFunctionStatusNilai(): void
    {
        foreach ([92.5 => 'A', 85 => 'B', 78 => 'C', 67.5 => 'D', 55 => 'E'] as $angka => $huruf) {
            $row = $this->conn->query('SELECT fn_status_nilai(?) AS s', [$angka])->getRowArray();
            $this->assertSame($huruf, $row['s']);
        }
    }

    public function testTamuNilaiRedirect(): void
    {
        $this->get('nilai')->assertRedirectTo(site_url('login'));
    }

    public function testGuruInputNilaiViaProcedure(): void
    {
        $this->asGuru()->post('nilai', $this->csrfField() + [
            'siswa_id' => '1', 'mapel_id' => '3', 'nilai' => '80', 'tanggal' => '2026-11-10',
        ])->assertRedirectTo(site_url('nilai'));

        $row = model(\App\Models\NilaiModel::class)->where(['siswa_id' => 1, 'mapel_id' => 3])->first();
        $this->assertNotNull($row);
        $this->assertSame('80.00', $row['nilai']);

        $audit = $this->conn->query('SELECT * FROM nilai_audit WHERE nilai_id = ? AND aksi = ?', [$row['id'], 'INSERT'])->getRowArray();
        $this->assertNotNull($audit);
        $this->assertSame('80.00', $audit['nilai_baru']);
    }

    public function testProcedureTolakNilaiDiAtas100(): void
    {
        $this->expectException(DatabaseException::class);
        $this->expectExceptionMessageMatches('/Nilai harus antara 0 sampai 100/');

        model(\App\Models\NilaiModel::class)->tambahViaProcedure(1, 1, 150, '2026-11-10');
    }

    public function testProcedureTolakSiswaTidakAda(): void
    {
        $this->expectException(DatabaseException::class);
        $this->expectExceptionMessageMatches('/Siswa tidak ditemukan/');

        model(\App\Models\NilaiModel::class)->tambahViaProcedure(999, 1, 80, '2026-11-10');
    }

    public function testProcedureTolakMapelTidakAda(): void
    {
        $this->expectException(DatabaseException::class);
        $this->expectExceptionMessageMatches('/Mata pelajaran tidak ditemukan/');

        model(\App\Models\NilaiModel::class)->tambahViaProcedure(1, 999, 80, '2026-11-10');
    }

    public function testHttpNilaiInvalidDitolakValidasi(): void
    {
        $this->asGuru()->post('nilai', $this->csrfField() + [
            'siswa_id' => '1', 'mapel_id' => '1', 'nilai' => '150', 'tanggal' => '2026-11-10',
        ])->assertRedirect();

        $this->assertContains('Nilai harus antara 0 sampai 100.', session()->get('errors'));
    }

    public function testAuditUpdate(): void
    {
        model(\App\Models\NilaiModel::class)->update(1, ['nilai' => 95]);

        $audit = $this->conn->query("SELECT * FROM nilai_audit WHERE nilai_id = 1 AND aksi = 'UPDATE'")->getRowArray();
        $this->assertNotNull($audit);
        $this->assertSame('85.00', $audit['nilai_lama']);
        $this->assertSame('95.00', $audit['nilai_baru']);
    }

    public function testAuditDelete(): void
    {
        model(\App\Models\NilaiModel::class)->delete(1);

        $audit = $this->conn->query("SELECT * FROM nilai_audit WHERE nilai_id = 1 AND aksi = 'DELETE'")->getRowArray();
        $this->assertNotNull($audit);
        $this->assertSame('85.00', $audit['nilai_lama']);
        $this->assertNull($audit['nilai_baru']);
    }

    public function testDaftarJoinDanStatus(): void
    {
        $result = $this->asGuru()->get('nilai');
        $result->assertStatus(200);
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('Matematika');
        $result->assertSee('7A');
        $result->assertSee('85.00');
    }

    public function testGuruEditNilai(): void
    {
        $this->asGuru()->post('nilai/1', $this->csrfField() + [
            'siswa_id' => '1', 'mapel_id' => '1', 'nilai' => '90', 'tanggal' => '2026-11-01',
        ])->assertRedirectTo(site_url('nilai'));

        $this->assertSame('90.00', model(\App\Models\NilaiModel::class)->find(1)['nilai']);
    }

    public function testGuruHapusNilai(): void
    {
        $this->asGuru()->post('nilai/6/hapus', $this->csrfField())->assertRedirectTo(site_url('nilai'));

        $this->assertNull(model(\App\Models\NilaiModel::class)->find(6));
    }
}