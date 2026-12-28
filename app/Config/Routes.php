<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Katalog::index');

$routes->match(['GET', 'POST'], 'login', 'Auth::login');
$routes->match(['GET', 'POST'], 'register', 'Auth::register');
$routes->match(['GET', 'POST'], 'lupa-password', 'Auth::lupa');
$routes->match(['GET', 'POST'], 'reset-password/(:segment)', 'Auth::reset/$1');
$routes->get('logout', 'Auth::logout');

// Pelanggan
$routes->group('', ['filter' => 'auth:pelanggan'], function ($routes) {
    $routes->get('keranjang', 'Keranjang::index');
    $routes->match(['GET', 'POST'], 'keranjang/tambah/(:num)', 'Keranjang::tambah/$1');
    $routes->match(['GET', 'POST'], 'keranjang/tambah-banyak', 'Keranjang::tambahBanyak');
    $routes->post('keranjang/ubah/(:num)', 'Keranjang::ubah/$1');
    $routes->post('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');
    $routes->post('keranjang/urungkan', 'Keranjang::urungkan');
    $routes->post('keranjang/kosongkan', 'Keranjang::kosongkan');
    $routes->get('keranjang/checkout', 'Keranjang::form');
    $routes->post('keranjang/checkout', 'Keranjang::checkout');
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->get('pesanan/nota/(:num)', 'Pesanan::nota/$1');
});

// Dashboard: admin, kasir, dan pemilik toko
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth:admin,kasir,pemilik']);

// Laporan penjualan: admin dan pemilik toko
$routes->get('laporan', 'Laporan::index', ['filter' => 'auth:admin,pemilik']);

// Admin dan kasir
$routes->group('staff', ['filter' => 'auth:admin,kasir'], function ($routes) {
    $routes->get('pesanan', 'Staff\Pesanan::index');
    $routes->get('pesanan/(:num)', 'Staff\Pesanan::detail/$1');
    $routes->get('pesanan/nota/(:num)', 'Staff\Pesanan::nota/$1');
    $routes->post('pesanan/proses/(:num)', 'Staff\Pesanan::proses/$1');
    $routes->post('pesanan/siap/(:num)', 'Staff\Pesanan::siap/$1');
    $routes->post('pesanan/selesai/(:num)', 'Staff\Pesanan::selesai/$1');
    $routes->post('pesanan/batal/(:num)', 'Staff\Pesanan::batal/$1');

    // Scan kode QR di nota atau di HP pelanggan
    $routes->get('scan', 'Staff\Pesanan::scan');
    $routes->get('scan/cari', 'Staff\Pesanan::cari');
    $routes->get('scan/buka', 'Staff\Pesanan::buka');
});

// Admin
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('produk', 'Admin\Produk::index');
    $routes->match(['GET', 'POST'], 'produk/tambah', 'Admin\Produk::tambah');
    $routes->match(['GET', 'POST'], 'produk/edit/(:num)', 'Admin\Produk::edit/$1');
    $routes->post('produk/hapus/(:num)', 'Admin\Produk::hapus/$1');
    $routes->post('produk/stok/(:num)', 'Admin\Produk::tambahStok/$1');

    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->post('kategori/tambah', 'Admin\Kategori::tambah');
    $routes->post('kategori/ubah/(:num)', 'Admin\Kategori::ubah/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\Kategori::hapus/$1');
});