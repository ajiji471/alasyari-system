<?php

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class MasterTest extends CIUnitTestCase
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

    public function testTamuKelasRedirect(): void
    {
        $this->get('kelas')->assertRedirectTo(site_url('login'));
    }

    public function testGuruBisaLihatSiswa(): void
    {
        $result = $this->asGuru()->get('siswa');
        $result->assertStatus(200);
        $result->assertSee('Ahmad Fauzi');
    }

    public function testGuruTidakBisaTambahSiswa(): void
    {
        $this->asGuru()->post('siswa', $this->csrfField() + ['nis' => '999', 'nama' => 'X'])->assertStatus(403);
    }

    public function testAdminTambahKelas(): void
    {
        $this->asAdmin()->post('kelas', $this->csrfField() + ['nama' => '10A', 'tingkat' => '10'])->assertRedirectTo(site_url('kelas'));

        $this->assertNotNull(model(\App\Models\KelasModel::class)->where('nama', '10A')->first());
    }

    public function testKelasNamaDuplikat(): void
    {
        $this->asAdmin()->post('kelas', $this->csrfField() + ['nama' => '7A', 'tingkat' => '7'])->assertRedirect();

        $this->assertContains('Nama kelas sudah dipakai.', session()->get('errors'));
    }

    public function testKelasTingkatInvalid(): void
    {
        $this->asAdmin()->post('kelas', $this->csrfField() + ['nama' => '13A', 'tingkat' => '99'])->assertRedirect();

        $this->assertContains('Tingkat harus antara 1 sampai 12.', session()->get('errors'));
    }

    public function testAdminEditKelas(): void
    {
        $this->asAdmin()->post('kelas/1', $this->csrfField() + ['nama' => '7B', 'tingkat' => '7'])->assertRedirectTo(site_url('kelas'));

        $this->assertSame('7B', model(\App\Models\KelasModel::class)->find(1)['nama']);
    }

    public function testHapusKelasBerisiSiswaGagal(): void
    {
        $this->asAdmin()->post('kelas/1/hapus', $this->csrfField())->assertRedirectTo(site_url('kelas'));

        $this->assertContains('Kelas tidak bisa dihapus karena masih memiliki siswa.', session()->get('errors'));
        $this->assertNotNull(model(\App\Models\KelasModel::class)->find(1));
    }

    public function testHapusKelasKosong(): void
    {
        $model = model(\App\Models\KelasModel::class);
        $id    = $model->insert(['nama' => '10A', 'tingkat' => 10]);

        $this->asAdmin()->post('kelas/' . $id . '/hapus', $this->csrfField())->assertRedirectTo(site_url('kelas'));

        $this->assertNull($model->find($id));
    }

    public function testAdminTambahMapel(): void
    {
        $this->asAdmin()->post('mapel', $this->csrfField() + ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial'])->assertRedirectTo(site_url('mapel'));

        $this->assertNotNull(model(\App\Models\MapelModel::class)->where('kode', 'IPS')->first());
    }

    public function testMapelKodeDuplikat(): void
    {
        $this->asAdmin()->post('mapel', $this->csrfField() + ['kode' => 'MAT', 'nama' => 'Duplikat'])->assertRedirect();

        $this->assertContains('Kode sudah dipakai.', session()->get('errors'));
    }

    public function testAdminTambahSiswa(): void
    {
        $this->asAdmin()->post('siswa', $this->csrfField() + [
            'nis' => '2024099', 'nama' => 'Siswa Baru', 'jenis_kelamin' => 'L',
            'kelas_id' => '1', 'tanggal_lahir' => '2011-05-01', 'alamat' => 'Jl. Baru',
        ])->assertRedirectTo(site_url('siswa'));

        $this->assertNotNull(model(\App\Models\SiswaModel::class)->where('nis', '2024099')->first());
    }

    public function testSiswaNisDuplikat(): void
    {
        $this->asAdmin()->post('siswa', $this->csrfField() + [
            'nis' => '2024001', 'nama' => 'Duplikat', 'jenis_kelamin' => 'L',
            'kelas_id' => '1', 'tanggal_lahir' => '2011-05-01',
        ])->assertRedirect();

        $this->assertContains('NIS sudah dipakai.', session()->get('errors'));
    }

    public function testSiswaKelasTidakAda(): void
    {
        $this->asAdmin()->post('siswa', $this->csrfField() + [
            'nis' => '2024098', 'nama' => 'X', 'jenis_kelamin' => 'L',
            'kelas_id' => '999', 'tanggal_lahir' => '2011-05-01',
        ])->assertRedirect();

        $this->assertContains('Kelas tidak ditemukan.', session()->get('errors'));
    }

    public function testSiswaTanggalInvalid(): void
    {
        $this->asAdmin()->post('siswa', $this->csrfField() + [
            'nis' => '2024097', 'nama' => 'X', 'jenis_kelamin' => 'L',
            'kelas_id' => '1', 'tanggal_lahir' => 'bukan-tanggal',
        ])->assertRedirect();

        $this->assertContains('Tanggal lahir tidak valid (format YYYY-MM-DD).', session()->get('errors'));
    }

    public function testFilterLikeNama(): void
    {
        $result = $this->asAdmin()->get('siswa?q=Ahmad');
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('Ahmad Rizki');
        $result->assertSee('2 siswa ditemukan.');
    }

    public function testFilterLikeNisOr(): void
    {
        $result = $this->asAdmin()->get('siswa?q=2024004');
        $result->assertSee('Budi Santoso');
        $result->assertSee('1 siswa ditemukan.');
    }

    public function testFilterNotLike(): void
    {
        $result = $this->asAdmin()->get('siswa?kecuali=Ahmad');
        $result->assertDontSee('Ahmad Fauzi');
        $result->assertSee('Budi Santoso');
        $result->assertSee('6 siswa ditemukan.');
    }

    public function testFilterInKelas(): void
    {
        $result = $this->asAdmin()->get('siswa?kelas[]=1');
        $result->assertSee('3 siswa ditemukan.');
        $result->assertSee('Siti Aminah');
        $result->assertDontSee('Budi Santoso');
    }

    public function testFilterBetweenTanggalLahir(): void
    {
        $result = $this->asAdmin()->get('siswa?lahir_dari=2010-01-01&lahir_sampai=2010-12-31');
        $result->assertSee('3 siswa ditemukan.');
        $result->assertSee('Budi Santoso');
        $result->assertDontSee('Ahmad Fauzi');
    }

    public function testFilterKombinasiAnd(): void
    {
        $result = $this->asAdmin()->get('siswa?q=Ahmad&kelas[]=1&kecuali=Rizki');
        $result->assertSee('Ahmad Fauzi');
        $result->assertSee('1 siswa ditemukan.');
    }

    public function testAdminEditSiswa(): void
    {
        $this->asAdmin()->post('siswa/1', $this->csrfField() + [
            'nis' => '2024001', 'nama' => 'Ahmad Fauzi Update', 'jenis_kelamin' => 'L',
            'kelas_id' => '2', 'tanggal_lahir' => '2011-03-15',
        ])->assertRedirectTo(site_url('siswa'));

        $row = model(\App\Models\SiswaModel::class)->find(1);
        $this->assertSame('Ahmad Fauzi Update', $row['nama']);
        $this->assertSame(2, (int) $row['kelas_id']);
    }

    public function testAdminHapusSiswa(): void
    {
        $this->asAdmin()->post('siswa/8/hapus', $this->csrfField())->assertRedirectTo(site_url('siswa'));

        $this->assertNull(model(\App\Models\SiswaModel::class)->find(8));
    }
}