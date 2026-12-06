<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $boleh = ! session()->get('logged_in') || session()->get('role') === 'pelanggan'; ?>

<h1 class="h4 mb-3">Daftar Produk Sembako</h1>
<form method="get" class="row g-2 mb-4">
    <div class="col-md-9">
        <input type="text" name="cari" value="<?= esc($cari) ?>" class="form-control" placeholder="Cari produk...">
    </div>
    <div class="col-md-3"><button class="btn btn-success w-100">Cari</button></div>
</form>

<div class="row g-3">
    <?php if (empty($produk)): ?>
        <p class="text-center text-muted">Produk tidak ditemukan.</p>
    <?php endif; ?>
    <?php foreach ($produk as $p): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h2 class="h6"><?= esc($p['nama']) ?></h2>
                    <p class="fw-bold text-success mb-1">Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?></p>
                    <p class="small text-muted mb-3">Stok: <?= (int) $p['stok'] ?> / <?= esc($p['satuan']) ?></p>
                    <?php if ($p['stok'] < 1): ?>
                        <button class="btn btn-secondary btn-sm mt-auto" disabled>Habis</button>
                    <?php elseif ($boleh): ?>
                        <a href="<?= site_url('keranjang/tambah/' . $p['id']) ?>" class="btn btn-success btn-sm mt-auto">+ Beli</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>