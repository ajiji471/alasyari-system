<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class AgendaPoinTest extends CIUnitTestCase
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
        $sql          = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql          = preg_replace('/^--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $this->testDb->query($stmt);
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

    private function nextRequest(): void
    {
        $this->resetServices();
        $this->mockSession();
    }

    private function agenda(int $guruId = 1, int $kelasId = 1): int
    {
        $this->testDb->table('agenda_kelas')->insert([
            'guru_id'      => $guruId,
            'kelas_id'     => $kelasId,
            'pelajaran_id' => 1,
            'tanggal'      => '2026-12-01',
            'jam_mulai'    => '07:00:00',
            'materi_hari_ini' => 'Materi uji',
        ]);

        return (int) $this->testDb->insertID();
    }

    private function pointRows(int $agendaId, string $targetType, int $targetId, string $jenis, int $canceled = 0): array
    {
        return $this->testDb->table('point_log')->where([
            'agenda_id' => $agendaId, 'target_type' => $targetType,
            'target_id' => $targetId, 'jenis' => $jenis, 'dibatalkan' => $canceled,
        ])->get()->getResultArray();
    }

    public function testCreateAgendaRecordsGuruPointOnce(): void
    {
        $this->asGuru()->post('agenda', $this->csrfField() + [
            'kelas_id' => 1, 'pelajaran_id' => 1, 'tanggal' => '2026-12-01',
            'jam_mulai' => '08:00', 'materi_hari_ini' => 'Pecahan senilai',
        ])->assertRedirect();

        $agenda = $this->testDb->table('agenda_kelas')->get()->getRowArray();
        $this->assertNotNull($agenda);
        $this->assertSame(1, $this->testDb->table('point_log')
            ->where(['agenda_id' => $agenda['id'], 'jenis' => 'guru_hadir', 'dibatalkan' => 0])->countAllResults());
        $this->assertSame(5, (int) $this->testDb->table('point_log')->where('jenis', 'guru_hadir')->get()->getRowArray()['nilai']);

        $this->nextRequest();
        $this->asGuru()->post('agenda', $this->csrfField() + [
            'kelas_id' => 1, 'pelajaran_id' => 1, 'tanggal' => '2026-12-01',
            'jam_mulai' => '08:00', 'materi_hari_ini' => 'Duplikat',
        ])->assertRedirect();

        $this->assertSame(1, $this->testDb->table('agenda_kelas')->countAllResults());
        $this->assertSame(1, $this->testDb->table('point_log')->where('jenis', 'guru_hadir')->countAllResults());
        $this->assertArrayHasKey(0, session()->get('errors'));
    }

    public function testAdminSeesAgendaOtherGuruBlocked(): void
    {
        $id = $this->agenda(1);

        $this->asAdmin()->get('agenda/' . $id)->assertStatus(200);

        $this->nextRequest();
        $this->asGuru(2, 8)->get('agenda/' . $id)->assertStatus(403);

        $this->nextRequest();
        $this->withSession(['user_id' => 3, 'role' => 'wali', 'nama' => 'Wali Satu'])->get('agenda')->assertStatus(403);
    }

    public function testAttendanceBolosThenHadirSyncsPoints(): void
    {
        $id = $this->agenda();

        $this->asGuru()->post('agenda/' . $id . '/absensi', $this->csrfField() + [
            'status' => [1 => 'bolos', 4 => 'hadir'],
        ])->assertRedirect();

        $this->assertSame('bolos', $this->testDb->table('absensi_siswa')->where(['agenda_id' => $id, 'siswa_id' => 1])->get()->getRowArray()['status']);
        $this->assertCount(1, $this->pointRows($id, 'siswa', 1, 'siswa_bolos'));
        $this->assertSame(-5, (int) $this->pointRows($id, 'siswa', 1, 'siswa_bolos')[0]['nilai']);
        $this->assertCount(1, $this->pointRows($id, 'siswa', 4, 'siswa_hadir'));
        $this->assertSame(3, (int) $this->pointRows($id, 'siswa', 4, 'siswa_hadir')[0]['nilai']);

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/absensi', $this->csrfField() + [
            'status' => [1 => 'hadir', 4 => 'hadir'],
        ])->assertRedirect();

        $this->assertSame('hadir', $this->testDb->table('absensi_siswa')->where(['agenda_id' => $id, 'siswa_id' => 1])->get()->getRowArray()['status']);
        $this->assertCount(0, $this->pointRows($id, 'siswa', 1, 'siswa_bolos'));
        $this->assertCount(1, $this->pointRows($id, 'siswa', 1, 'siswa_bolos', 1));
        $this->assertCount(1, $this->pointRows($id, 'siswa', 1, 'siswa_hadir'));
        $this->assertCount(1, $this->pointRows($id, 'siswa', 4, 'siswa_hadir'));

        $this->nextRequest();
        $this->asGuru()->post('agenda/' . $id . '/absensi', $this->csrfField() + [
            'status' => [1 => 'hadir', 4 => 'hadir'],
        ])->assertRedirect();

        $this->assertCount(1, $this->pointRows($id, 'siswa', 4, 'siswa_hadir'));
    }

    public function testManualPointAndPeduliLimit(): void
    {
        $id = $this->agenda();

        for ($i = 0; $i < 4; $i++) {
            if ($i > 0) {
                $this->nextRequest();
            }
            $this->asGuru()->post('agenda/' . $id . '/poin', $this->csrfField() + [
                'siswa_id' => 1, 'jenis' => 'siswa_bertanya',
            ])->assertRedirect();
        }

        $this->assertCount(4, $this->pointRows($id, 'siswa', 1, 'siswa_bertanya'));
        $this->assertCount(3, $this->pointRows($id, 'guru', 1, 'guru_peduli'));
        $this->assertSame(5, (int) $this->pointRows($id, 'guru', 1, 'guru_peduli')[0]['nilai']);
        $this->assertNotNull($this->pointRows($id, 'guru', 1, 'guru_peduli')[0]['ref_point_id']);
    }

    public function testAdminCancelCascadesToDerivedPoint(): void
    {
        $id = $this->agenda();

        $this->asGuru()->post('agenda/' . $id . '/poin', $this->csrfField() + [
            'siswa_id' => 1, 'jenis' => 'siswa_bertanya',
        ])->assertRedirect();

        $studentPoint = $this->pointRows($id, 'siswa', 1, 'siswa_bertanya')[0];
        $guruPoint    = $this->pointRows($id, 'guru', 1, 'guru_peduli')[0];

        $this->nextRequest();
        $this->asAdmin()->post('poin/' . $studentPoint['id'] . '/batal', $this->csrfField())->assertRedirect();

        $this->assertCount(0, $this->pointRows($id, 'siswa', 1, 'siswa_bertanya'));
        $this->assertCount(0, $this->pointRows($id, 'guru', 1, 'guru_peduli'));
        $this->assertSame(1, (int) $this->testDb->table('point_log')->where('id', $studentPoint['id'])->get()->getRowArray()['dibatalkan']);
        $this->assertSame(1, (int) $this->testDb->table('point_log')->where('id', $guruPoint['id'])->get()->getRowArray()['dibatalkan']);
        $this->assertSame('Poin induk dibatalkan', $this->testDb->table('point_log')->where('id', $guruPoint['id'])->get()->getRowArray()['alasan_batal']);
    }

    public function testGuruCannotPointOtherTeachersAgenda(): void
    {
        $id = $this->agenda(2);

        $this->asGuru()->post('agenda/' . $id . '/poin', $this->csrfField() + [
            'siswa_id' => 1, 'jenis' => 'siswa_bertanya',
        ])->assertStatus(403);

        $this->assertSame(0, $this->testDb->table('point_log')->where(['agenda_id' => $id, 'jenis' => 'siswa_bertanya'])->countAllResults());
    }
}