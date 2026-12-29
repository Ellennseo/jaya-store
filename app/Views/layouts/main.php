<?php
/**
 * Kerangka semua halaman. Setiap view mengatur kepala halaman lewat:
 *   $this->setVar('kepala', [
 *       'judul' => 'Keranjang', 'sub' => '3 produk',      // judul di baris atas HP
 *       'kiri'  => 'menu' | 'back' | 'kosong', 'kembali' => url,
 *       'kanan' => 'tema' | 'kosong' | '<html>',
 *       'mode'  => 'bar' | 'kapsul' | 'tanpa',              // bentuk kepala di HP
 *       'tab'   => 'Katalog', 'menu' => 'Katalog',          // menu yang aktif (HP / laptop)
 *       'cari'  => true,                                     // kolom cari di menu laptop
 *       'polos' => true,                                     // tanpa menu (halaman masuk)
 *       'atas'  => true,                                     // tombol kembali ke atas
 *       'tanpaTab' => true, 'tanpaKaki' => true, 'errorSendiri' => true,
 *   ]);
 */
$login  = (bool) session()->get('logged_in');
$role   = $login ? (string) session()->get('role') : 'tamu';
$nama   = (string) session()->get('nama');
$email  = (string) session()->get('email');
$nKrj   = array_sum(session()->get('keranjang') ?? []);
$k      = ($kepala ?? []) + ['mode' => 'bar', 'kiri' => 'menu', 'kanan' => 'tema'];
$polos  = ! empty($k['polos']);
$path   = trim(uri_string(), '/');
$cocok  = static fn (string $u): bool => $u === '' ? $path === '' : ($path === $u || str_starts_with($path, $u . '/'));
$status = toko_status();

