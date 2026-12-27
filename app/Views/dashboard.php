<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-1">Dashboard</h1>
<p class="text-muted mb-4">Selamat datang, <?= esc(session()->get('nama')) ?>.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card shadow-sm border-0"><div class="card-body">
        <div class="text-muted small">Penjualan hari ini</div>
        <div class="h5 mb-0 text-success">Rp <?= number_format((float) ($penjualanHariIni ?? 0), 0, ',', '.') ?></div>
    </div></div></div>
    <div class="col-6 col-md-3"><div class="card shadow-sm border-0"><div class="card-body">
        <div class="text-muted small">Pesanan baru</div>
        <div class="h5 mb-0 text-warning"><?= (int) ($pesananBaru ?? 0) ?></div>
    </div></div></div>
    <div class="col-6 col-md-3"><div class="card shadow-sm border-0"><div class="card-body">
        <div class="text-muted small">Jumlah produk</div>
        <div class="h5 mb-0"><?= (int) ($jumlahProduk ?? 0) ?></div>
    </div></div></div>
    <div class="col-6 col-md-3"><div class="card shadow-sm border-0"><div class="card-body">
        <div class="text-muted small">Perlu restok (stok &le; <?= (int) config('Toko')->batasStokMenipis ?>)</div>
        <div class="h5 mb-0 text-danger"><?= (int) ($stokTipis ?? 0) ?></div>
    </div></div></div>
</div>

<h2 class="h6 text-muted mb-2">Menu</h2>
<div class="row g-3">
    <?php $peran = session()->get('role'); ?>
    <?php if (in_array($peran, ['admin', 'kasir'], true)): ?>
        <div class="col-6 col-md-3"><a href="<?= site_url('staff/pesanan') ?>" class="btn btn-outline-success w-100 py-3">📋 Pesanan Masuk</a></div>
    <?php endif; ?>
    <?php if ($peran === 'admin'): ?>
        <div class="col-6 col-md-3"><a href="<?= site_url('admin/produk') ?>" class="btn btn-outline-success w-100 py-3">📦 Kelola Produk &amp; Stok</a></div>
        <div class="col-6 col-md-3"><a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-success w-100 py-3">🏷️ Kelola Kategori</a></div>
    <?php endif; ?>
    <?php if (in_array($peran, ['admin', 'pemilik'], true)): ?>
        <div class="col-6 col-md-3"><a href="<?= site_url('laporan') ?>" class="btn btn-outline-success w-100 py-3">📊 Laporan Penjualan</a></div>
    <?php endif; ?>
    <div class="col-6 col-md-3"><a href="<?= site_url('/') ?>" class="btn btn-outline-secondary w-100 py-3">🛍️ Lihat Katalog</a></div>
</div>
<?= $this->endSection() ?>