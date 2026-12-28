<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Dashboard admin, kasir, dan pemilik (Dashboard::index).
 * Data: $penjualanHariIni, $pesananBaru, $jumlahProduk, $stokTipis.
 */
$peran = session()->get('role');

// Menu sesuai peran: [alamat, tulisan, ikon, warna kotak]
$menu = [];
if (in_array($peran, ['admin', 'kasir'], true)) {
    $menu[] = ['staff/pesanan', 'Pesanan Masuk', 'bi-list-ul', 'tile-0'];
    $menu[] = ['staff/scan', 'Scan Nota', 'bi-qr-code-scan', 'tile-5'];
}
if ($peran === 'admin') {
    $menu[] = ['admin/produk', 'Kelola Produk & Stok', 'bi-box-seam', 'tile-1'];
    $menu[] = ['admin/kategori', 'Kelola Kategori', 'bi-tag', 'tile-4'];
}
if (in_array($peran, ['admin', 'pemilik'], true)) {
    $menu[] = ['laporan', 'Laporan Penjualan', 'bi-bar-chart', 'tile-3'];
}
$menu[] = ['/', 'Lihat Katalog', 'bi-bag', 'tile-2'];
?>

<h1 class="judul-hal">Dashboard</h1>
<p class="sub-hal mb-4">Selamat datang, <?= esc(session()->get('nama')) ?>.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card stat h-100">
        <div class="stat-label">Penjualan hari ini</div>
        <div class="stat-angka">Rp <?= number_format((float) ($penjualanHariIni ?? 0), 0, ',', '.') ?></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card stat h-100">
        <div class="stat-label">Pesanan baru</div>
        <div class="stat-angka baru"><?= (int) ($pesananBaru ?? 0) ?></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card stat h-100">
        <div class="stat-label">Jumlah produk</div>
        <div class="stat-angka"><?= (int) ($jumlahProduk ?? 0) ?></div>
    </div></div>
    <div class="col-6 col-lg-3"><div class="card stat h-100">
        <div class="stat-label">Perlu restok (stok &le; <?= (int) config('Toko')->batasStokMenipis ?>)</div>
        <div class="stat-angka awas"><?= (int) ($stokTipis ?? 0) ?></div>
    </div></div>
</div>

<h2 class="h6 text-muted mb-2">Menu</h2>
<div class="row g-3">
    <?php foreach ($menu as [$alamatMenu, $teks, $ikonMenu, $warna]): ?>
        <div class="col-6 col-lg-3">
            <a href="<?= site_url($alamatMenu) ?>" class="card menu-kartu">
                <span class="tile <?= $warna ?>"><i class="bi <?= $ikonMenu ?>"></i></span>
                <span><?= esc($teks) ?></span>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>