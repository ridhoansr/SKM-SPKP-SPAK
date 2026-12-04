<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Auth');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false);

$routes->get('/', 'Auth::index');
$routes->get('masuk', 'Auth::index');
$routes->post('masuk', 'Auth::prosesMasuk');
$routes->post('keluar', 'Auth::keluar', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('beranda', 'Beranda::index');
    $routes->get('status-sistem', 'Beranda::statusSistem');
});
