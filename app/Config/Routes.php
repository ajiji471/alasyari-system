<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);

$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('users', 'Users::index');
    $routes->get('users/baru', 'Users::create');
    $routes->post('users', 'Users::store');
    $routes->get('users/(:num)/edit', 'Users::edit/$1');
    $routes->post('users/(:num)', 'Users::update/$1');
    $routes->post('users/(:num)/reset', 'Users::reset/$1');
    $routes->post('users/(:num)/toggle', 'Users::toggle/$1');

    $routes->get('guru', 'Guru::index');
    $routes->get('guru/baru', 'Guru::create');
    $routes->post('guru', 'Guru::store');
    $routes->get('guru/(:num)/edit', 'Guru::edit/$1');
    $routes->post('guru/(:num)', 'Guru::update/$1');
    $routes->post('guru/(:num)/toggle', 'Guru::toggle/$1');

    $routes->get('siswa', 'Siswa::index');
    $routes->get('siswa/baru', 'Siswa::create');
    $routes->post('siswa', 'Siswa::store');
    $routes->get('siswa/(:num)/edit', 'Siswa::edit/$1');
    $routes->post('siswa/(:num)', 'Siswa::update/$1');
    $routes->post('siswa/(:num)/toggle', 'Siswa::toggle/$1');

    $routes->get('wali', 'WaliAdmin::index');
    $routes->get('wali/baru', 'WaliAdmin::create');
    $routes->post('wali', 'WaliAdmin::store');
    $routes->get('wali/(:num)', 'WaliAdmin::show/$1');
    $routes->post('wali/(:num)/anak', 'WaliAdmin::attach/$1');
    $routes->post('wali/(:num)/anak/(:num)/lepas', 'WaliAdmin::detach/$1/$2');
    $routes->post('wali/(:num)/toggle', 'WaliAdmin::toggle/$1');

    $routes->get('kelas', 'KelasAdmin::index');

    $routes->get('pelajaran', 'Pelajaran::index');
    $routes->get('pelajaran/baru', 'Pelajaran::create');
    $routes->post('pelajaran', 'Pelajaran::store');
    $routes->get('pelajaran/(:num)/edit', 'Pelajaran::edit/$1');
    $routes->post('pelajaran/(:num)', 'Pelajaran::update/$1');

    $routes->get('jadwal', 'Jadwal::index');
    $routes->get('jadwal/baru', 'Jadwal::create');
    $routes->post('jadwal', 'Jadwal::store');
    $routes->get('jadwal/(:num)/edit', 'Jadwal::edit/$1');
    $routes->post('jadwal/(:num)', 'Jadwal::update/$1');
    $routes->post('jadwal/(:num)/hapus', 'Jadwal::delete/$1');

    $routes->get('tahun-ajaran', 'TahunAjaran::index');
    $routes->post('tahun-ajaran', 'TahunAjaran::store');
    $routes->post('tahun-ajaran/(:num)/aktifkan', 'TahunAjaran::activate/$1');
    $routes->get('tahun-ajaran/kenaikan', 'TahunAjaran::promotion');
    $routes->post('tahun-ajaran/kenaikan', 'TahunAjaran::promote');

    $routes->get('pengaturan', 'Pengaturan::index');
    $routes->post('pengaturan', 'Pengaturan::update');

    $routes->get('qr-absensi', 'QrAbsensi::index');
    $routes->get('qr-absensi/status', 'QrAbsensi::status');
});

$routes->group('', ['filter' => ['auth', 'role:admin,guru']], static function ($routes) {
    $routes->get('absensi-guru', 'AbsensiGuru::riwayat');
    $routes->get('agenda', 'Agenda::index');
    $routes->get('agenda/(:num)', 'Agenda::show/$1');
    $routes->post('poin/(:num)/batal', 'Poin::batalkan/$1');
    $routes->get('nilai/rekap', 'NilaiHarian::rekap');
    $routes->get('nilai/siswa/(:num)', 'NilaiHarian::siswa/$1');
});

$routes->group('', ['filter' => ['auth', 'role:guru']], static function ($routes) {
    $routes->get('scan-absensi', 'AbsensiGuru::scan');
    $routes->post('scan-absensi', 'AbsensiGuru::submitScan');
    $routes->get('agenda/baru', 'Agenda::create');
    $routes->post('agenda', 'Agenda::store');
    $routes->post('agenda/(:num)', 'Agenda::update/$1');
    $routes->post('agenda/(:num)/absensi', 'Agenda::simpanAbsensi/$1');
    $routes->post('agenda/(:num)/poin', 'Poin::simpan/$1');
    $routes->post('agenda/(:num)/nilai', 'NilaiHarian::simpan/$1');
});