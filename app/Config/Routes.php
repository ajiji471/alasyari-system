<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);

// Master data: admin CRUD penuh, guru hanya lihat siswa.
$routes->group('', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('kelas', 'Kelas::index');
    $routes->get('kelas/baru', 'Kelas::create');
    $routes->post('kelas', 'Kelas::store');
    $routes->get('kelas/(:num)/edit', 'Kelas::edit/$1');
    $routes->post('kelas/(:num)', 'Kelas::update/$1');
    $routes->post('kelas/(:num)/hapus', 'Kelas::delete/$1');

    $routes->get('mapel', 'Mapel::index');
    $routes->get('mapel/baru', 'Mapel::create');
    $routes->post('mapel', 'Mapel::store');
    $routes->get('mapel/(:num)/edit', 'Mapel::edit/$1');
    $routes->post('mapel/(:num)', 'Mapel::update/$1');
    $routes->post('mapel/(:num)/hapus', 'Mapel::delete/$1');

    $routes->get('siswa/baru', 'Siswa::create');
    $routes->post('siswa', 'Siswa::store');
    $routes->get('siswa/(:num)/edit', 'Siswa::edit/$1');
    $routes->post('siswa/(:num)', 'Siswa::update/$1');
    $routes->post('siswa/(:num)/hapus', 'Siswa::delete/$1');
});

$routes->get('siswa', 'Siswa::index', ['filter' => 'auth']);

// Nilai: admin dan guru.
$routes->group('nilai', ['filter' => ['auth', 'role:guru,admin']], static function ($routes) {
    $routes->get('/', 'Nilai::index');
    $routes->get('baru', 'Nilai::create');
    $routes->post('/', 'Nilai::store');
    $routes->get('(:num)/edit', 'Nilai::edit/$1');
    $routes->post('(:num)', 'Nilai::update/$1');
    $routes->post('(:num)/hapus', 'Nilai::delete/$1');
});

// Absensi: admin dan guru; hapus hanya admin.
$routes->group('absensi', ['filter' => ['auth', 'role:guru,admin']], static function ($routes) {
    $routes->get('/', 'Absensi::index');
    $routes->get('baru', 'Absensi::create');
    $routes->post('/', 'Absensi::store');
});
$routes->post('absensi/(:num)/hapus', 'Absensi::delete/$1', ['filter' => ['auth', 'role:admin']]);

// Rekap: baca VIEW agregat.
$routes->get('rekap', 'Rekap::index', ['filter' => ['auth', 'role:guru,admin']]);