// Menu laptop dan laci: [tulisan, alamat, ikon]
$menuPeran = [
    'pelanggan' => [['Katalog', '', 'home'], ['Pesanan Saya', 'pesanan', 'receipt']],
    'kasir'     => [['Dashboard', 'dashboard', 'chart'], ['Pesanan Masuk', 'staff/pesanan', 'receipt'], ['Scan Nota', 'staff/scan', 'scan'], ['Stok Barang', 'stok', 'layers'], ['Katalog', '', 'home']],
    'admin'     => [['Dashboard', 'dashboard', 'chart'], ['Pesanan Masuk', 'staff/pesanan', 'receipt'],
                    ['Produk', 'admin/produk', 'box'], ['Kategori', 'admin/kategori', 'tag'], ['Toko', 'admin/toko', 'store']],
    'pemilik'   => [['Dashboard', 'dashboard', 'chart'], ['Laporan', 'laporan', 'list'], ['Stok Barang', 'stok', 'layers'], ['Katalog', '', 'home']],
    'tamu'      => [['Katalog', '', 'home']],
][$role] ?? [['Katalog', '', 'home']];
// Menu bawah HP: [tulisan, alamat, ikon]
$tabPeran = [
    'pelanggan' => [['Katalog', '', 'home'], ['Keranjang', 'keranjang', 'bag'], ['Pesanan', 'pesanan', 'receipt'], ['Akun', 'akun', 'user']],
    'kasir'     => [['Pesanan', 'staff/pesanan', 'receipt'], ['Scan', 'staff/scan', 'scan'], ['Stok', 'stok', 'layers'], ['Akun', 'akun', 'user']],
    'admin'     => [['Dashboard', 'dashboard', 'chart'], ['Pesanan', 'staff/pesanan', 'receipt'], ['Produk', 'admin/produk', 'box'], ['Akun', 'akun', 'user']],
    'pemilik'   => [['Dashboard', 'dashboard', 'chart'], ['Laporan', 'laporan', 'list'], ['Stok', 'stok', 'layers'], ['Akun', 'akun', 'user']],
][$role] ?? [];
$adaTab = ! $polos && $tabPeran && empty($k['tanpaTab']) && $k['mode'] !== 'tanpa';
$aktifTab = $k['tab'] ?? null;
if ($aktifTab === null) {
    foreach ($tabPeran as [$t, $u]) {
        if ($cocok($u)) { $aktifTab = $t; }
    }
}
$aktifMenu = $k['menu'] ?? null;
if ($aktifMenu === null) {
    foreach ($menuPeran as [$t, $u]) {
        if ($cocok($u)) { $aktifMenu = $t; }
    }
}
$judulTab = ! empty($judul) ? $judul . ' - ' . toko('nama') : toko('nama') . ' - Toko Sembako';
// Atribut <body> untuk pembaruan otomatis (lihat "pembaruan otomatis" di public/js/jaya.js)
$attrBody = ' data-sw="' . base_url('sw.js') . '"';
if ($login) {
    $attrBody .= ' data-user="' . (int) session()->get('user_id') . '"';
}
if ($role === 'pelanggan') {
    // Status pesanan dicek hanya selama masih ada pesanan berjalan: tiap 20 detik di halaman pesanan
    // (lalu dimuat ulang saat status berubah), tiap 60 detik di halaman lain (pemberitahuan saja).
    $adaAktif = db_connect()->table('transaksi')->where('pelanggan_id', (int) session()->get('user_id'))->whereIn('status', status_aktif())->countAllResults() > 0;
    if ($adaAktif) {
        $hlmPesanan = $path === 'pesanan' || str_starts_with($path, 'pesanan/');
        $attrBody .= ' data-pantau-pesanan="' . site_url('pesanan/status') . '" data-pantau-detik="' . ($hlmPesanan ? 20 : 60) . '"' . ($hlmPesanan ? ' data-muat-ulang' : '');
    }
}
if (in_array($role, ['kasir', 'admin'], true)) {
    // Pesanan baru dicek tiap 20 detik di semua halaman (bunyi + pemberitahuan).
    $terbaru = (int) (db_connect()->table('transaksi')->selectMax('id', 'm')->get()->getRow()->m ?? 0);
    $attrBody .= ' data-pantau-kasir="' . site_url('staff/pesanan/cek') . '" data-terbaru="' . $terbaru . '"';
    if ($path === 'staff/pesanan') {
        // Daftar Pesanan Masuk dimuat ulang saat ada pesanan baru atau status pesanan mana pun berubah
        $attrBody .= ' data-muat-ulang data-versi="' . versi_data('pesanan') . '"';
    } elseif (preg_match('#^staff/pesanan/(\d+)$#', $path, $m)) {
        // Detail pesanan dimuat ulang saat status pesanan itu berubah (diproses kasir lain atau dibatalkan pelanggan)
        $satu = db_connect()->table('transaksi')->select('status')->where('id', (int) $m[1])->get()->getRow();
        if ($satu) {
            $attrBody .= ' data-pantau-id="' . (int) $m[1] . '" data-pantau-status="' . esc($satu->status, 'attr') . '"';
        }
    }
}
// Dashboard dan Stok Barang dicek tiap 2 menit, Laporan tiap 5 menit (hanya kalau periodenya mencakup hari ini)
$segar = ['dashboard' => 120, 'stok' => 120];
if ($path === 'laporan' && isset($akhir) && $akhir >= date('Y-m-d')) {
    $segar['laporan'] = 300;
}
if ($login && $role !== 'pelanggan' && isset($segar[$path])) {
    $attrBody .= ' data-segar="' . site_url('segar/' . $path) . '" data-segar-detik="' . $segar[$path] . '" data-segar-versi="' . versi_data($path) . '"';
}
$errors = flash_errors();
?>
<!DOCTYPE html>
<html lang="id" data-tema="gelap">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0C0D0B">
    <meta name="description" content="<?= esc(toko('nama')) ?>: toko sembako. Lihat harga dan stok, pesan dari rumah, ambil di toko atau diantar. Bayar di tempat (COD).">
    <title><?= esc($judulTab) ?></title>
    <script src="<?= aset('js/tema.js') ?>"></script>
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="<?= base_url('ikon/ikon-180.png') ?>">
    <link rel="manifest" href="<?= base_url('manifest.webmanifest') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= aset('css/jaya.css') ?>" rel="stylesheet">
    <?= $this->renderSection('kepala_tambahan') ?>
