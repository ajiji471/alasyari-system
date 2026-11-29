<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected $setUpMethods = [
        'resetFactories',
        'resetServices',
        'mockCache',
        'mockEmail',
        'mockSession',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $conn = \Config\Database::connect();
        $sql  = file_get_contents(ROOTPATH . 'tests/_support/fixture.sql');
        $sql  = preg_replace('/^--.*$/m', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            $conn->query($stmt);
        }
    }

    private function csrfField(): array
    {
        $security = config('Security');
        $token    = str_repeat('ab', 16);
        service('superglobals')->setCookie($security->cookieName, $token);

        return [$security->tokenName => $token];
    }

    public function testGuestRedirectedToLogin(): void
    {
        $this->get('/')->assertRedirectTo(site_url('login'));
    }

    public function testLoginFormDisplayed(): void
    {
        $result = $this->get('login');
        $result->assertStatus(200);
        $result->assertSee('Masuk');
    }

    public function testLoginValidationErrors(): void
    {
        $this->post('login', $this->csrfField())->assertRedirect();

        $errors = session()->get('errors');
        $this->assertIsArray($errors);
        $this->assertContains('Username wajib diisi.', $errors);
        $this->assertContains('Password wajib diisi.', $errors);
    }

    public function testLoginShortPasswordNotBlocked(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'admin',
            'password' => 'abc',
        ])->assertRedirect();

        $errors = session()->get('errors');
        $this->assertSame('Username atau password salah.', $errors['login']);
        $this->assertNotContains('Password minimal 6 karakter.', $errors);
    }

    public function testLoginWrongPassword(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'admin',
            'password' => 'salahpassword',
        ])->assertRedirect();

        $this->assertSame('Username atau password salah.', session()->get('errors')['login']);
        $this->assertNull(session()->get('user_id'));
    }

    public function testLoginUnknownUser(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'hantu',
            'password' => 'apapun123',
        ])->assertRedirect();

        $this->assertSame('Username atau password salah.', session()->get('errors')['login']);
    }

    public function testInactiveUserRejected(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'nonaktif',
            'password' => 'guru123',
        ])->assertRedirect();

        $this->assertSame('Username atau password salah.', session()->get('errors')['login']);
        $this->assertNull(session()->get('user_id'));
    }

    public function testLoginSuccessAdmin(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirectTo(site_url('/'));

        $this->assertSame(1, session()->get('user_id'));
        $this->assertSame('admin', session()->get('role'));
        $this->assertSame(1, session()->get('is_super_admin'));

        $home = $this->withSession($_SESSION)->get('/');
        $home->assertStatus(200);
        $home->assertSee('Administrator');
    }

    public function testLoginSuccessGuru(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'guru1',
            'password' => 'guru123',
        ])->assertRedirectTo(site_url('/'));

        $this->assertSame('guru', session()->get('role'));
        $this->assertSame(1, session()->get('guru_id'));

        $home = $this->withSession($_SESSION)->get('/');
        $home->assertStatus(200);
        $home->assertSee('Guru Satu');
    }

    public function testLoginSuccessWali(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'wali1',
            'password' => 'wali123',
        ])->assertRedirectTo(site_url('/'));

        $this->assertSame('wali', session()->get('role'));

        $home = $this->withSession($_SESSION)->get('/');
        $home->assertStatus(200);
        $home->assertSee('Anak saya');
        $home->assertSee('Murid Satu');
    }

    public function testLoginSuccessMurid(): void
    {
        $this->post('login', $this->csrfField() + [
            'username' => 'murid1',
            'password' => 'murid123',
        ])->assertRedirectTo(site_url('/'));

        $this->assertSame('murid', session()->get('role'));
        $this->assertSame(1, session()->get('siswa_id'));

        $home = $this->withSession($_SESSION)->get('/');
        $home->assertStatus(200);
        $home->assertSee('Data saya');
        $home->assertSee('Murid Satu');
    }

    public function testLogoutDestroySession(): void
    {
        $this->withSession([
            'user_id'  => 1,
            'username' => 'admin',
            'nama'     => 'Administrator',
            'role'     => 'admin',
        ])->post('logout', $this->csrfField())->assertRedirectTo(site_url('login'));

        $this->assertNull(session()->get('user_id'));
        $this->withSession($_SESSION)->get('/')->assertRedirectTo(site_url('login'));
    }

    public function testRoleGuardRejectsGuru(): void
    {
        $this->withRoutes([
            ['get', 'admin-only', 'Dashboard::index', ['filter' => ['auth', 'role:admin']]],
        ]);

        $this->withSession(['user_id' => 2, 'role' => 'guru', 'nama' => 'Guru Satu'])
            ->get('admin-only')->assertStatus(403);
    }

    public function testRoleGuardAllowsAdmin(): void
    {
        $this->withRoutes([
            ['get', 'admin-only', 'Dashboard::index', ['filter' => ['auth', 'role:admin']]],
        ]);

        $this->withSession(['user_id' => 1, 'role' => 'admin', 'nama' => 'Administrator'])
            ->get('admin-only')->assertStatus(200);
    }
}