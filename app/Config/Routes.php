<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Katalog::index');

$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->match(['get', 'post'], 'lupa-password', 'Auth::lupa');
$routes->match(['get', 'post'], 'reset-password/(:segment)', 'Auth::reset/$1');
$routes->get('logout', 'Auth::logout');

// Pelanggan
$routes->group('', ['filter' => 'auth:pelanggan'], function ($routes) {
    $routes->get('keranjang', 'Keranjang::index');
    $routes->get('keranjang/tambah/(:num)', 'Keranjang::tambah/$1');
    $routes->post('keranjang/ubah/(:num)', 'Keranjang::ubah/$1');
    $routes->post('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');
    $routes->get('keranjang/checkout', 'Keranjang::form');
    $routes->post('keranjang/checkout', 'Keranjang::checkout');
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
});

// Admin dan kasir
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth:admin,kasir']);
$routes->group('staff', ['filter' => 'auth:admin,kasir'], function ($routes) {
    $routes->get('pesanan', 'Staff\Pesanan::index');
    $routes->get('pesanan/(:num)', 'Staff\Pesanan::detail/$1');
    $routes->post('pesanan/selesai/(:num)', 'Staff\Pesanan::selesai/$1');
    $routes->post('pesanan/batal/(:num)', 'Staff\Pesanan::batal/$1');
});

// Admin
$routes->group('admin', ['filter' => 'auth:admin,kasir'], function ($routes) {
    $routes->get('produk', 'Admin\Produk::index');
    $routes->match(['get', 'post'], 'produk/tambah', 'Admin\Produk::tambah');
    $routes->match(['get', 'post'], 'produk/edit/(:num)', 'Admin\Produk::edit/$1');
    $routes->post('produk/hapus/(:num)', 'Admin\Produk::hapus/$1');
    $routes->post('produk/stok/(:num)', 'Admin\Produk::tambahStok/$1');

    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->post('kategori/tambah', 'Admin\Kategori::tambah');
    $routes->post('kategori/ubah/(:num)', 'Admin\Kategori::ubah/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\Kategori::hapus/$1');
});