</head>
<body class="<?= $adaTab ? 'ada-tab' : '' ?> <?= esc($k['kelasBody'] ?? '', 'attr') ?>"<?= $attrBody ?><?= ! empty($k['gayaBody']) ? ' style="' . esc($k['gayaBody'], 'attr') . '"' : '' ?>>
<a class="lewati" href="#isi">Lewati ke isi halaman</a>

<?php if (! $polos): ?>
    <!-- ================= Laptop: menu atas ================= -->
    <header class="nav-l kc lp">
        <a class="logo" href="<?= site_url('/') ?>" aria-label="<?= esc(toko('nama')) ?>, ke katalog" style="font-size:19px"><?= logo_tanda(34) ?><span><b class="jaya">Jaya</b><span class="store"> Store</span></span></a>
        <nav class="menu" aria-label="Menu utama">
            <?php foreach ($menuPeran as [$t, $u]): ?>
                <a class="nl <?= $aktifMenu === $t ? 'on' : '' ?>" href="<?= site_url($u === '' ? '/' : $u) ?>" <?= $aktifMenu === $t ? 'aria-current="page"' : '' ?>><?= esc($t) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if (! empty($k['cari'])): ?>
            <form class="kolom" action="<?= site_url('/') ?>" method="get" role="search" data-memuat="#daftarProduk">
                <?= ikon('search', 18) ?>
                <input type="search" name="cari" value="<?= esc($cari ?? '') ?>" aria-label="Cari produk" placeholder="Cari produk, misalnya beras atau minyak">
            </form>
        <?php else: ?>
            <span class="sela"></span>
        <?php endif; ?>
        <?= tombol_tema(44) ?>
        <a class="ik" href="<?= site_url('pengaturan') ?>" aria-label="Pengaturan" title="Pengaturan"><?= ikon('gear', 19) ?></a>
        <?php if ($role === 'pelanggan'): ?>
            <a class="bt s o" href="<?= site_url('keranjang') ?>" style="position:relative" aria-label="Keranjang, <?= $nKrj ?> barang"><?= ikon('bag', 17) ?> Keranjang<?php if ($nKrj): ?><span class="badge"><?= $nKrj ?></span><?php endif; ?></a>
        <?php endif; ?>
        <?php if (! $login): ?>
            <a class="bt s o" href="<?= site_url('login') ?>">Masuk</a>
            <a class="bt s" href="<?= site_url('register') ?>">Daftar</a>
        <?php else: ?>
            <details class="menu-akun">
                <summary class="bt s o" aria-label="Menu akun <?= esc($nama, 'attr') ?>"><?= ikon('user', 17) ?> <span class="nama-akun"><?= esc($nama) ?></span></summary>
                <div class="dd">
                    <div class="info"><b><?= esc($nama) ?></b><div class="mu t12">Masuk sebagai <?= esc($role) ?><?= $email ? ' · ' . esc($email) : '' ?></div></div>
                    <a href="<?= site_url('akun') ?>"><?= ikon('user', 17) ?> Akun saya</a>
                    <?php if ($role === 'pelanggan'): ?><a href="<?= site_url('pesanan') ?>"><?= ikon('receipt', 17) ?> Pesanan saya</a><?php endif; ?>
                    <a href="<?= site_url('pengaturan') ?>"><?= ikon('gear', 17) ?> Pengaturan</a>
                    <a class="keluar" href="<?= site_url('logout') ?>" data-konfirm="Keluar dari akun?" data-konfirm-teks="<?= $role === 'pelanggan' ? 'Keranjang tetap tersimpan di akun.' : 'Anda perlu masuk lagi untuk membuka halaman petugas.' ?>" data-konfirm-ya="Keluar" data-konfirm-ikon="logout" data-konfirm-aman="1"><?= ikon('logout', 17) ?> Keluar</a>
                </div>
            </details>
        <?php endif; ?>
    </header>

    <!-- ================= HP: kepala halaman ================= -->
    <?php if ($k['mode'] === 'kapsul'): ?>
        <header class="kepala-hp kc hp">
            <?php if ($login): ?>
                <button type="button" class="ik" data-buka-laci aria-label="Buka menu"><?= ikon('menu', 18) ?></button>
            <?php endif; ?>
            <form class="kolom kc-tombol" action="<?= site_url('/') ?>" method="get" role="search" data-memuat="#daftarProduk">
                <?= ikon('search', 17) ?>
                <input type="search" name="cari" value="<?= esc($cari ?? '') ?>" aria-label="Cari produk" placeholder="Cari beras, minyak…" enterkeyhint="search">
            </form>
            <?= tombol_tema(42) ?>
            <?php if ($role === 'pelanggan'): ?>
                <a class="ik" href="<?= site_url('keranjang') ?>" aria-label="Keranjang, <?= $nKrj ?> barang"><?= ikon('bag', 18) ?><?php if ($nKrj): ?><span class="badge"><?= $nKrj ?></span><?php endif; ?></a>
            <?php elseif (! $login): ?>
                <a class="bt s" href="<?= site_url('login') ?>">Masuk</a>
            <?php endif; ?>
        </header>
    <?php elseif ($k['mode'] === 'bar'): ?>
        <div class="bar-hp hp">
            <?php if ($k['kiri'] === 'back'): ?>
                <a class="ik" href="<?= esc($k['kembali'] ?? site_url('/'), 'attr') ?>" aria-label="<?= esc($k['labelKembali'] ?? 'Kembali', 'attr') ?>"><?= ikon('back', 19) ?></a>
            <?php elseif ($k['kiri'] === 'menu'): ?>
                <button type="button" class="ik" data-buka-laci aria-label="Buka menu"><?= ikon('menu', 19) ?></button>
            <?php else: ?>
                <span class="kosong"></span>
            <?php endif; ?>
            <div class="judul">
                <?php if (! empty($k['judul'])): ?><b><?= esc($k['judul']) ?></b><?php endif; ?>
                <?php if (! empty($k['sub'])): ?><span><?= esc($k['sub']) ?></span><?php endif; ?>
            </div>
            <?php if ($k['kanan'] === 'tema'): ?>
                <?= tombol_tema(40) ?>
            <?php elseif ($k['kanan'] === 'kosong'): ?>
                <span class="kosong"></span>
            <?php else: ?>
                <?= $k['kanan'] ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<main id="isi" class="<?= $polos ? '' : 'isi' ?> <?= esc($k['kelasIsi'] ?? '', 'attr') ?>">
    <?php if (! $polos): ?>
        <div id="bannerOffline" class="offline" role="alert" hidden>
            <?= ikon('wifioff', 22, 2.2) ?>
            <div class="isi1">
                <b class="t15">Internet terputus</b>
                <div class="t13 b6" style="margin-top:2px"><?= $role === 'pelanggan' ? 'Keranjang kamu tetap aman tersimpan. ' : '' ?>Harga dan stok yang tampil bisa sudah berubah.</div>
                <div class="baris g8 bungkus" style="margin-top:10px">
                    <button type="button" class="bt s red" data-coba-lagi><?= ikon('refresh', 15, 2.4) ?> Coba lagi</button>
                    <a class="bt s o" href="tel:<?= esc(nomor_wa((string) toko('wa')), 'attr') ?>"><?= ikon('phonecall', 15) ?> Telepon toko</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="kotak-peringatan" role="alert" style="margin-bottom:14px"><?= ikon('warn', 20, 2.2) ?><div><b class="judul">Formulir sudah kedaluwarsa</b>Silakan kirim sekali lagi.</div></div>
    <?php endif; ?>
    <?php if ($errors && empty($k['errorSendiri'])): ?>
        <div class="kotak-peringatan" role="alert" style="margin-bottom:14px">
            <?= ikon('warn', 20, 2.2) ?>
            <div><?php foreach ($errors as $i => $e): ?><div<?= $i === 0 ? ' class="b7"' : '' ?>><?= esc($e) ?></div><?php endforeach; ?></div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<?php if (! $polos && in_array($role, ['pelanggan', 'tamu'], true) && empty($k['tanpaKaki'])): ?>
    <footer class="kaki lp">
        <div class="dalam">
            <div class="kolom1"><?= logo(17) ?><p class="mu" style="margin-top:10px">Sembako lengkap dengan harga jelas. Pesan dari rumah, ambil atau minta diantar.</p></div>
            <div class="kolom2"><div class="lm">Kunjungi toko</div><p class="mu" style="margin-top:6px"><?= esc(toko('alamat')) ?><br><?= esc(toko_hari()) ?>, <?= esc(toko_jam()) ?></p></div>
            <div class="kolom2"><div class="lm">Tanya lewat chat</div><a class="bt s o" href="<?= esc(wa_toko(), 'attr') ?>" target="_blank" rel="noopener" style="margin-top:10px"><?= ikon('wa', 16) ?> Chat WhatsApp</a>
                <p class="mu t12" style="margin-top:8px">Bayar di tempat (COD) saat barang diterima atau diambil.</p></div>
        </div>
    </footer>
