<?php
/**
 * Detail satu produk: foto besar, harga, stok, keterangan, produk lain, dan tombol tambah ke keranjang.
 * @var array $p
 * @var array $mirip
 * @var int   $diKeranjang
 */
$role   = session()->get('logged_in') ? session()->get('role') : 'tamu';
$stok   = (int) $p['stok'];
$maks   = max(0, $stok - $diKeranjang);
$habis  = $stok < 1;
$batas  = config('Toko')->batasStokMenipis;
$pill   = $habis ? ['habis', 'Habis'] : ($stok <= $batas ? ['sisa', 'Sisa ' . $stok] : ['stok', 'Stok ' . $stok]);
$bisa   = toko_status()['bisa_pesan'];
$nKrj   = array_sum(session()->get('keranjang') ?? []);
$this->extend('layouts/main');
$kanan = $role === 'pelanggan'
    ? '<a class="ik" href="' . site_url('keranjang') . '" aria-label="Keranjang, ' . $nKrj . ' barang">' . ikon('bag', 19) . ($nKrj ? '<span class="badge">' . $nKrj . '</span>' : '') . '</a>'
    : 'tema';
$this->setVar('kepala', ['judul' => 'Detail produk', 'kiri' => 'back', 'kembali' => site_url('/') . '#produk-' . $p['id'], 'labelKembali' => 'Kembali ke katalog',
    'kanan' => $kanan, 'tab' => 'Katalog', 'menu' => 'Katalog', 'tanpaTab' => true, 'cari' => true, 'gayaBody' => '--toast-bawah:100px']);

/** Form tambah ke keranjang (pengatur jumlah + tombol). */
$formBeli = static function (bool $hp) use ($p, $role, $maks, $habis, $bisa) {
    if ($role !== 'pelanggan' && $role !== 'tamu') {
        return '';
    }
    $nama = esc($p['nama'], 'attr');
    if ($role === 'tamu') {
        return '<a class="bt w" href="' . site_url('login') . '" style="height:var(--ta);flex:1">' . ikon('user', 16) . ' Masuk untuk memesan</a>';
    }
    if ($habis || $maks < 1 || ! $bisa) {
        $teks = $habis ? 'Stok habis' : ($maks < 1 ? 'Semua stok sudah di keranjang' : 'Toko tutup sementara');

        return '<button class="bt x w" type="button" disabled style="height:var(--ta);flex:1">' . $teks . '</button>';
    }

    return '<form method="post" action="' . site_url('keranjang/tambah/' . $p['id']) . '" class="js-beli baris g10" style="flex:1;width:100%" data-harga="' . (float) $p['harga'] . '" data-maks="' . $maks . '">'
        . csrf_field()
        . '<div class="spk"><button type="button" class="js-kurang" aria-label="Kurangi ' . $nama . '" disabled>' . ikon('minus', 16, 2.4) . '</button>'
        . '<input class="js-n" type="number" name="jumlah" inputmode="numeric" min="1" max="' . $maks . '" value="1" aria-label="Jumlah ' . $nama . ', bisa diketik"><button type="button" class="ad js-tambah" aria-label="Tambah ' . $nama . '"' . ($maks <= 1 ? ' disabled' : '') . '>' . ikon('plus', 16, 2.4) . '</button></div>'
        . '<button type="submit" class="bt butuh-internet" style="flex:1;height:var(--ta);padding:0 12px" data-getar>' . ikon('bag', 16) . ' Tambah · <span class="js-total">' . rupiah($p['harga']) . '</span></button></form>';
};
?>
<?= $this->section('content') ?>
<a class="kembali-l lp" href="<?= site_url('/') ?>" style="margin-bottom:12px"><?= ikon('back', 14) ?> Katalog</a>
<div class="detail-produk">
    <div class="foto-besar"><?= foto_produk($p, 520, 28, $habis) ?></div>
    <div class="kol g8">
        <div class="rw atas"><h1 class="t24 lm"><?= esc($p['nama']) ?></h1><span class="pl <?= $pill[0] ?>" style="margin-top:4px"><?= $pill[1] ?></span></div>
        <div class="baris g6" style="align-items:baseline"><b class="t26"><?= rupiah($p['harga']) ?></b><span class="mu">/ <?= esc($p['satuan']) ?></span></div>
        <?php if ($diKeranjang > 0): ?>
            <div class="t13 b7 lm baris g6"><?= ikon('check', 14, 2.6) ?><?= $diKeranjang ?> sudah di keranjang</div>
        <?php endif; ?>
        <div class="lp" style="margin:10px 0 6px;max-width:420px"><?= $formBeli(false) ?></div>
        <section class="cd p16 kol g10" style="margin-top:6px">
            <h2 class="t15">Tentang produk</h2>
            <?php if (! empty($p['deskripsi'])): ?><p class="t14"><?= nl2br(esc($p['deskripsi'])) ?></p><?php endif; ?>
            <div class="rw t14"><span class="mu">Kategori</span><b><?= esc($p['kategori'] ?: 'Lainnya') ?></b></div>
            <div class="rw t14"><span class="mu">Satuan</span><b><?= esc($p['satuan']) ?></b></div>
            <div class="rw t14"><span class="mu">Kode</span><b><?= esc($p['kode']) ?></b></div>
            <div class="rw t14"><span class="mu">Maksimal beli</span><b><?= $habis ? 'Stok habis' : $stok . ' ' . esc($p['satuan']) . ' (sesuai stok)' ?></b></div>
        </section>
    </div>
