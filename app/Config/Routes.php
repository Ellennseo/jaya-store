<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman 404 memakai tampilan toko (tombol ke katalog, cari, tanya toko)
$routes->set404Override('App\Controllers\Halaman::tidakDitemukan');

$routes->get('/', 'Katalog::index');
$routes->get('produk/(:num)', 'Katalog::produk/$1');
$routes->get('pengaturan', 'Halaman::pengaturan');

$routes->match(['GET', 'POST'], 'login', 'Auth::login');
$routes->match(['GET', 'POST'], 'register', 'Auth::register');
$routes->match(['GET', 'POST'], 'lupa-password', 'Auth::lupa');
$routes->get('lupa-password/terkirim', 'Auth::terkirim');
$routes->post('lupa-password/kirim-ulang', 'Auth::kirimUlang');
$routes->match(['GET', 'POST'], 'reset-password/(:segment)', 'Auth::reset/$1');
$routes->get('logout', 'Auth::logout');

// Akun: semua peran yang sudah masuk
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('akun', 'Akun::index');
    $routes->post('akun/profil', 'Akun::profil');
    $routes->match(['GET', 'POST'], 'akun/password', 'Akun::password');
    $routes->post('akun/notifikasi', 'Akun::notifikasi');
});

$routes->group('', ['filter' => 'auth:pelanggan'], static function ($routes) {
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
    $routes->get('pesanan/status', 'Pesanan::status');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->get('pesanan/berhasil/(:num)', 'Pesanan::berhasil/$1');
    $routes->get('pesanan/nota/(:num)', 'Pesanan::nota/$1');
    $routes->post('pesanan/batal/(:num)', 'Pesanan::batal/$1');

    $routes->post('akun/alamat', 'Akun::alamatTambah');
    $routes->post('akun/alamat/(:num)', 'Akun::alamatUbah/$1');
    $routes->post('akun/alamat/utama/(:num)', 'Akun::alamatUtama/$1');
    $routes->post('akun/alamat/hapus/(:num)', 'Akun::alamatHapus/$1');
});

$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth:admin,kasir,pemilik']);

// Laporan penjualan: khusus pemilik toko
$routes->get('laporan', 'Laporan::index', ['filter' => 'auth:pemilik']);

// Pembaruan otomatis Dashboard, Stok Barang, dan Laporan (dicek browser secara berkala)
$routes->get('segar/(:segment)', 'Segar::cek/$1', ['filter' => 'auth:admin,kasir,pemilik']);

// Stok barang: kasir dan pemilik bisa menambah stok (admin juga, lewat halaman Produk)
$routes->group('stok', ['filter' => 'auth:admin,kasir,pemilik'], static function ($routes) {
    $routes->get('/', 'Stok::index');
    $routes->post('tambah/(:num)', 'Stok::tambah/$1');
});

$routes->group('staff', ['filter' => 'auth:admin,kasir'], static function ($routes) {
    $routes->get('pesanan', 'Staff\Pesanan::index');
    $routes->get('pesanan/cek', 'Staff\Pesanan::cek');
    $routes->get('pesanan/(:num)', 'Staff\Pesanan::detail/$1');
    $routes->get('pesanan/nota/(:num)', 'Staff\Pesanan::nota/$1');
    $routes->post('pesanan/proses/(:num)', 'Staff\Pesanan::proses/$1');
    $routes->post('pesanan/siap/(:num)', 'Staff\Pesanan::siap/$1');
    $routes->post('pesanan/selesai/(:num)', 'Staff\Pesanan::selesai/$1');
    $routes->post('pesanan/batal/(:num)', 'Staff\Pesanan::batal/$1');
});

// Scan nota: khusus kasir
$routes->group('staff', ['filter' => 'auth:kasir'], static function ($routes) {
    $routes->get('scan', 'Staff\Pesanan::scan');
    $routes->get('scan/cari', 'Staff\Pesanan::cari');
    $routes->get('scan/buka', 'Staff\Pesanan::buka');
});

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('produk', 'Admin\Produk::index');
    $routes->match(['GET', 'POST'], 'produk/tambah', 'Admin\Produk::tambah');
    $routes->match(['GET', 'POST'], 'produk/edit/(:num)', 'Admin\Produk::edit/$1');
    $routes->post('produk/hapus/(:num)', 'Admin\Produk::hapus/$1');
    $routes->post('produk/tampilkan/(:num)', 'Admin\Produk::tampilkan/$1');
    $routes->post('produk/stok/(:num)', 'Admin\Produk::tambahStok/$1');

    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->post('kategori/tambah', 'Admin\Kategori::tambah');
    $routes->post('kategori/ubah/(:num)', 'Admin\Kategori::ubah/$1');
    $routes->post('kategori/hapus/(:num)', 'Admin\Kategori::hapus/$1');

    $routes->get('toko', 'Admin\Toko::index');
    $routes->post('toko', 'Admin\Toko::simpan');
    $routes->get('toko/kasir', 'Admin\Toko::kasir');
    $routes->get('toko/whatsapp', 'Admin\Toko::whatsapp');
    $routes->post('toko/kasir/tambah', 'Admin\Toko::kasirTambah');
    $routes->post('toko/kasir/ubah/(:num)', 'Admin\Toko::kasirUbah/$1');
    $routes->post('toko/kasir/reset/(:num)', 'Admin\Toko::kasirReset/$1');
    $routes->post('toko/kasir/aktif/(:num)', 'Admin\Toko::kasirAktif/$1');
});