<?php endif; ?>

<?php if ($adaTab): ?>
    <!-- ================= HP: menu bawah ================= -->
    <nav class="tabbar kc hp" aria-label="Menu utama">
        <?php foreach ($tabPeran as [$t, $u, $ik]): $on = $aktifTab === $t; ?>
            <a class="tab" href="<?= site_url($u === '' ? '/' : $u) ?>" <?= $on ? 'aria-current="page"' : '' ?>>
                <span class="ikon-tab"><?= ikon($ik, 22, $on ? 2.2 : 2) ?><?php if ($t === 'Keranjang' && $nKrj && ! $on): ?><span class="badge"><?= $nKrj ?></span><?php endif; ?></span><?= esc($t) ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>

<?php if (! empty($k['atas'])): ?>
    <a href="#isi" id="atasHp" class="atas-hp hp sembunyi" data-ke-atas aria-label="Kembali ke atas"><span class="bul"><?= ikon('atas', 15, 2.6) ?></span>Ke atas</a>
    <a href="#isi" id="atasLp" class="atas-lp lp sembunyi" data-ke-atas aria-label="Kembali ke atas" title="Kembali ke atas"><?= ikon('atas', 20, 2.6) ?></a>
<?php endif; ?>

<?php if (! $polos): ?>
    <!-- ================= Laci menu (garis tiga) ================= -->
    <dialog id="laci" class="laci" aria-label="Menu">
        <div class="rw" style="padding:0 4px 12px"><?= logo(17) ?><button type="button" class="ik s40" data-tutup-laci aria-label="Tutup menu"><?= ikon('x', 18) ?></button></div>
        <?php if ($login): ?>
            <div class="profil">
                <span class="inisial bul-lime" style="width:44px;height:44px"><?= esc(inisial($nama)) ?></span>
                <div class="isi1"><b><?= esc($nama) ?></b><div class="mu t12" style="overflow:hidden;text-overflow:ellipsis"><?= esc($email ?: 'Masuk sebagai ' . $role) ?></div></div>
            </div>
        <?php endif; ?>
        <?php foreach ($menuPeran as [$t, $u, $ik]): ?>
            <a class="item" href="<?= site_url($u === '' ? '/' : $u) ?>" <?= $aktifMenu === $t ? 'aria-current="page"' : '' ?>><span class="bul"><?= ikon($ik, 18, 2.2) ?></span><span class="isi1"><?= esc($t) ?></span></a>
            <?php if ($role === 'pelanggan' && $u === ''): ?>
                <a class="item" href="<?= site_url('keranjang') ?>" <?= $cocok('keranjang') ? 'aria-current="page"' : '' ?>><span class="bul"><?= ikon('bag', 18, 2.2) ?></span><span class="isi1">Keranjang</span><?php if ($nKrj): ?><span class="pl lime"><?= $nKrj ?></span><?php endif; ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <hr class="dv" style="margin:8px 4px">
        <a class="item sorot" href="<?= site_url('pengaturan') ?>"><span class="bul"><?= ikon('gear', 18, 2.2) ?></span><span class="isi1">Pengaturan</span><?= ikon('chev', 16) ?></a>
        <?php if ($login): ?>
            <a class="item" href="<?= site_url('akun') ?>"><span class="bul"><?= ikon('user', 18, 2.2) ?></span><span class="isi1">Akun saya</span></a>
        <?php else: ?>
            <a class="item" href="<?= site_url('login') ?>"><span class="bul"><?= ikon('user', 18, 2.2) ?></span><span class="isi1">Masuk</span></a>
            <a class="item" href="<?= site_url('register') ?>"><span class="bul"><?= ikon('plus', 18, 2.2) ?></span><span class="isi1">Daftar gratis</span></a>
        <?php endif; ?>
        <a class="item" href="<?= esc(wa_toko(), 'attr') ?>" target="_blank" rel="noopener"><span class="bul"><?= ikon('wa', 18, 2.2) ?></span><span class="isi1">Tanya toko lewat WhatsApp</span></a>
        <span style="flex:1"></span>
        <?php if ($login): ?>
            <a class="item keluar" href="<?= site_url('logout') ?>" data-konfirm="Keluar dari akun?" data-konfirm-teks="<?= $role === 'pelanggan' ? 'Keranjang tetap tersimpan di akun.' : 'Anda perlu masuk lagi untuk membuka halaman petugas.' ?>" data-konfirm-ya="Keluar" data-konfirm-ikon="logout" data-konfirm-aman="1"><span class="bul"><?= ikon('logout', 18, 2.2) ?></span><span class="isi1">Keluar</span></a>
        <?php endif; ?>
        <div class="mu t12" style="padding:8px 6px 0"><b><?= nama_toko_html() ?></b> · Buka <?= esc(toko_jam()) ?></div>
    </dialog>

    <!-- ================= Kotak konfirmasi ================= -->
    <dialog id="konfirm" class="konfirm" aria-labelledby="konfirmJudul" aria-describedby="konfirmTeks">
        <div class="lembar">
            <span class="gagang"></span>
            <div class="badan">
                <span id="konfirmIkon" class="lingkar bul-koral" style="width:64px;height:64px"></span>
                <div>
                    <h2 id="konfirmJudul" class="t20" style="margin-top:4px"></h2>
                    <p id="konfirmTeks" class="mu t14" style="margin-top:6px"></p>
                </div>
            </div>
            <div class="aksi">
                <button type="button" id="konfirmTidak" class="bt o">Batal</button>
                <button type="button" id="konfirmYa" class="bt ya red">Ya</button>
            </div>
        </div>
    </dialog>
<?php endif; ?>

<div id="toastWadah" class="toast-wadah" aria-live="polite"></div>
<?php if (session()->getFlashdata('success')): ?>
    <div hidden data-toast="<?= esc(session()->getFlashdata('success'), 'attr') ?>"></div>
<?php endif; ?>
<?php if (session()->getFlashdata('ditambah')): ?>
    <div hidden data-toast="<?= esc(session()->getFlashdata('ditambah'), 'attr') ?>" data-tautan="<?= site_url('keranjang') ?>" data-label="Lihat keranjang"></div>
<?php endif; ?>
<?= $this->renderSection('toast') ?>

<script src="<?= aset('js/jaya.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>