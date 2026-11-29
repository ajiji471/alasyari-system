<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class QrAbsensiTest extends CIUnitTestCase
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
        $sql          = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql          = preg_replace('/^--.*$/m', '', $sql);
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

    private function asGuru(): static
    {
        return $this->withSession([
            'user_id' => 2, 'username' => 'guru1', 'nama' => 'Guru Satu',
            'role' => 'guru', 'guru_id' => 1,
        ]);
    }

    private function makeToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->testDb->table('qr_token')->insert([
            'tanggal'    => date('Y-m-d'),
            'token'      => $token,
            'created_by' => 1,
        ]);

        return $token;
    }

    public function testAdminQrPageCreatesTodayToken(): void
    {
        $result = $this->asAdmin()->get('qr-absensi');
        $result->assertStatus(200);

        $row = $this->testDb->table('qr_token')->where('tanggal', date('Y-m-d'))->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertSame(64, strlen($row['token']));
        $this->assertStringContainsString($row['token'], $result->getBody());
    }

    public function testQrStatusReturnsJson(): void
    {
        $result = $this->asAdmin()->get('qr-absensi/status');
        $result->assertStatus(200);
        $data = json_decode($result->getJSON(), true);

        $this->assertSame(64, strlen($data['token']));
        $this->assertArrayHasKey('guru', $data);
        $this->assertGreaterThanOrEqual(1, $data['total']);
    }

    public function testRoleGuards(): void
    {
        $this->asGuru()->get('qr-absensi')->assertStatus(403);

        $this->resetServices();
        $this->mockSession();
        $this->asAdmin()->get('scan-absensi')->assertStatus(403);

        $this->resetServices();
        $this->mockSession();
        $this->withSession(['user_id' => 3, 'role' => 'wali', 'nama' => 'Wali Satu'])->get('absensi-guru')->assertStatus(403);

        $this->resetServices();
        $this->mockSession();
        $this->withSession(['user_id' => 4, 'role' => 'murid', 'nama' => 'Murid Satu'])
            ->post('scan-absensi', $this->csrfField() + ['token' => 'apa-saja'])->assertStatus(403);
    }

    public function testScanRecordsAttendance(): void
    {
        $token = $this->makeToken();

        $this->asGuru()->post('scan-absensi', $this->csrfField() + ['token' => $token])->assertRedirect();

        $row = $this->testDb->table('absensi_guru_harian')
            ->where(['guru_id' => 1, 'tanggal' => date('Y-m-d')])->get()->getRowArray();
        $this->assertNotNull($row);
        $this->assertNotSame('', $row['jam_scan']);
        $this->assertSame(1, $this->testDb->table('activity_log')->where('aksi', 'absen')->countAllResults());
        $this->assertStringContainsString('Absensi tercatat', (string) session()->get('sukses'));
    }

    public function testSecondScanSameDayRejected(): void
    {
        $this->makeToken();
        $this->testDb->table('absensi_guru_harian')->insert([
            'guru_id' => 1, 'tanggal' => date('Y-m-d'), 'jam_scan' => '06:45:00',
        ]);

        $token = $this->testDb->table('qr_token')->where('tanggal', date('Y-m-d'))->get()->getRowArray()['token'];
        $this->asGuru()->post('scan-absensi', $this->csrfField() + ['token' => $token])->assertRedirect();

        $this->assertStringContainsString('sudah absen', (string) session()->get('errors')[0]);
        $this->assertSame(1, $this->testDb->table('absensi_guru_harian')->countAllResults());
    }

    public function testWrongTokenRejected(): void
    {
        $this->makeToken();

        $this->asGuru()->post('scan-absensi', $this->csrfField() + ['token' => str_repeat('0', 64)])->assertRedirect();

        $this->assertSame(0, $this->testDb->table('absensi_guru_harian')->countAllResults());
        $this->assertStringContainsString('tidak dikenali', (string) session()->get('errors')[0]);
    }

    public function testGuruSeesOwnHistoryAndAdminSeesAll(): void
    {
        $this->testDb->table('absensi_guru_harian')->insert([
            'guru_id' => 1, 'tanggal' => date('Y-m-d'), 'jam_scan' => '07:05:00',
        ]);

        $guru = $this->asGuru()->get('absensi-guru');
        $guru->assertStatus(200);
        $this->assertStringContainsString('07:05', $guru->getBody());

        $this->resetServices();
        $this->mockSession();
        $admin = $this->asAdmin()->get('absensi-guru');
        $admin->assertStatus(200);
        $this->assertStringContainsString('Guru Satu', $admin->getBody());
    }

    public function testTimezoneIsJakarta(): void
    {
        $this->assertSame('Asia/Jakarta', config('App')->appTimezone);
    }
}