<?php
$login = session()->get('logged_in');
$role  = session()->get('role');
$jumlahKeranjang = array_sum(session()->get('keranjang') ?? []);

// Menu aktif: '' = halaman katalog, selain itu cocokkan awal URL
$path  = trim(uri_string(), '/');
$aktif = static fn (string $p): string => ($p === '' ? $path === '' : str_starts_with($path, $p)) ? 'active' : '';

// Data toko diatur di app/Config/Toko.php (atau .env: toko.alamat, toko.waNomor, toko.jamBuka)
$toko     = config('Toko');
$waNomor  = $toko->waNomor;
$alamat   = $toko->alamat;
$jamBuka  = $toko->jamBuka;
$judulTab = ! empty($judul) ? $judul . ' - Jaya Store' : 'Jaya Store';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judulTab) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ---------- Warna & font brand ---------- */
        :root {
            --jaya-green: #15803D;
            --jaya-green-dark: #166534;
            --jaya-green-deep: #14532D;
            --jaya-green-soft: #F0FDF4;
            --jaya-amber: #F59E0B;
            --jaya-amber-text: #D97706;
            --jaya-ink: #1F2937;

            --bs-font-sans-serif: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            --bs-body-color: var(--jaya-ink);
            --bs-body-bg: #F7FAF7;
            --bs-border-radius: .6rem;

            /* Semua "primary" dan "success" Bootstrap jadi hijau brand */
            --bs-success: var(--jaya-green);
            --bs-success-rgb: 21, 128, 61;
            --bs-primary: var(--jaya-green);
            --bs-primary-rgb: 21, 128, 61;
            --bs-link-color: var(--jaya-green);
            --bs-link-color-rgb: 21, 128, 61;
            --bs-link-hover-color: var(--jaya-green-dark);
            --bs-link-hover-color-rgb: 22, 101, 52;
        }

        body { font-feature-settings: 'tnum'; }          /* angka harga rata */
        h1, h2, h3, h4, h5 { font-weight: 700; letter-spacing: -.01em; }

        .btn { font-weight: 600; }
        .btn-primary, .btn-success {
            --bs-btn-bg: var(--jaya-green);
            --bs-btn-border-color: var(--jaya-green);
            --bs-btn-hover-bg: var(--jaya-green-dark);
            --bs-btn-hover-border-color: var(--jaya-green-dark);
            --bs-btn-active-bg: var(--jaya-green-deep);
            --bs-btn-active-border-color: var(--jaya-green-deep);
            --bs-btn-disabled-bg: var(--jaya-green);
            --bs-btn-disabled-border-color: var(--jaya-green);
            --bs-btn-focus-shadow-rgb: 21, 128, 61;
        }
        .btn-outline-primary, .btn-outline-success {
            --bs-btn-color: var(--jaya-green);
            --bs-btn-border-color: var(--jaya-green);
            --bs-btn-hover-bg: var(--jaya-green);
            --bs-btn-hover-border-color: var(--jaya-green);
            --bs-btn-active-bg: var(--jaya-green-dark);
            --bs-btn-active-border-color: var(--jaya-green-dark);
            --bs-btn-focus-shadow-rgb: 21, 128, 61;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--jaya-green);
            box-shadow: 0 0 0 .25rem rgba(21, 128, 61, .2);
        }
        .form-check-input:checked {
            background-color: var(--jaya-green);
            border-color: var(--jaya-green);
        }

        /* ---------- Navbar ---------- */
        .jaya-nav {
            background: #fff;
            border-bottom: 1px solid #E3EBE3;
        }
        .jaya-logo { display: inline-flex; align-items: center; gap: .6rem; text-decoration: none; }
        .jaya-logo-mark {
            width: 36px; height: 36px; border-radius: 10px;
            display: grid; place-items: center;
            background: var(--jaya-green); color: #fff; font-size: 1.15rem;
        }
        .jaya-logo-text { font-size: 1.3rem; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
        .jaya-logo-text .jaya  { color: var(--jaya-green); }
        .jaya-logo-text .store { color: var(--jaya-amber-text); }

        .jaya-nav .nav-link {
            color: var(--jaya-ink);
            font-weight: 600;
            border-radius: .5rem;
            padding: .5rem .85rem;
        }
        .jaya-nav .nav-link:hover { background: var(--jaya-green-soft); }
        .jaya-nav .nav-link.active { color: var(--jaya-green); background: var(--jaya-green-soft); }

        .jaya-cart { position: relative; }
        .jaya-cart .badge {
            position: absolute; top: -6px; right: -6px;
            background: var(--jaya-amber); color: #1F2937;
        }
        .jaya-user { color: var(--jaya-ink); font-weight: 600; }

        /* ---------- Footer ---------- */
        .jaya-footer { background: var(--jaya-green-deep); color: rgba(255, 255, 255, .8); }
        .jaya-footer h6 { color: #fff; font-weight: 700; }
        .jaya-footer a:not(.btn) { color: #fff; }
        .jaya-footer-bottom { border-top: 1px solid rgba(255, 255, 255, .15); }
    </style>
    <?= $this->renderSection('styles') ?>
        <link href="<?= base_url('css/jaya.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md sticky-top jaya-nav py-2">
    <div class="container">
        <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
            <span class="jaya-logo-mark"><i class="bi bi-basket2-fill"></i></span>
            <span class="jaya-logo-text"><span class="jaya">Jaya</span> <span class="store">Store</span></span>
        </a>

        <!-- Di HP: keranjang tetap terlihat di luar menu -->
        <div class="d-flex align-items-center gap-2 ms-auto d-md-none">
            <?php if ($login && $role === 'pelanggan'): ?>
                <a class="btn btn-sm btn-outline-success jaya-cart" href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= $jumlahKeranjang ?> item">
                    <i class="bi bi-cart3"></i>
                    <?php if ($jumlahKeranjang > 0): ?><span class="badge rounded-pill"><?= $jumlahKeranjang ?></span><?php endif; ?>
                </a>
            <?php endif; ?>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                    aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto ms-md-3 gap-md-1 mt-3 mt-md-0">
                <li class="nav-item"><a class="nav-link <?= $aktif('') ?>" href="<?= site_url('/') ?>">Katalog</a></li>
                <?php if ($login && $role === 'pelanggan'): ?>
                    <li class="nav-item"><a class="nav-link <?= $aktif('pesanan') ?>" href="<?= site_url('pesanan') ?>">Pesanan Saya</a></li>
                <?php elseif ($login): ?>
                        <li class="nav-item"><a class="nav-link <?= $aktif('dashboard') ?>" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <?php if (in_array($role, ['admin', 'kasir'], true)): ?>
                        <li class="nav-item"><a class="nav-link <?= $aktif('staff/pesanan') ?>" href="<?= site_url('staff/pesanan') ?>">Pesanan Masuk</a></li>
                    <?php endif; ?>
                    <?php if ($role === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link <?= $aktif('admin/produk') ?>" href="<?= site_url('admin/produk') ?>">Produk</a></li>
                    <?php endif; ?>
                    <?php if (in_array($role, ['admin', 'pemilik'], true)): ?>
                        <li class="nav-item"><a class="nav-link <?= $aktif('laporan') ?>" href="<?= site_url('laporan') ?>">Laporan</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 py-3 py-md-0">
                <?php if (! $login): ?>
                    <a class="btn btn-outline-success" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-success" href="<?= site_url('register') ?>">Daftar</a>
                <?php else: ?>
                    <?php if ($role === 'pelanggan'): ?>
                        <!-- Di desktop: keranjang di dalam menu -->
                        <a class="btn btn-outline-success jaya-cart d-none d-md-inline-flex align-items-center gap-2" href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= $jumlahKeranjang ?> item">
                            <i class="bi bi-cart3"></i> Keranjang
                            <?php if ($jumlahKeranjang > 0): ?><span class="badge rounded-pill"><?= $jumlahKeranjang ?></span><?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn jaya-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-5"></i>
                            <?= esc(session()->get('nama')) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><span class="dropdown-item-text small text-muted text-capitalize">Masuk sebagai <?= esc($role) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if ($role === 'pelanggan'): ?>
                                <li><a class="dropdown-item" href="<?= site_url('pesanan') ?>">Pesanan Saya</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>">Keluar</a></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    <div class="container py-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')):?>
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                Formulir sudah kedaluwarsa. Silakan coba kirim sekali lagi.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <?= esc($err) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endforeach; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="jaya-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="jaya-logo mb-3">
                    <span class="jaya-logo-mark" style="background:#fff;color:var(--jaya-green)"><i class="bi bi-basket2-fill"></i></span>
                    <span class="jaya-logo-text text-white">Jaya Store</span>
                </div>
                <p class="mb-0">Sembako lengkap dengan harga jelas. Pesan dari rumah, ambil atau minta diantar.</p>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="mb-3">Kunjungi toko</h6>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i><?= esc($alamat) ?></p>
                <p class="mb-0"><i class="bi bi-clock me-2"></i><?= esc($jamBuka) ?></p>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="mb-3">Tanya atau pesan lewat chat</h6>
                <a class="btn btn-light btn-sm mb-3" href="https://wa.me/<?= esc($waNomor, 'url') ?>" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp me-1 text-success"></i> Chat WhatsApp
                </a>
                <p class="mb-0 small">Pembayaran: bayar di tempat (COD) saat barang diterima atau diambil.</p>
            </div>
        </div>
    </div>
    <div class="jaya-footer-bottom">
        <div class="container py-3 small">&copy; <?= date('Y') ?> Jaya Store</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>