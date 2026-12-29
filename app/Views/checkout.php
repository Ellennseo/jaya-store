<?php
/**
 * Checkout: cara terima, data penerima, ringkasan, lalu "Pesan sekarang".
 * @var array $items
 * @var float $total
 * @var int   $ongkir  ongkir kalau diantar (sudah memperhitungkan gratis ongkir)
 * @var bool  $antar   pengantaran sedang diterima
 * @var array $user
 * @var array $alamat  alamat tersimpan (utama di atas)
 */
$metode   = old('metode') ?: ($antar ? 'antar' : 'ambil');
$utama    = $alamat[0]['isi'] ?? '';
$errors   = flash_errors();
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Checkout', 'sub' => 'Bayar di tempat (COD)', 'kiri' => 'back', 'kembali' => site_url('keranjang'), 'labelKembali' => 'Kembali ke keranjang',
    'kanan' => 'kosong', 'tab' => 'Keranjang', 'menu' => '', 'tanpaTab' => true, 'errorSendiri' => true]);
?>
<?= $this->section('content') ?>
<div class="lp" style="margin-bottom:18px">
    <a class="kembali-l" href="<?= site_url('keranjang') ?>"><?= ikon('back', 14) ?> Keranjang</a>
    <h1 class="t32" style="margin-top:8px">Checkout</h1>
    <p class="mu" style="margin-top:4px">Bayar di tempat (COD) saat barang diterima atau diambil.</p>
</div>

<?php if ($errors): ?>
    <div class="kotak-peringatan" role="alert" style="margin:4px 0 14px"><?= ikon('warn', 20, 2.2) ?><div><b class="judul">Periksa lagi isian di bawah</b><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div>
<?php endif; ?>

