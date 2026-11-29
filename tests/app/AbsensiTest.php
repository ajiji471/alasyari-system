<?php

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class AbsensiTest extends CIUnitTestCase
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

    private function asAdmin(): static
    {
        return $this->withSession(['user_id' => 1, 'username' => 'admin', 'nama' => 'Administrator', 'role' => 'admin']);
    }

    private function asGuru(): static
    {
        return $this->withSession(['user_id' => 2, 'username' => 'guru1', 'nama' => 'Guru Satu', 'role' => 'guru']);
    }

    public function testTamuAbsensiRedirect(): void
    {
        $this->get('absensi')->assertRedirectTo(site_url('login'));
    }

    public function testGuruSimpanViaProcedure(): void
    {
        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '1', 'tanggal' => '2026-11-10', 'status' => 'H',
        ])->assertRedirectTo(site_url('absensi'));

        $row = model(\App\Models\AbsensiModel::class)->where(['siswa_id' => 1, 'tanggal' => '2026-11-10'])->first();
        $this->assertNotNull($row);
        $this->assertSame('H', $row['status']);
    }

    public function testUpsertTanggalSama(): void
    {
        $model = model(\App\Models\AbsensiModel::class);

        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '1', 'tanggal' => '2026-11-10', 'status' => 'H',
        ])->assertRedirect();
        $this->resetServices();
        $this->mockSession();
        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '1', 'tanggal' => '2026-11-10', 'status' => 'S', 'keterangan' => 'Demam',
        ])->assertRedirectTo(site_url('absensi'));

        $rows = $model->where(['siswa_id' => 1, 'tanggal' => '2026-11-10'])->findAll();
        $this->assertCount(1, $rows);
        $this->assertSame('S', $rows[0]['status']);
        $this->assertSame('Demam', $rows[0]['keterangan']);
    }

    public function testStatusInvalidDitolak(): void
    {
        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '1', 'tanggal' => '2026-11-10', 'status' => 'X',
        ])->assertRedirect();

        $this->assertContains('Status harus H, S, I, atau A.', session()->get('errors'));
    }

    public function testSiswaTidakAda(): void
    {
        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '999', 'tanggal' => '2026-11-10', 'status' => 'H',
        ])->assertRedirect();

        $this->assertContains('Siswa tidak ditemukan.', session()->get('errors'));
    }

    public function testTanggalKosong(): void
    {
        $this->asGuru()->post('absensi', $this->csrfField() + [
            'siswa_id' => '1', 'tanggal' => '', 'status' => 'H',
        ])->assertRedirect();

        $this->assertContains('Tanggal wajib diisi.', session()->get('errors'));
    }

    public function testProcedureStatusInvalidSignal(): void
    {
        try {
            $this->conn->query("CALL sp_simpan_absensi(1, '2026-11-10', 'X', NULL)");
            $this->fail('SIGNAL tidak muncul.');
        } catch (DatabaseException $e) {
            $this->assertStringContainsString('Status harus H, S, I, atau A.', $e->getMessage());
        }
    }

    public function testProcedureSiswaTidakAdaSignal(): void
    {
        try {
            $this->conn->query("CALL sp_simpan_absensi(999, '2026-11-10', 'H', NULL)");
            $this->fail('SIGNAL tidak muncul.');
        } catch (DatabaseException $e) {
            $this->assertStringContainsString('Siswa tidak ditemukan.', $e->getMessage());
        }
    }

    public function testListJoinTanggal(): void
    {
        $result = $this->asGuru()->get('absensi?tanggal=2026-11-01');
        $result->assertStatus(200);
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('7A');
        $result->assertSee('4 absensi pada 2026-11-01.');
        $result->assertDontSee('Dewi Lestari');
    }

    public function testGuruTidakBisaHapus(): void
    {
        $this->asGuru()->post('absensi/1/hapus', $this->csrfField())->assertStatus(403);
    }

    public function testAdminHapus(): void
    {
        $this->asAdmin()->post('absensi/1/hapus', $this->csrfField())->assertRedirectTo(site_url('absensi'));

        $this->assertNull(model(\App\Models\AbsensiModel::class)->find(1));
    }
}