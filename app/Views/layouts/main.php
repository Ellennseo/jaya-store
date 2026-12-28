<?php
$login = session()->get('logged_in');
$role  = session()->get('role');
$jumlahKeranjang = array_sum(session()->get('keranjang') ?? []);

// Menu aktif: '' = halaman katalog, selain itu cocokkan awal URL
$path  = trim(uri_string(), '/');
$aktif = static fn (string $p): string => ($p === '' ? $path === '' : str_starts_with($path, $p)) ? 'active' : '';

// Menu navbar sesuai peran: [alamat, tulisan, ikon]
$menu = match ($login ? $role : 'tamu') {
    'pelanggan' => [['', 'Katalog', ''], ['pesanan', 'Pesanan Saya', '']],
    'admin'     => [['dashboard', 'Dashboard', ''], ['staff/pesanan', 'Pesanan Masuk', ''], ['staff/scan', 'Scan Nota', 'bi-qr-code-scan'],
                    ['admin/produk', 'Produk', ''], ['admin/kategori', 'Kategori', ''], ['laporan', 'Laporan', '']],
    'kasir'     => [['dashboard', 'Dashboard', ''], ['staff/pesanan', 'Pesanan Masuk', ''], ['staff/scan', 'Scan Nota', 'bi-qr-code-scan'], ['', 'Katalog', '']],
    'pemilik'   => [['dashboard', 'Dashboard', ''], ['laporan', 'Laporan', ''], ['', 'Katalog', '']],
    default     => [['', 'Katalog', '']],
};

// Menu panjang (admin) baru dibuka mendatar di layar lebar, supaya tidak terlipat
$bp = count($menu) > 4 ? 'xl' : 'lg';

// Data toko diatur di app/Config/Toko.php (atau .env: toko.alamat, toko.waNomor, toko.jamBuka)
$toko     = config('Toko');
$waNomor  = $toko->waNomor;
$alamat   = $toko->alamat;
$jamBuka  = $toko->jamBuka;
$judulTab = ! empty($judul) ? $judul . ' - Jaya Store' : 'Jaya Store';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#FFFFFF">
    <title><?= esc($judulTab) ?></title>

    <!-- Pasang mode terang/gelap sebelum halaman tampil, supaya tidak berkedip -->
    <script src="<?= base_url('js/tema.js') ?>"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
    <link href="<?= base_url('css/jaya.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-<?= $bp ?> sticky-top jaya-nav py-2">
    <div class="container">
        <a class="jaya-logo" href="<?= site_url('/') ?>" aria-label="Jaya Store, ke halaman katalog">
            <span class="jaya-logo-mark"><i class="bi bi-bag"></i></span>
            <span class="jaya-logo-text">Jaya Store</span>
        </a>

        <!-- Di HP: ganti mode, keranjang, dan menu tetap terlihat -->
        <div class="d-flex align-items-center gap-2 ms-auto d-<?= $bp ?>-none">
            <button type="button" class="btn btn-ikon btn-tema" data-tema-ganti aria-label="Ganti mode warna">
                <i class="bi bi-moon ikon-gelap"></i><i class="bi bi-sun ikon-terang"></i>
            </button>
            <?php if ($login && $role === 'pelanggan'): ?>
                <a class="btn btn-ikon" href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= $jumlahKeranjang ?> barang">
                    <i class="bi bi-bag"></i>
                    <?php if ($jumlahKeranjang > 0): ?><span class="badge"><?= $jumlahKeranjang ?></span><?php endif; ?>
                </a>
            <?php endif; ?>
            <?php if ($login): ?>
                <button class="btn btn-ikon btn-menu" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                        aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
                    <i class="bi bi-list"></i><i class="bi bi-x-lg"></i>
                </button>
            <?php else: ?>
                <a class="btn btn-success btn-sm" href="<?= site_url('login') ?>">Masuk</a>
            <?php endif; ?>
        </div>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto ms-<?= $bp ?>-4 gap-<?= $bp ?>-1">
                <?php foreach ($menu as [$alamatMenu, $teks, $ikonMenu]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $aktif($alamatMenu) ?>" href="<?= site_url($alamatMenu === '' ? '/' : $alamatMenu) ?>"
                           <?= $aktif($alamatMenu) ? 'aria-current="page"' : '' ?>>
                            <?php if ($ikonMenu): ?><i class="bi <?= $ikonMenu ?> me-1"></i><?php endif; ?><?= esc($teks) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 py-3 py-<?= $bp ?>-0">
                <button type="button" class="btn btn-ikon btn-tema d-none d-<?= $bp ?>-inline-grid" data-tema-ganti aria-label="Ganti mode warna">
                    <i class="bi bi-moon ikon-gelap"></i><i class="bi bi-sun ikon-terang"></i>
                </button>
                <?php if (! $login): ?>
                    <a class="btn btn-outline-secondary" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="btn btn-success" href="<?= site_url('register') ?>">Daftar</a>
                <?php else: ?>
                    <?php if ($role === 'pelanggan'): ?>
                        <a class="btn btn-outline-secondary jaya-cart d-none d-<?= $bp ?>-inline-flex align-items-center gap-2 <?= $aktif('keranjang') ?>"
                           href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= $jumlahKeranjang ?> barang">
                            <i class="bi bi-bag"></i> Keranjang
                            <?php if ($jumlahKeranjang > 0): ?><span class="badge"><?= $jumlahKeranjang ?></span><?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <div class="dropdown">
                        <button class="btn btn-outline-secondary jaya-user dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person"></i>
                            <?= esc(session()->get('nama')) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-nowrap">Masuk sebagai <span class="text-capitalize"><?= esc($role) ?></span></span></li>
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
        <?php if (session()->getFlashdata('error')): ?>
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
    <div class="container py-4 py-md-5">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="jaya-logo mb-3">
                    <span class="jaya-logo-mark"><i class="bi bi-bag"></i></span>
                    <span class="jaya-logo-text">Jaya Store</span>
                </div>
                <p class="mb-0">Sembako lengkap dengan harga jelas. Pesan dari rumah, ambil atau minta diantar.</p>
            </div>
            <div class="col-sm-6 col-md-4">
                <h2>Kunjungi toko</h2>
                <p class="mb-1"><i class="bi bi-geo-alt me-2"></i><?= esc($alamat) ?></p>
                <p class="mb-0"><i class="bi bi-clock me-2"></i><?= esc($jamBuka) ?></p>
            </div>
            <div class="col-sm-6 col-md-3">
                <h2>Tanya lewat chat</h2>
                <a class="btn btn-outline-secondary btn-sm mb-2" href="https://wa.me/<?= esc($waNomor, 'url') ?>" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                </a>
                <p class="mb-0 small">Bayar di tempat (COD) saat barang diterima atau diambil.</p>
            </div>
        </div>
    </div>
    <div class="jaya-footer-bawah">
        <div class="container py-3">&copy; <?= date('Y') ?> Jaya Store</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>