<form method="post" action="<?= site_url('keranjang/checkout') ?>" id="formCheckout" class="dua-kolom" style="padding-bottom:24px" novalidate>
    <?= csrf_field() ?>
    <div class="kol g14">
        <section class="cd p16 kol g10">
            <h2 class="t15">Cara menerima pesanan</h2>
            <label class="opsi">
                <input type="radio" name="metode" value="antar" <?= $metode === 'antar' ? 'checked' : '' ?> <?= $antar ? '' : 'disabled' ?>>
                <span class="bulat"></span><?= ikon('truck', 22) ?>
                <span class="isi1"><b style="display:block">Diantar</b><span class="ket"><?= ! $antar ? 'Pengantaran sedang libur' : ($ongkir === 0 ? 'Gratis ongkir untuk belanja ini' : 'Ongkir ' . rupiah($ongkir) . ' · maksimal ' . (int) toko('jarak_maks') . ' km') ?></span></span>
            </label>
            <label class="opsi">
                <input type="radio" name="metode" value="ambil" <?= $metode === 'ambil' ? 'checked' : '' ?>>
                <span class="bulat"></span><?= ikon('store', 22) ?>
                <span class="isi1"><b style="display:block">Ambil di toko</b><span class="ket">Tanpa ongkir, dapat kode pengambilan</span></span>
            </label>
        </section>

        <section class="cd p16 kol g12">
            <h2 class="t15">Data penerima</h2>
            <?= isian(['nama' => 'nama_penerima', 'label' => 'Nama penerima', 'nilai' => old('nama_penerima') ?? $user['nama'], 'wajib' => true, 'attr' => ' autocomplete="name"']) ?>
            <?= isian(['nama' => 'no_hp', 'label' => 'Nomor HP', 'tipe' => 'tel', 'ph' => '08xxxxxxxxxx', 'nilai' => old('no_hp') ?? tampil_hp($user['no_hp'] ?? ''), 'wajib' => true, 'attr' => ' autocomplete="tel" inputmode="tel"']) ?>
            <div id="bagianAlamat" class="kol g8" <?= $metode === 'antar' ? '' : 'hidden' ?>>
                <?= isian(['nama' => 'alamat', 'label' => 'Alamat lengkap', 'tipe' => 'textarea', 'ph' => 'Nama jalan, nomor rumah, RT/RW, patokan', 'nilai' => old('alamat') ?? $utama, 'petunjuk' => 'Wajib diisi kalau pesanan diantar.', 'attr' => ' autocomplete="street-address"']) ?>
                <?php if (count($alamat) > 1): ?>
                    <div class="baris g6 bungkus" role="group" aria-label="Pakai alamat tersimpan">
                        <?php foreach ($alamat as $a): ?>
                            <button type="button" class="ch" data-isi-alamat="<?= esc($a['isi'], 'attr') ?>"><?= ikon('pin', 14) ?> <?= esc($a['label']) ?></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <label class="cek t13"><input type="checkbox" name="simpan_alamat" value="1" <?= $alamat ? '' : 'checked' ?>> Simpan alamat ini ke akun</label>
            </div>
            <?= isian(['nama' => 'catatan', 'label' => 'Catatan (boleh kosong)', 'ph' => 'Misalnya: titip di warung sebelah']) ?>
            <?= isian(['nama' => 'uang_disiapkan', 'label' => 'Uang yang disiapkan (boleh kosong)', 'ph' => 'Rp', 'petunjuk' => 'Supaya kembaliannya bisa disiapkan.', 'attr' => ' inputmode="numeric"']) ?>
        </section>
    </div>

    <aside class="cd p16 kol g8 ringkasan-l" style="padding:16px">
        <h2 class="t15" style="margin-bottom:4px">Ringkasan pesanan</h2>
        <?php foreach ($items as $it): ?>
            <div class="rw"><span><?= esc($it['produk']['nama']) ?> <span class="mu">× <?= $it['jumlah'] ?></span></span><span class="nowrap"><?= rupiah($it['subtotal']) ?></span></div>
        <?php endforeach; ?>
        <div class="rw"><span class="mu">Ongkir</span><span id="teksOngkir"><?= $metode === 'antar' ? rupiah($ongkir) : rupiah(0) ?></span></div>
        <hr class="dv" style="margin:4px 0">
        <div class="rw"><b>Total bayar</b><b class="lm t22" id="teksTotal"><?= rupiah($total + ($metode === 'antar' ? $ongkir : 0)) ?></b></div>
        <div class="mu t12" id="teksKembalian" hidden></div>
        <div style="margin-top:8px">
            <button type="submit" class="geser butuh-internet" data-getar><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Pesan sekarang</span><span class="panah" aria-hidden="true">› › ›</span></button>
        </div>
        <a class="bt o w" href="<?= site_url('keranjang') ?>" style="margin-top:4px">Kembali ke keranjang</a>
    </aside>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var subtotal = <?= json_encode((float) $total) ?>, ongkir = <?= json_encode((int) $ongkir) ?>;
    var f = document.getElementById('formCheckout');
    var alamat = document.getElementById('bagianAlamat');
    var uang = f.querySelector('[name="uang_disiapkan"]');
    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
    function hitung() {
        var antar = (f.querySelector('[name="metode"]:checked') || {}).value === 'antar';
        var total = subtotal + (antar ? ongkir : 0);
        alamat.hidden = !antar;
        document.getElementById('teksOngkir').textContent = rupiah(antar ? ongkir : 0);
        document.getElementById('teksTotal').textContent = rupiah(total);
        var u = Number((uang.value || '').replace(/\D/g, ''));
        var k = document.getElementById('teksKembalian');
        k.hidden = !u;
        if (u) { k.textContent = u >= total ? 'Kembalian ' + rupiah(u - total) + ' disiapkan.' : 'Uang yang disiapkan kurang ' + rupiah(total - u) + '.'; k.className = u >= total ? 'mu t12' : 't12 b7 koral'; }
    }
    f.addEventListener('change', hitung);
    uang.addEventListener('input', function () {
        var d = uang.value.replace(/\D/g, '');
        uang.value = d ? Number(d).toLocaleString('id-ID') : '';
        hitung();
    });
    [].forEach.call(document.querySelectorAll('[data-isi-alamat]'), function (b) {
        b.addEventListener('click', function () { f.querySelector('[name="alamat"]').value = b.getAttribute('data-isi-alamat'); });
    });
    hitung();
})();
</script>
<?= $this->endSection() ?>