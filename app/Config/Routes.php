<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Frontend');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false);

// Halaman publik dan proses identitas responden.
$routes->get('/', 'Frontend::index');
$routes->get('survei', 'Frontend::index');
$routes->post('survei/identitas', 'Frontend::simpanIdentitas');
$routes->get('survei/isi/(:num)', 'SurveiPublik::isi/$1');
$routes->post('survei/simpan/(:num)', 'SurveiPublik::simpan/$1');
$routes->get('disclaimer/publik', 'Disclaimer::publik');

// Autentikasi berada pada halaman tersendiri.
$routes->get('masuk', 'Auth::index');
$routes->post('masuk', 'Auth::prosesMasuk');
$routes->post('keluar', 'Auth::keluar', ['filter' => 'auth']);

// Area internal hanya dapat diakses setelah autentikasi.
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('beranda', 'Beranda::index');
    $routes->get('status-sistem', 'Beranda::statusSistem');

    // Modul Kuesioner hanya untuk ADMIN.
    $routes->group('kuesioner', ['filter' => 'auth:ADMIN'], static function ($routes) {
        $routes->get('/', 'Kuesioner::index');
        $routes->get('(:segment)/data', 'Kuesioner::data/$1');
        $routes->get('(:segment)/komponen', 'Kuesioner::daftarKomponen/$1');
        $routes->post('(:segment)/komponen/simpan', 'Kuesioner::simpanKomponen/$1');
        $routes->post('(:segment)/komponen/status/(:num)', 'Kuesioner::statusKomponen/$1/$2');
        $routes->post('(:segment)/komponen/hapus/(:num)', 'Kuesioner::hapusKomponen/$1/$2');
        $routes->post('(:segment)/versi/buat', 'Kuesioner::buatVersi/$1');
        $routes->post('pertanyaan/simpan/(:num)', 'Kuesioner::simpanPertanyaan/$1');
        $routes->post('pertanyaan/hapus/(:num)', 'Kuesioner::hapusPertanyaan/$1');
        $routes->post('pertanyaan/urutkan/(:num)', 'Kuesioner::urutkan/$1');
        $routes->post('versi/terbitkan/(:num)', 'Kuesioner::terbitkan/$1');
        $routes->post('versi/batalkan-publikasi/(:num)', 'Kuesioner::batalkanPublikasi/$1');
        $routes->post('versi/hapus/(:num)', 'Kuesioner::hapusVersi/$1');
    });

    // Modul Master hanya untuk ADMIN.
    $routes->group('master', ['filter' => 'auth:ADMIN'], static function ($routes) {
        $routes->get('/', 'Master::index');
        $routes->get('jenis-survei/daftar', 'Master::daftarJenisSurvei');
        $routes->post('jenis-survei/status/(:num)', 'Master::ubahStatusJenisSurvei/$1');
        $routes->get('(:segment)/daftar', 'Master::daftar/$1');
        $routes->post('(:segment)/simpan', 'Master::simpan/$1');
        $routes->post('(:segment)/status/(:num)', 'Master::ubahStatus/$1/$2');
        $routes->post('(:segment)/hapus/(:num)', 'Master::hapus/$1/$2');
    });

    // Modul disclaimer hanya untuk ADMIN.
    $routes->group('disclaimer', ['filter' => 'auth:ADMIN'], static function ($routes) {
        $routes->get('/', 'Disclaimer::index');
        $routes->get('daftar', 'Disclaimer::daftar');
        $routes->post('simpan', 'Disclaimer::simpan');
        $routes->post('status/(:num)', 'Disclaimer::ubahStatus/$1');
    });

    // Modul administrasi pengguna hanya untuk ADMIN.
    $routes->group('pengguna', ['filter' => 'auth:ADMIN'], static function ($routes) {
        $routes->get('/', 'Pengguna::index');
        $routes->get('daftar', 'Pengguna::daftar');
        $routes->post('simpan', 'Pengguna::simpan');
        $routes->post('status/(:num)', 'Pengguna::ubahStatus/$1');
        $routes->post('hapus/(:num)', 'Pengguna::hapus/$1');
    });
});
