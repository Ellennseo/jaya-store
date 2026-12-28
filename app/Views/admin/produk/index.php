<?php
/**
 * Kelola produk dan stok (admin).
 * @var array  $produk
 * @var string $saring  semua | restok | tersembunyi
 * @var string $cari
 * @var int    $batas
 * @var int    $jumlah
 * @var int    $restok
 * @var int    $tersembunyi
 */
$this->extend('layouts/main');
$tambahHp = '<a class="ik lime" href="' . site_url('admin/produk/tambah') . '" aria-label="Tambah produk">' . ikon('plus', 19, 2.4) . '</a>';
$this->setVar('kepala', ['judul' => 'Kelola Produk', 'sub' => $jumlah . ' produk · ' . $restok . ' perlu restok', 'kanan' => $tambahHp, 'tab' => 'Produk', 'menu' => 'Produk', 'atas' => true]);
$url = static fn (string $s): string => site_url('admin/produk') . ($s === 'semua' ? '' : '?saring=' . $s);
$stokSel = static function (array $p) use ($batas): string {
    $s = (int) $p['stok'];
    if ($s === 0) { return '<span class="pl habis">Habis</span>'; }
    if ($s <= $batas) { return '<span class="pl sisa">' . $s . ' · menipis</span>'; }
    return '<b>' . $s . '</b> <span class="mu t12">' . esc($p['satuan']) . '</span>';
};
$hapusAttr = static fn (array $p): string => ' data-konfirm="Hapus produk &quot;' . esc($p['nama'], 'attr') . '&quot;?" data-konfirm-ikon="trash" data-konfirm-ya="Ya, hapus"'
    . ' data-konfirm-teks="' . ((int) $p['dipesan'] > 0 ? 'Produk ini pernah dipesan, jadi akan disembunyikan dari katalog supaya riwayat dan laporan tetap utuh.' : 'Produk dan fotonya dihapus permanen.') . '"';
?>
<?= $this->section('content') ?>
<div class="judul-l lp">
    <div><h1>Kelola Produk</h1><p class="mu"><?= $jumlah ?> produk · <?= $restok ?> perlu restok</p></div>
    <div class="baris g10"><a class="bt o" href="<?= site_url('admin/kategori') ?>"><?= ikon('tag', 17) ?> Kelola kategori</a><a class="bt" href="<?= site_url('admin/produk/tambah') ?>"><?= ikon('plus', 17, 2.4) ?> Tambah produk</a></div>
</div>
<div class="baris g10 bungkus" style="margin:4px 0 16px">
    <form class="cari lp" action="<?= site_url('admin/produk') ?>" method="get" role="search" style="width:320px;height:46px">
        <?= ikon('search', 18) ?><input type="search" name="cari" value="<?= esc($cari) ?>" aria-label="Cari produk" placeholder="Cari produk atau kode">
        <?php if ($saring !== 'semua'): ?><input type="hidden" name="saring" value="<?= esc($saring, 'attr') ?>"><?php endif; ?>
    </form>
    <div class="baris-chip">
        <a class="ch <?= $saring === 'semua' ? 'on' : '' ?>" href="<?= $url('semua') ?>">Semua</a>
        <a class="ch <?= $saring === 'restok' ? 'on' : '' ?>" href="<?= $url('restok') ?>">Perlu restok<?= $restok ? ' (' . $restok . ')' : '' ?></a>
        <?php if ($tersembunyi || $saring === 'tersembunyi'): ?><a class="ch <?= $saring === 'tersembunyi' ? 'on' : '' ?>" href="<?= $url('tersembunyi') ?>">Disembunyikan (<?= $tersembunyi ?>)</a><?php endif; ?>
    </div>
</div>

<?php if (! $produk): ?>
    <div class="kosong"><span class="lingkar"><?= ikon('box', 42, 1.8) ?></span>
        <h2><?= $cari !== '' ? 'Produk tidak ditemukan' : ($saring === 'restok' ? 'Semua stok aman' : 'Belum ada produk') ?></h2>
        <p><?= $saring === 'restok' ? 'Tidak ada produk dengan stok ' . $batas . ' atau kurang.' : 'Tambahkan produk supaya tampil di katalog.' ?></p>
        <a class="bt" href="<?= site_url('admin/produk/tambah') ?>" style="margin-top:6px"><?= ikon('plus', 16, 2.4) ?> Tambah produk</a></div>
