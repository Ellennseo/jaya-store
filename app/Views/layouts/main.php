<?php
$login = session()->get('logged_in');
$role  = session()->get('role');
$jumlahKeranjang = array_sum(session()->get('keranjang') ?? []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'Jaya Store') ?> - Jaya Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-md navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>">🛒 Jaya Store</a>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a class="btn btn-sm btn-outline-light" href="<?= site_url('/') ?>">Katalog</a>
            <?php if (! $login): ?>
                <a class="btn btn-sm btn-outline-light" href="<?= site_url('login') ?>">Masuk</a>
                <a class="btn btn-sm btn-light" href="<?= site_url('register') ?>">Daftar</a>
            <?php else: ?>
                <?php if ($role === 'pelanggan'): ?>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('keranjang') ?>">🧺 Keranjang (<?= $jumlahKeranjang ?>)</a>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('pesanan') ?>">Pesanan Saya</a>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('dashboard') ?>">Dashboard</a>
                    <a class="btn btn-sm btn-outline-light" href="<?= site_url('staff/pesanan') ?>">Pesanan Masuk</a>
                    <?php if ($role === 'admin'): ?>
                        <a class="btn btn-sm btn-outline-light" href="<?= site_url('admin/produk') ?>">Produk</a>
                    <?php endif; ?>
                <?php endif; ?>
                <span class="text-white small"><?= esc(session()->get('nama')) ?> (<?= esc($role) ?>)</span>
                <a class="btn btn-sm btn-light" href="<?= site_url('logout') ?>">Keluar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
        <div class="alert alert-danger py-2"><?= esc($err) ?></div>
    <?php endforeach; ?>

    <?= $this->renderSection('content') ?>
</div>
</body>
</html>