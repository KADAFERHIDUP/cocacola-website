<?php

use App\Filters\AdminAuth;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama = frontend (folder frontend/ disalin ke public/ oleh installer)
$routes->get('/', 'Home::index');

// ---------- API JSON untuk frontend ----------
$routes->group('api', ['namespace' => 'App\Controllers\Api', 'filter' => 'cors'], static function ($routes) {
    $routes->get('health', 'Health::index');
    $routes->get('rasa', 'Rasa::index');
    $routes->get('favorit', 'Favorit::index');
    $routes->get('kesan', 'Kesan::index');
    $routes->post('kesan', 'Kesan::create');
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));
});

// ---------- Login admin ----------
$routes->get('admin/login', 'Auth::login');
$routes->post('admin/login', 'Auth::attempt', ['filter' => 'csrf']);
$routes->post('admin/logout', 'Auth::logout', ['filter' => 'csrf']);

// ---------- Panel admin (wajib login; semua POST dicek token CSRF di filter AdminAuth) ----------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => AdminAuth::class], static function ($routes) {
    $routes->get('/', 'Dasbor::index');

    $routes->get('kesan', 'Kesan::index');
    $routes->get('kesan/csv', 'Kesan::csv');
    $routes->post('kesan/(:num)/tampil', 'Kesan::tampil/$1');
    $routes->post('kesan/(:num)/hapus', 'Kesan::hapus/$1');

    $routes->get('rasa', 'Rasa::index');
    $routes->get('rasa/(:num)/edit', 'Rasa::edit/$1');
    $routes->post('rasa/(:num)', 'Rasa::update/$1');
    $routes->post('rasa/(:num)/aktif', 'Rasa::aktif/$1');

    $routes->get('akun', 'Akun::index');
    $routes->post('akun', 'Akun::update');
});
