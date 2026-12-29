<?php
/**
 * Dashboard petugas.
 * @var int   $jumlahProduk
 * @var int   $stokTipis
 * @var int   $pesananBaru
 * @var int   $berjalan
 * @var int   $jumlahKategori
 * @var float $penjualanHariIni
 * @var int   $selesaiHariIni
 * @var int   $batas
 */
$role = (string) session()->get('role');
$nama = (string) session()->get('nama');
$menu = [
    'pesanan'  => ['receipt', 'Pesanan Masuk', $berjalan . ' pesanan berjalan', 'staff/pesanan'],
    'scan'     => ['scan', 'Scan Nota', 'Buka pesanan dari kode QR', 'staff/scan'],
    'produk'   => ['box', 'Kelola Produk & Stok', $jumlahProduk . ' produk · ' . $stokTipis . ' perlu restok', 'admin/produk'],
    'kategori' => ['tag', 'Kelola Kategori', $jumlahKategori . ' kategori', 'admin/kategori'],
    'laporan'  => ['chart', 'Laporan Penjualan', 'Harian dan bulanan', 'laporan'],
    'toko'     => ['store', 'Pengaturan Toko', 'Jam buka, ongkir, akun kasir', 'admin/toko'],
    'stok'     => ['layers', 'Stok Barang', $stokTipis ? $stokTipis . ' produk perlu restok' : 'Tambah stok barang yang baru datang', 'stok'],
    'katalog'  => ['home', 'Lihat Katalog', 'Tampilan seperti pelanggan', ''],
];
$pilih = ['admin' => ['pesanan', 'produk', 'kategori', 'toko', 'katalog'], 'kasir' => ['pesanan', 'scan', 'stok', 'katalog'], 'pemilik' => ['laporan', 'stok', 'katalog']][$role] ?? ['katalog'];
$urlRestok = site_url($role === 'admin' ? 'admin/produk?saring=restok' : 'stok?saring=restok');
$kartuMenu = static function (string $k) use ($menu): string {
    [$ik, $j, $s, $u] = $menu[$k];
    return '<a href="' . site_url($u === '' ? '/' : $u) . '" class="cd menu-kartu"><span class="lingkar bul-lime">' . ikon($ik, 22) . '</span>'
        . '<span class="isi1"><b style="display:block">' . esc($j) . '</b><span class="mu t12">' . esc($s) . '</span></span><span class="mu">' . ikon('chev', 18) . '</span></a>';
};
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Dashboard', 'sub' => $nama, 'tab' => 'Dashboard', 'menu' => 'Dashboard']);
?>
<?= $this->section('content') ?>
<!-- Laptop -->
<div class="lp">
    <h1 class="t32">Selamat datang, <span class="lm"><?= esc($nama) ?></span></h1>
    <p class="mu" style="margin:4px 0 22px">Ringkasan toko hari ini, <?= (int) date('j') . ' ' . bulan_id((int) date('n')) . ' ' . date('Y') ?>.</p>
    <div class="grid4">
        <div class="stat lime"><div class="t13 b7">Penjualan hari ini</div><div class="angka"><?= rupiah($penjualanHariIni) ?></div><div class="t12 b6">Dari <?= $selesaiHariIni ?> pesanan selesai</div></div>
        <a class="cd stat" href="<?= site_url(in_array($role, ['admin', 'kasir'], true) ? 'staff/pesanan' : 'laporan') ?>" style="text-decoration:none;color:var(--tx)"><div class="mu b7">Pesanan baru</div><div class="angka" style="<?= $pesananBaru ? 'color:var(--kuning)' : '' ?>"><?= $pesananBaru ?></div></a>
        <div class="cd stat"><div class="mu b7">Jumlah produk</div><div class="angka"><?= $jumlahProduk ?></div></div>
        <a class="cd stat" href="<?= $urlRestok ?>" style="text-decoration:none;color:var(--tx)"><div class="mu b7">Perlu restok (stok ≤ <?= $batas ?>)</div><div class="angka" style="<?= $stokTipis ? 'color:var(--koral)' : '' ?>"><?= $stokTipis ?></div></a>
    </div>
    <h2 class="t18" style="margin:28px 0 14px">Menu</h2>
    <div class="grid3"><?php foreach ($pilih as $k) { echo $kartuMenu($k); } ?></div>
</div>

<!-- HP -->
<div class="hp kol g12" style="padding-top:6px">
    <div class="bidang" style="background:var(--lime);border-radius:24px;padding:20px;background-image:none">
        <div class="bidang" aria-hidden="true" style="position:absolute;right:0;top:0;bottom:0;width:38%;background-color:transparent;background-image:var(--pola)"></div>
        <div style="position:relative">
            <div class="t13 b7">Penjualan hari ini</div>
            <div class="t34 b8" style="letter-spacing:-.02em"><?= rupiah($penjualanHariIni) ?></div>
            <div class="t12 b6">Dari <?= $selesaiHariIni ?> pesanan selesai</div>
        </div>
    </div>
    <div class="grid3" style="grid-template-columns:repeat(3,minmax(0,1fr));gap:10px">
        <div class="cd p12"><div class="mu t11 b7">Pesanan baru</div><b class="t22" style="<?= $pesananBaru ? 'color:var(--kuning)' : '' ?>"><?= $pesananBaru ?></b></div>
        <div class="cd p12"><div class="mu t11 b7">Produk</div><b class="t22"><?= $jumlahProduk ?></b></div>
        <a class="cd p12" href="<?= $urlRestok ?>" style="text-decoration:none;color:var(--tx)"><div class="mu t11 b7">Perlu restok</div><b class="t22" style="<?= $stokTipis ? 'color:var(--koral)' : '' ?>"><?= $stokTipis ?></b></a>
    </div>
    <h2 class="t16" style="margin-top:6px">Menu</h2>
    <?php foreach ($pilih as $k) { echo $kartuMenu($k); } ?>
</div>
<?= $this->endSection() ?>