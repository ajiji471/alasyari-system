<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class MasterAdminTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected $setUpMethods = [
        'resetFactories',
        'resetServices',
        'mockCache',
        'mockEmail',
        'mockSession',
    ];

    private $testDb;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testDb = \Config\Database::connect();
        $this->testDb->resetTransStatus();
        $sql      = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql      = preg_replace('/^--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $this->testDb->query($stmt);
        }
    }

    private function csrfField(): array
    {
        $security = config('Security');
        $token    = str_repeat('cd', 16);
        service('superglobals')->setCookie($security->cookieName, $token);

        return [$security->tokenName => $token];
    }

    private function asAdmin(): static
    {
        return $this->withSession([
            'user_id' => 1, 'username' => 'admin', 'nama' => 'Administrator',
            'role' => 'admin', 'is_super_admin' => 1,
        ]);
    }

    public function testGuruForbiddenFromAdminPages(): void
    {
        $this->withSession(['user_id' => 2, 'role' => 'guru', 'nama' => 'Guru Satu'])
            ->get('users')->assertStatus(403);
        $this->withSession(['user_id' => 2, 'role' => 'guru', 'nama' => 'Guru Satu'])
            ->get('pengaturan')->assertStatus(403);
    }

    public function testAdminMasterPagesRender(): void
    {
        foreach (['users', 'guru', 'siswa', 'wali', 'kelas', 'pelajaran', 'jadwal', 'tahun-ajaran', 'pengaturan', 'tahun-ajaran/kenaikan'] as $path) {
            $this->asAdmin()->get($path)->assertStatus(200);
        }
    }

    public function testCreatePelajaranAndRejectDuplicate(): void
    {
        $this->asAdmin()->post('pelajaran', $this->csrfField() + ['nama' => 'Fiqih'])->assertRedirect();
        $this->assertSame(1, $this->testDb->table('pelajaran')->where('nama', 'Fiqih')->countAllResults());

        $this->resetServices();
        $this->mockSession();
        $this->asAdmin()->post('pelajaran', $this->csrfField() + ['nama' => 'Fiqih'])->assertRedirect();

        $errors = session()->get('errors');
        $this->assertArrayHasKey('nama', $errors);
    }

    public function testCreateSiswaCreatesAccount(): void
    {
        $this->asAdmin()->post('siswa', $this->csrfField() + [
            'nis' => 'T0999', 'nama' => 'Siswa Baru', 'kelas_id' => 2,
        ])->assertRedirect();

        $siswa = $this->testDb->table('siswa')->where('nis', 'T0999')->get()->getRowArray();
        $this->assertNotNull($siswa);
        $this->assertSame(2, (int) $siswa['kelas_id']);

        $user = $this->testDb->table('users')->where('username', 'T0999')->get()->getRowArray();
        $this->assertNotNull($user);
        $this->assertSame('murid', $user['role']);
        // Password awal kini acak per-akun, bukan nilai tetap "123".
        $this->assertFalse(password_verify('123', $user['password_hash']));
        $this->assertFalse(password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT));
    }

    public function testWaliUsernameGeneratedUnique(): void
    {
        $this->asAdmin()->post('wali', $this->csrfField() + ['nama' => 'Wali Satu'])->assertRedirect();
        $first = $this->testDb->table('users')->where('role', 'wali')->orderBy('id', 'desc')->get(1)->getRowArray();
        $this->assertSame('wali', $first['username']);

        $this->resetServices();
        $this->mockSession();
        $this->asAdmin()->post('wali', $this->csrfField() + ['nama' => 'Wali Satu'])->assertRedirect();
        $second = $this->testDb->table('users')->where('role', 'wali')->orderBy('id', 'desc')->get(1)->getRowArray();
        $this->assertSame('wali2', $second['username']);
    }

    public function testJadwalCollisionRejected(): void
    {
        $this->asAdmin()->post('jadwal', $this->csrfField() + [
            'guru_id' => 1, 'pelajaran_id' => 1, 'kelas_id' => 1,
            'hari' => 'senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:00',
        ])->assertRedirect();
        $this->assertSame(1, $this->testDb->table('jadwal')->countAllResults());

        $this->resetServices();
        $this->mockSession();
        $this->asAdmin()->post('jadwal', $this->csrfField() + [
            'guru_id' => 1, 'pelajaran_id' => 1, 'kelas_id' => 1,
            'hari' => 'senin', 'jam_mulai' => '07:30', 'jam_selesai' => '08:30',
        ])->assertRedirect();

        $this->assertSame(1, $this->testDb->table('jadwal')->countAllResults());
        $this->assertStringContainsString('sudah punya jadwal', session()->get('errors')[0]);
    }

    public function testActivateTahunAjaran(): void
    {
        $this->asAdmin()->post('tahun-ajaran', $this->csrfField() + [
            'nama' => '2027/2028', 'semester' => 'ganjil',
        ])->assertRedirect();

        $baru = $this->testDb->table('tahun_ajaran')->where('nama', '2027/2028')->get()->getRowArray();
        $this->assertNotNull($baru);
        $this->assertSame(0, (int) $baru['aktif']);

        $this->resetServices();
        $this->mockSession();
        $this->asAdmin()->post('tahun-ajaran/' . $baru['id'] . '/aktifkan', $this->csrfField())->assertRedirect();

        $this->assertSame(1, (int) $this->testDb->table('tahun_ajaran')->where('id', $baru['id'])->get()->getRowArray()['aktif']);
        $this->assertSame(0, (int) $this->testDb->table('tahun_ajaran')->where('id', 1)->get()->getRowArray()['aktif']);
    }

    public function testPromotionMovesStudentsAndGraduates(): void
    {
        $this->asAdmin()->post('tahun-ajaran/kenaikan', $this->csrfField() + [
            'nama' => '2027/2028', 'semester' => 'ganjil', 'konfirmasi' => 'ya',
        ])->assertRedirect();

        // 7 -> 8, 8 -> 9, 9 lulus (nonaktif)
        $this->assertSame(2, (int) $this->testDb->table('siswa')->where('id', 1)->get()->getRowArray()['kelas_id']);
        $this->assertSame(3, (int) $this->testDb->table('siswa')->where('id', 2)->get()->getRowArray()['kelas_id']);
        $tiga = $this->testDb->table('siswa')->where('id', 3)->get()->getRowArray();
        $this->assertSame(0, (int) $tiga['aktif']);
        $this->assertSame(0, (int) $this->testDb->table('users')->where('id', $tiga['user_id'])->get()->getRowArray()['is_active']);

        $aktif = $this->testDb->table('tahun_ajaran')->where('aktif', 1)->get()->getRowArray();
        $this->assertSame('2027/2028', $aktif['nama']);
    }

    public function testUpdatePengaturan(): void
    {
        $this->asAdmin()->post('pengaturan', $this->csrfField() + [
            'setting' => ['poin_siswa_bertanya' => '6', 'nama_madrasah' => 'MTs Al-Asyari'],
        ])->assertRedirect();

        $this->assertSame('6', $this->testDb->table('pengaturan')->where('key', 'poin_siswa_bertanya')->get()->getRowArray()['value']);
        $this->assertSame('MTs Al-Asyari', $this->testDb->table('pengaturan')->where('key', 'nama_madrasah')->get()->getRowArray()['value']);
    }
}