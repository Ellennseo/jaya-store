<?php
/**
 * Stok Barang (kasir, pemilik, admin): lihat stok dan tambah stok barang yang baru datang.
 * @var array  $produk
 * @var string $saring  semua | restok | habis
 * @var string $cari
 * @var int    $batas
 * @var int    $jumlah
 * @var int    $restok
 * @var int    $habis
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Stok Barang', 'sub' => $jumlah . ' produk · ' . $restok . ' perlu restok', 'tab' => 'Stok', 'menu' => 'Stok Barang', 'atas' => true]);
$url = static fn (string $s): string => rtrim(site_url('stok') . '?' . http_build_query(array_filter(['saring' => $s === 'semua' ? null : $s, 'cari' => $cari ?: null])), '?');
$stokSel = static function (array $p) use ($batas): string {
    $s = (int) $p['stok'];
    if ($s === 0) { return '<span class="pl habis">Habis</span>'; }
    if ($s <= $batas) { return '<span class="pl sisa">' . $s . ' · menipis</span>'; }
    return '<b>' . $s . '</b> <span class="mu t12">' . esc($p['satuan']) . '</span>';
};
$formStok = static fn (array $p, bool $hp): string => '<form method="post" action="' . site_url('stok/tambah/' . $p['id']) . '" class="baris g8">' . csrf_field()
    . '<input class="in bulat" name="jumlah" type="number" min="1" max="100000" inputmode="numeric" required placeholder="' . ($hp ? 'Jumlah stok masuk' : '0') . '"'
    . ' aria-label="Jumlah stok masuk ' . esc($p['nama'], 'attr') . '" style="' . ($hp ? 'height:44px;background:var(--bg)' : 'width:92px;height:38px;padding:0 12px') . '">'
    . '<button class="bt ' . ($hp ? 's' : 'xs') . '" type="submit" style="' . ($hp ? 'height:44px' : 'height:38px') . '">' . ikon('plus', 14, 2.6) . ' Tambah</button></form>';
?>
<?= $this->section('content') ?>
<div class="judul-l lp">
    <div><h1>Stok Barang</h1><p class="mu"><?= $jumlah ?> produk · <?= $restok ?> perlu restok · ketik jumlah barang yang baru datang, lalu tekan Tambah</p></div>
</div>
<div class="baris g10 bungkus" style="margin:4px 0 16px">
    <form class="cari" action="<?= site_url('stok') ?>" method="get" role="search" style="height:46px;flex:1;max-width:360px;min-width:220px">
        <?= ikon('search', 18) ?><input type="search" name="cari" value="<?= esc($cari) ?>" aria-label="Cari produk" placeholder="Cari produk, kode, atau kategori">
        <?php if ($saring !== 'semua'): ?><input type="hidden" name="saring" value="<?= esc($saring, 'attr') ?>"><?php endif; ?>
    </form>
    <div class="baris-chip">
        <a class="ch <?= $saring === 'semua' ? 'on' : '' ?>" href="<?= $url('semua') ?>">Semua</a>
        <a class="ch <?= $saring === 'restok' ? 'on' : '' ?>" href="<?= $url('restok') ?>">Perlu restok<?= $restok ? ' (' . $restok . ')' : '' ?></a>
        <a class="ch <?= $saring === 'habis' ? 'on' : '' ?>" href="<?= $url('habis') ?>">Habis<?= $habis ? ' (' . $habis . ')' : '' ?></a>
    </div>
</div>
<?php if ($cari !== ''): ?><p class="mu" style="margin:-6px 0 12px">Hasil untuk <b class="tx">"<?= esc($cari) ?>"</b> · <a href="<?= site_url('stok') . ($saring !== 'semua' ? '?saring=' . $saring : '') ?>">Hapus pencarian</a></p><?php endif; ?>

<?php if (! $produk): ?>
    <div class="kosong"><span class="lingkar"><?= ikon('layers', 42, 1.8) ?></span>
        <h2><?= $cari !== '' ? 'Produk tidak ditemukan' : ($saring === 'semua' ? 'Belum ada produk' : 'Semua stok aman') ?></h2>
        <p><?= $cari !== '' ? 'Periksa lagi nama atau kode yang diketik.' : ($saring === 'habis' ? 'Tidak ada produk yang stoknya habis.' : ($saring === 'restok' ? 'Tidak ada produk dengan stok ' . $batas . ' atau kurang.' : 'Produk baru ditambahkan admin lewat menu Produk.')) ?></p></div>
<?php else: ?>
    <div class="cd lp" style="overflow:hidden">
        <div class="gulir-x"><table class="tb">
            <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Stok sekarang</th><th>Tambah stok</th></tr></thead>
            <tbody>
            <?php foreach ($produk as $p): ?>
                <tr id="stok-<?= $p['id'] ?>">
                    <td><?= foto_produk($p, 48, 12, (int) $p['stok'] === 0) ?></td>
                    <td><b><?= esc($p['nama']) ?></b><div class="mu t12"><?= esc($p['kode']) ?> · per <?= esc($p['satuan']) ?></div></td>
                    <td><?= esc($p['kategori'] ?: '-') ?></td>
                    <td class="nowrap"><?= $stokSel($p) ?></td>
                    <td><?= $formStok($p, false) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>

    <div class="hp kol g12">
        <?php foreach ($produk as $p): $s = (int) $p['stok']; ?>
            <article class="cd p14 kol g10" id="stok-hp-<?= $p['id'] ?>">
                <div class="baris g12">
                    <?= foto_produk($p, 52, 14, $s === 0) ?>
                    <div class="isi1"><b class="lm"><?= esc($p['nama']) ?></b><div class="mu t12"><?= esc($p['kategori'] ?: 'Tanpa kategori') ?> · <?= esc($p['kode']) ?></div>
                        <div style="margin-top:3px"><?= $s === 0 ? '<span class="pl habis">Habis</span>' : ($s <= $batas ? '<span class="pl sisa">Sisa ' . $s . '</span>' : '<span class="mu t12">Stok <b class="tx">' . $s . '</b> ' . esc($p['satuan']) . '</span>') ?></div></div>
                </div>
                <?= $formStok($p, true) ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (session()->get('role') !== 'admin'): ?>
    <p class="mu t12" style="margin-top:14px">Mengubah harga, nama, atau menghapus produk dilakukan admin lewat menu Produk.</p>
<?php endif; ?>
<?= $this->endSection() ?>