<?php else: ?>
    <div class="cd lp" style="overflow:hidden">
        <div class="gulir-x"><table class="tb">
            <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Tambah stok</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($produk as $p): ?>
                <tr>
                    <td><?= foto_produk($p, 48, 12, (int) $p['stok'] === 0) ?></td>
                    <td><b><?= esc($p['nama']) ?></b><div class="mu t12"><?= esc($p['kode']) ?> · per <?= esc($p['satuan']) ?></div></td>
                    <td><?= esc($p['kategori'] ?: '-') ?></td>
                    <td class="nowrap"><?= rupiah($p['harga']) ?></td>
                    <td class="nowrap"><?= $stokSel($p) ?></td>
                    <td><form method="post" action="<?= site_url('admin/produk/stok/' . $p['id']) ?>" class="baris g6"><?= csrf_field() ?>
                        <input class="in bulat" name="jumlah" type="number" min="1" inputmode="numeric" aria-label="Tambah stok <?= esc($p['nama'], 'attr') ?>" placeholder="0" style="width:76px;height:36px;padding:0 12px" required>
                        <button class="bt xs o" type="submit"><?= ikon('plus', 13, 2.4) ?> Stok</button></form></td>
                    <td><div class="baris g6">
                        <a class="bt xs o" href="<?= site_url('admin/produk/edit/' . $p['id']) ?>"><?= ikon('edit', 13) ?> Ubah</a>
                        <?php if ($saring === 'tersembunyi'): ?>
                            <form method="post" action="<?= site_url('admin/produk/tampilkan/' . $p['id']) ?>"><?= csrf_field() ?><button class="bt xs" type="submit">Tampilkan lagi</button></form>
                        <?php else: ?>
                            <form method="post" action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>"<?= $hapusAttr($p) ?>><?= csrf_field() ?><button class="bt xs red" type="submit"><?= ikon('trash', 13) ?> Hapus</button></form>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>

    <div class="hp kol g12">
        <?php foreach ($produk as $p): $s = (int) $p['stok']; ?>
            <article class="cd p14 kol g10">
                <div class="baris g12">
                    <?= foto_produk($p, 52, 14, $s === 0) ?>
                    <div class="isi1"><b class="lm"><?= esc($p['nama']) ?></b><div class="mu t12"><?= esc($p['kategori'] ?: 'Tanpa kategori') ?> · <?= rupiah($p['harga']) ?></div>
                        <div style="margin-top:3px"><?= $s === 0 ? '<span class="pl habis">Habis</span>' : ($s <= $batas ? '<span class="pl sisa">Sisa ' . $s . '</span>' : '<span class="mu t12">Stok <b class="tx">' . $s . '</b> ' . esc($p['satuan']) . '</span>') ?></div></div>
                </div>
                <form method="post" action="<?= site_url('admin/produk/stok/' . $p['id']) ?>" class="baris g8"><?= csrf_field() ?>
                    <input class="in bulat" name="jumlah" type="number" min="1" inputmode="numeric" aria-label="Jumlah stok masuk <?= esc($p['nama'], 'attr') ?>" placeholder="Jumlah stok masuk" style="height:40px;background:var(--bg)" required>
                    <button class="bt s o" type="submit"><?= ikon('plus', 14, 2.4) ?> Stok</button></form>
                <div class="baris g8">
                    <a class="bt s o" href="<?= site_url('admin/produk/edit/' . $p['id']) ?>" style="flex:1"><?= ikon('edit', 14) ?> Ubah</a>
                    <?php if ($saring === 'tersembunyi'): ?>
                        <form method="post" action="<?= site_url('admin/produk/tampilkan/' . $p['id']) ?>" style="flex:1"><?= csrf_field() ?><button class="bt s w" type="submit">Tampilkan lagi</button></form>
                    <?php else: ?>
                        <form method="post" action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>" style="flex:1"<?= $hapusAttr($p) ?>><?= csrf_field() ?><button class="bt s red w" type="submit"><?= ikon('trash', 14) ?> Hapus</button></form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>