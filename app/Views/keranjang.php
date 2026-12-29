<?php
/**
 * Keranjang belanja. Jumlah tersimpan setiap kali tombol - / + ditekan.
 * @var array $items  [['produk' => [...], 'jumlah' => n, 'subtotal' => x], ...]
 * @var float $total
 * @var array $sering produk yang sering dibeli (untuk keranjang kosong)
 */
$barang   = array_sum(array_column($items, 'jumlah'));
$terhapus = session()->getFlashdata('terhapus');
$this->extend('layouts/main');

$tombolKosong = $items ? '<form method="post" action="' . site_url('keranjang/kosongkan') . '" data-konfirm="Kosongkan keranjang?" data-konfirm-teks="' . count($items) . ' produk dihapus dari keranjang." data-konfirm-ya="Ya, kosongkan" data-konfirm-ikon="bag">'
    . csrf_field() . '<button type="submit" class="ik koral" aria-label="Kosongkan keranjang">' . ikon('trash', 19) . '</button></form>' : 'kosong';
$this->setVar('kepala', [
    'judul' => 'Keranjang', 'sub' => $items ? count($items) . ' produk · ' . $barang . ' barang' : 'Belum ada barang',
    'kiri' => 'back', 'kembali' => site_url('/'), 'labelKembali' => 'Kembali ke katalog', 'kanan' => $tombolKosong,
    'tab' => 'Keranjang', 'menu' => '', 'tanpaTab' => (bool) $items,
    'gayaBody' => $items ? '--toast-bawah:176px' : '',
]);

/** Pengatur jumlah satu produk (tombol - / + mengirim form). */
$pengatur = static function (array $it, bool $besar = false): string {
    $p = $it['produk'];
    $n = $it['jumlah'];
    $maks = $n >= (int) $p['stok'];
    $nama = esc($p['nama'], 'attr');
    $kurang = $n === 1
        ? '<button type="submit" name="ubah" value="-1" class="hapus" aria-label="Hapus ' . $nama . '">' . ikon('trash', 15, 2.2) . '</button>'
        : '<button type="submit" name="ubah" value="-1" aria-label="Kurangi ' . $nama . '">' . ikon('minus', 15, 2.4) . '</button>';

    return '<form method="post" action="' . site_url('keranjang/ubah/' . $p['id']) . '" class="sp' . ($besar ? ' h44' : '') . '">' . csrf_field()
        . $kurang . '<input class="n js-ketik" type="number" name="jumlah" inputmode="numeric" min="0" max="' . (int) $p['stok'] . '" value="' . $n . '" data-awal="' . $n . '" aria-label="Jumlah ' . $nama . ', bisa diketik">'
        . '<button type="submit" name="ubah" value="1" class="ad" aria-label="Tambah ' . $nama . '"' . ($maks ? ' disabled title="Sesuai stok"' : '') . ' data-getar>' . ikon('plus', 15, 2.4) . '</button></form>';
};
$hapus = static fn (array $p, string $kelas, string $isi): string => '<form method="post" action="' . site_url('keranjang/hapus/' . $p['id']) . '">' . csrf_field()
    . '<button type="submit" class="' . $kelas . '" aria-label="Hapus ' . esc($p['nama'], 'attr') . '">' . $isi . '</button></form>';
?>
<?= $this->section('content') ?>

