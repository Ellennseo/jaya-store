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
        <div class="text-muted small">Stok menipis (&lt; 10)</div>
        <div class="h5 mb-0 text-danger"><?= (int) ($stokTipis ?? 0) ?></div>
    </div></div></div>
</div>

<h2 class="h6 text-muted mb-2">Menu</h2>
<div class="row g-3">
    <div class="col-6 col-md-3"><a href="<?= site_url('staff/pesanan') ?>" class="btn btn-outline-success w-100 py-3">📋 Pesanan Masuk</a></div>
    <?php if (session()->get('role') === 'admin'): ?>
        <div class="col-6 col-md-3"><button class="btn btn-outline-secondary w-100 py-3" disabled>📦 Kelola Produk (segera)</button></div>
        <div class="col-6 col-md-3"><button class="btn btn-outline-secondary w-100 py-3" disabled>📥 Stok Masuk (segera)</button></div>
        <div class="col-6 col-md-3"><button class="btn btn-outline-secondary w-100 py-3" disabled>👥 Kelola Kasir (segera)</button></div>
        <div class="col-6 col-md-3"><button class="btn btn-outline-secondary w-100 py-3" disabled>📊 Laporan (segera)</button></div>
    <?php endif; ?>
    <div class="col-6 col-md-3"><a href="<?= site_url('/') ?>" class="btn btn-outline-secondary w-100 py-3">🛍️ Lihat Katalog</a></div>
</div>
<?= $this->endSection() ?>