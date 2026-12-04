<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Frontend');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false);

// Halaman publik untuk ringkasan hasil survei.
$routes->get('/', 'Frontend::index');

// Autentikasi berada pada halaman tersendiri.
$routes->get('masuk', 'Auth::index');
$routes->post('masuk', 'Auth::prosesMasuk');
$routes->post('keluar', 'Auth::keluar', ['filter' => 'auth']);

// Area internal hanya dapat diakses setelah autentikasi.
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('beranda', 'Beranda::index');
    $routes->get('status-sistem', 'Beranda::statusSistem');
});