<?php if (! $items): ?>
    <h1 class="t32 lp" style="margin-bottom:4px">Keranjang Belanja</h1>
    <div class="kosong">
        <span class="lingkar"><?= ikon('bag', 42, 1.8) ?></span>
        <h2>Keranjang masih kosong</h2>
        <p>Pilih kebutuhan dapur dulu. Harga dan stok yang tampil selalu yang terbaru.</p>
        <a class="bt" href="<?= site_url('/') ?>" style="margin-top:6px"><?= ikon('home', 16) ?> Lihat katalog</a>
    </div>
    <?php if ($sering): ?>
        <div class="rw" style="padding:22px 0 10px"><h2 class="t16">Sering dibeli</h2></div>
        <div class="daftar-produk">
            <?php foreach ($sering as $p): $stok = (int) $p['stok']; ?>
                <article class="kartu cd">
                    <?= foto_produk($p, 104, 18) ?>
                    <div class="badan">
                        <div class="rw atas" style="gap:6px"><h3><a href="<?= site_url('produk/' . $p['id']) ?>"><?= esc($p['nama']) ?></a></h3>
                            <span class="pl <?= $stok <= config('Toko')->batasStokMenipis ? 'sisa' : 'stok' ?>"><?= $stok <= config('Toko')->batasStokMenipis ? 'Sisa ' : 'Stok ' ?><?= $stok ?></span></div>
                        <div class="meta"><?= ikon('tag', 13) ?><?= esc($p['kategori'] ?: 'Lainnya') ?></div>
                        <div class="meta"><?= ikon('box', 13) ?>per <?= esc($p['satuan']) ?></div>
                        <div class="bawah"><b class="harga"><?= rupiah($p['harga']) ?></b><a class="bt xs tambah" href="<?= site_url('produk/' . $p['id']) ?>"><?= ikon('plus', 13, 2.6) ?> Tambah</a></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php else: ?>

    <!-- ===== HP ===== -->
    <div class="hp kol g12" style="padding:8px 0 190px">
        <?php foreach ($items as $it): $p = $it['produk']; ?>
            <div class="cd item-krj" id="item-<?= $p['id'] ?>">
                <?= foto_produk($p, 62, 16) ?>
                <div class="isi1 kol g8">
                    <div class="rw atas">
                        <div><a class="lm b8 t15" style="text-decoration:none" href="<?= site_url('produk/' . $p['id']) ?>"><?= esc($p['nama']) ?></a><div class="mu t12"><?= rupiah($p['harga']) ?> / <?= esc($p['satuan']) ?></div></div>
                        <?= $hapus($p, 'hapus-teks', ikon('trash', 14) . 'Hapus') ?>
                    </div>
                    <div class="rw">
                        <div style="width:118px"><?= $pengatur($it) ?></div>
                        <div class="kanan"><div class="mu t11">Subtotal</div><div class="b8"><?= rupiah($it['subtotal']) ?></div></div>
                    </div>
                    <?php if ($it['jumlah'] >= (int) $p['stok']): ?><div class="t12 b7 koral">Maks. <?= (int) $p['stok'] ?>, sesuai stok</div><?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="info-lime"><?= ikon('info', 16) ?>Ongkir dihitung di langkah berikutnya. Bayar di tempat (COD).</div>
    </div>
    <div class="lembar-bawah hp">
        <div class="rw" style="margin-bottom:12px"><span class="mu">Total · <?= $barang ?> barang</span><b class="t20"><?= rupiah($total) ?></b></div>
        <a class="geser butuh-internet" href="<?= site_url('keranjang/checkout') ?>" data-getar><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Lanjut checkout</span><span class="panah" aria-hidden="true">› › ›</span></a>
    </div>

    <!-- ===== Laptop ===== -->
    <div class="lp">
        <div class="rw" style="align-items:flex-end;margin-bottom:18px">
            <div><h1 class="t32">Keranjang Belanja</h1><p class="mu" style="margin-top:4px"><?= count($items) ?> produk · <?= $barang ?> barang</p></div>
            <span class="mu baris g6"><?= ikon('check', 15) ?> Jumlah tersimpan otomatis setiap kali diubah</span>
        </div>
        <div class="dua-kolom">
            <div class="kol g12">
                <?php foreach ($items as $it): $p = $it['produk']; ?>
                    <div class="cd baris-krj-l" id="item-l-<?= $p['id'] ?>">
                        <?= foto_produk($p, 72, 18) ?>
                        <div><a class="lm b8 t16" style="text-decoration:none" href="<?= site_url('produk/' . $p['id']) ?>"><?= esc($p['nama']) ?></a>
                            <div class="mu t12"><?= rupiah($p['harga']) ?> / <?= esc($p['satuan']) ?> · stok <?= (int) $p['stok'] ?></div>
                            <?php if ($it['jumlah'] >= (int) $p['stok']): ?><div class="t12 b7 koral">Maks. <?= (int) $p['stok'] ?>, sesuai stok</div><?php endif; ?></div>
                        <?= $pengatur($it, true) ?>
                        <b class="kanan t17"><?= rupiah($it['subtotal']) ?></b>
                        <?= $hapus($p, 'bt xs d', ikon('trash', 14) . ' Hapus') ?>
                    </div>
                <?php endforeach; ?>
                <div class="rw" style="margin-top:6px">
                    <a class="bt o" href="<?= site_url('/') ?>"><?= ikon('back', 16) ?> Lanjut belanja</a>
                    <form method="post" action="<?= site_url('keranjang/kosongkan') ?>" data-konfirm="Kosongkan keranjang?" data-konfirm-teks="<?= count($items) ?> produk dihapus dari keranjang." data-konfirm-ya="Ya, kosongkan" data-konfirm-ikon="bag">
                        <?= csrf_field() ?><button type="submit" class="bt d"><?= ikon('trash', 16) ?> Kosongkan keranjang</button>
                    </form>
                </div>
            </div>
            <aside class="cd ringkasan-l">
                <h2 class="t20">Ringkasan</h2>
                <div class="rw"><span class="mu">Subtotal (<?= $barang ?> barang)</span><b><?= rupiah($total) ?></b></div>
                <div class="rw"><span class="mu">Ongkir</span><span class="mu">Dihitung saat checkout</span></div>
                <hr class="dv">
                <div class="rw"><b>Total</b><b class="lm t30"><?= rupiah($total) ?></b></div>
                <a class="geser butuh-internet" href="<?= site_url('keranjang/checkout') ?>"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Lanjut checkout</span><span class="panah" aria-hidden="true">› › ›</span></a>
                <div class="info-lime t13">Bayar di tempat (COD) saat barang diterima atau diambil.</div>
            </aside>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
/* Jumlah di keranjang bisa diketik langsung, lalu tersimpan saat menekan Enter atau pindah kolom. */
[].forEach.call(document.querySelectorAll('.js-ketik'), function (kotak) {
    var form = kotak.form;
    function kirim() {
        var awal = Number(kotak.dataset.awal), maks = Number(kotak.max);
        var v = parseInt(kotak.value, 10);
        if (kotak.value.trim() === '' || isNaN(v) || v < 0) { kotak.value = awal; return; }
        if (v > maks) { v = maks; kotak.value = maks; window.JayaToast && window.JayaToast('Jumlah disesuaikan dengan stok: ' + maks, { ikon: 'warn' }); }
        if (v === awal) { return; }
        if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
    }
    kotak.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); kirim(); } });
    kotak.addEventListener('change', kirim);
    kotak.addEventListener('focus', function () { kotak.select(); });
});
</script>
<?= $this->endSection() ?>

<?= $this->section('toast') ?>
<?php if (is_array($terhapus)): ?>
    <div hidden data-toast="<?= esc($terhapus['nama'] . ' dihapus', 'attr') ?>" data-ikon="trash">
        <form method="post" action="<?= site_url('keranjang/urungkan') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="produk_id" value="<?= (int) $terhapus['id'] ?>">
            <input type="hidden" name="jumlah" value="<?= (int) $terhapus['jumlah'] ?>">
            <button type="submit">Urungkan</button>
        </form>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>