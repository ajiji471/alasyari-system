<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class NilaiHarianTest extends CIUnitTestCase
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
        $sql = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql = preg_replace('/^--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $this->testDb->query($stmt);
        }
    }

    private function csrfField(): array
    {
        $security = config('Security');
        $token    = str_repeat('ef', 16);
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

    private function asGuru(int $guruId = 1, int $userId = 2): static
    {
        return $this->withSession([
            'user_id' => $userId, 'username' => $guruId === 1 ? 'guru1' : 'guru2',
            'nama' => $guruId === 1 ? 'Guru Satu' : 'Guru Dua',
            'role' => 'guru', 'guru_id' => $guruId,
        ]);
    }

    private function asWali(): static
    {
        return $this->withSession([
            'user_id' => 3, 'username' => 'wali1', 'nama' => 'Wali Satu',
            'role' => 'wali', 'wali_id' => 1,
        ]);
    }

    private function nextRequest(): void
    {
        $this->resetServices();
        $this->mockSession();
    }

    private function agenda(int $guruId = 1, int $kelasId = 1, string $tanggal = '2026-12-01', string $jam = '07:00:00', int $pelajaranId = 1): int
    {
        $this->testDb->table('agenda_kelas')->insert([
            'guru_id'         => $guruId,
            'kelas_id'        => $kelasId,
            'pelajaran_id'    => $pelajaranId,
            'tanggal'         => $tanggal,
            'jam_mulai'       => $jam,
            'materi_hari_ini' => 'Materi uji',
        ]);

        return (int) $this->testDb->insertID();
    }

    private function nilaiRow(int $agendaId, int $siswaId): ?array
    {
        return $this->testDb->table('nilai_harian')
            ->where(['agenda_id' => $agendaId, 'siswa_id' => $siswaId])
            ->get()->getRowArray();
    }

    public function testGuruStoresAndUpdatesNilai(): void
    {
        $id = $this->agenda();

        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai'   => [1 => '85,5', 4 => '80'],
            'catatan' => [1 => 'Pemahaman baik'],
        ])->assertRedirectTo(site_url('agenda/' . $id));

        $this->assertSame(2, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertSame('85.50', (string) $this->nilaiRow($id, 1)['nilai']);
        $this->assertSame('Pemahaman baik', $this->nilaiRow($id, 1)['catatan']);
        $this->assertStringContainsString('2 nilai disimpan', (string) session()->get('sukses'));

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai'   => [1 => '90'],
            'catatan' => [1 => ''],
        ])->assertRedirectTo(site_url('agenda/' . $id));

        $this->assertSame(2, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertSame('90.00', (string) $this->nilaiRow($id, 1)['nilai']);
        $this->assertNull($this->nilaiRow($id, 1)['catatan']);
    }

    public function testInvalidEntriesRejected(): void
    {
        $id = $this->agenda();

        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [1 => '101'],
        ])->assertRedirect();
        $this->assertSame(0, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertArrayHasKey(0, session()->get('errors'));

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [1 => '80.123'],
        ])->assertRedirect();
        $this->assertSame(0, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertArrayHasKey(0, session()->get('errors'));

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [2 => '75'],
        ])->assertRedirect();
        $this->assertSame(0, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertArrayHasKey(0, session()->get('errors'));

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [1 => ''],
        ])->assertRedirect();
        $this->assertSame(0, $this->testDb->table('nilai_harian')->countAllResults());
        $this->assertArrayHasKey(0, session()->get('errors'));
    }

    public function testAdminReadOnlyAndOtherGuruBlocked(): void
    {
        $id = $this->agenda();
        $this->testDb->table('nilai_harian')->insert([
            'agenda_id' => $id, 'siswa_id' => 1, 'nilai' => 88, 'catatan' => 'Awal',
        ]);

        $this->asGuru(2, 8)->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [1 => '99'],
        ])->assertStatus(403);
        $this->assertSame('88.00', (string) $this->nilaiRow($id, 1)['nilai']);

        $this->nextRequest();
        $this->asAdmin()->post('agenda/' . $id . '/nilai', $this->csrfField() + [
            'nilai' => [1 => '99'],
        ])->assertStatus(403);
        $this->assertSame('88.00', (string) $this->nilaiRow($id, 1)['nilai']);

        $this->nextRequest();
        $res = $this->asAdmin()->get('agenda/' . $id);
        $res->assertStatus(200);
        $this->assertStringContainsString('88,00', $res->getBody());
    }

    public function testStudentHistoryAveragesAndRoleGuard(): void
    {
        $a = $this->agenda(1, 1, '2026-12-01');
        $b = $this->agenda(1, 1, '2026-12-02');
        $this->testDb->table('nilai_harian')->insert(['agenda_id' => $a, 'siswa_id' => 1, 'nilai' => 80]);
        $this->testDb->table('nilai_harian')->insert(['agenda_id' => $b, 'siswa_id' => 1, 'nilai' => 90]);

        $res = $this->asAdmin()->get('nilai/siswa/1');
        $res->assertStatus(200);
        $body = $res->getBody();
        $this->assertStringContainsString('Murid Satu', $body);
        $this->assertStringContainsString('85,00', $body);
        $this->assertStringContainsString('Matematika', $body);

        $this->nextRequest();
        $this->asWali()->get('nilai/siswa/1')->assertStatus(403);

        $this->nextRequest();
        $this->asWali()->get('nilai/rekap')->assertStatus(403);
    }

    public function testRekapFilters(): void
    {
        $a = $this->agenda(1, 1, '2026-12-01');
        $b = $this->agenda(1, 2, '2026-12-01');
        $this->testDb->table('nilai_harian')->insert(['agenda_id' => $a, 'siswa_id' => 1, 'nilai' => 80]);
        $this->testDb->table('nilai_harian')->insert(['agenda_id' => $b, 'siswa_id' => 2, 'nilai' => 70]);

        $res = $this->asAdmin()->get('nilai/rekap');
        $res->assertStatus(200);
        $body = $res->getBody();
        $this->assertStringContainsString('Murid Satu', $body);
        $this->assertStringContainsString('Murid Dua', $body);
        $this->assertStringContainsString('75,00', $body);

        $this->nextRequest();
        $res = $this->asAdmin()->get('nilai/rekap?kelas_id=1');
        $res->assertStatus(200);
        $body = $res->getBody();
        $this->assertStringContainsString('Murid Satu', $body);
        $this->assertStringNotContainsString('Murid Dua', $body);
    }
}