</div>

<?php if ($mirip): ?>
    <div class="rw" style="padding:18px 0 10px"><h2 class="t16">Produk lain</h2></div>
    <div class="mirip">
        <?php foreach ($mirip as $m): ?>
            <a class="cd" href="<?= site_url('produk/' . $m['id']) ?>">
                <?= foto_produk($m, 128, 14) ?>
                <b class="t13 lm"><?= esc($m['nama']) ?></b><b class="t14"><?= rupiah($m['harga']) ?></b>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<div class="hp" style="height:90px"></div>

<?php if ($formBeli(true) !== ''): ?>
    <div class="bar-beli kc hp"><?= $formBeli(true) ?></div>
<?php endif; ?>
<style>
    .detail-produk { display: grid; gap: 16px; }
    .detail-produk .foto-besar .foto { width: 100% !important; height: auto !important; aspect-ratio: 1; }
    .detail-produk .foto-besar .tile svg { width: 46%; height: 46%; }
    @media (min-width: 992px) { .detail-produk { grid-template-columns: minmax(0, 520px) minmax(0, 1fr); gap: 32px; align-items: start; } .mirip { margin: 0; padding: 0 0 4px; } }
    @media (max-width: 991.98px) { .detail-produk .foto-besar { padding-top: 4px; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
[].forEach.call(document.querySelectorAll('.js-beli'), function (f) {
    var n = 1, maks = Number(f.dataset.maks), harga = Number(f.dataset.harga);
    var kotakN = f.querySelector('.js-n');
    function gambar() {
        if (document.activeElement !== kotakN) { kotakN.value = n; }
        f.querySelector('.js-kurang').disabled = n <= 1;
        f.querySelector('.js-tambah').disabled = n >= maks;
        f.querySelector('.js-total').textContent = 'Rp ' + (n * harga).toLocaleString('id-ID');
    }
    f.querySelector('.js-kurang').addEventListener('click', function () { if (n > 1) { n--; gambar(); } });
    f.querySelector('.js-tambah').addEventListener('click', function () { if (n < maks) { n++; gambar(); } });
    // Jumlah bisa diketik langsung; lebih dari stok otomatis jadi jumlah maksimal
    kotakN.addEventListener('input', function () {
        var v = parseInt(kotakN.value, 10);
        if (isNaN(v) || v < 1) { return; }
        if (v > maks) { v = maks; kotakN.value = maks; }
        n = v; gambar();
    });
    kotakN.addEventListener('change', function () {
        var v = parseInt(kotakN.value, 10);
        n = isNaN(v) || v < 1 ? (n || 1) : Math.min(v, maks);
        kotakN.value = n; gambar();
    });
    kotakN.addEventListener('focus', function () { kotakN.select(); });
});
</script>
<?= $this->endSection() ?>