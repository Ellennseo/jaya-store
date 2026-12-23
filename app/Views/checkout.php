<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Halaman checkout: data pengiriman sebelum pesanan disimpan.
 * Data dari Keranjang::form(): $items, $total, $ongkirTetap, $namaDefault.
 * Dikirim ke Keranjang::checkout() (POST keranjang/checkout).
 */
$rupiah = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$metode = old('metode', 'antar');
$ongkir = $metode === 'antar' ? $ongkirTetap : 0;
?>

<h1 class="h4 mb-1">Checkout</h1>
<p class="text-muted mb-4">Lengkapi data penerima. Pembayaran dilakukan di tempat (COD).</p>

<form method="post" action="<?= site_url('keranjang/checkout') ?>" id="form-checkout" novalidate>
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <fieldset class="mb-4">
                        <legend class="form-label fs-6 mb-2">Cara penerimaan</legend>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="metode" id="metode-antar" value="antar"
                                       data-ongkir="<?= (int) $ongkirTetap ?>" <?= $metode === 'antar' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-success w-100 text-start py-2" for="metode-antar">
                                    <i class="bi bi-truck me-1"></i> Diantar
                                    <span class="d-block small fw-normal">Ongkir <?= $rupiah($ongkirTetap) ?></span>
                                </label>
                            </div>
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="metode" id="metode-ambil" value="ambil"
                                       data-ongkir="0" <?= $metode === 'ambil' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-success w-100 text-start py-2" for="metode-ambil">
                                    <i class="bi bi-shop me-1"></i> Ambil sendiri
                                    <span class="d-block small fw-normal">Tanpa ongkir, dapat kode pengambilan</span>
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_penerima" class="form-label">Nama penerima</label>
                            <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" maxlength="100"
                                   required autocomplete="name" value="<?= esc(old('nama_penerima', $namaDefault ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="tel" class="form-control" id="no_hp" name="no_hp" minlength="9" maxlength="16"
                                   required autocomplete="tel" inputmode="tel" placeholder="08xxxxxxxxxx"
                                   value="<?= esc(old('no_hp')) ?>">
                        </div>

                        <div class="col-12" id="blok-alamat"<?= $metode === 'ambil' ? ' hidden' : '' ?>>
                            <label for="alamat" class="form-label">Alamat lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="500"
                                      autocomplete="street-address"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, patokan"><?= esc(old('alamat')) ?></textarea>
                            <div class="form-text">Wajib diisi kalau pesanan diantar.</div>
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label">Catatan <span class="fw-normal text-muted">(boleh kosong)</span></label>
                            <input type="text" class="form-control" id="catatan" name="catatan" maxlength="255"
                                   placeholder="Misalnya: titip di warung sebelah" value="<?= esc(old('catatan')) ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="uang_disiapkan" class="form-label">Uang yang disiapkan <span class="fw-normal text-muted">(boleh kosong)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="uang_disiapkan" name="uang_disiapkan"
                                       min="1" step="1" inputmode="numeric" value="<?= esc(old('uang_disiapkan')) ?>">
                            </div>
                            <div class="form-text">Supaya kembaliannya bisa kami siapkan.</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h6 mb-3">Ringkasan pesanan</h2>
                    <ul class="list-unstyled mb-3">
                        <?php foreach ($items as $it): $p = $it['produk']; ?>
                            <li class="d-flex justify-content-between gap-3 mb-2">
                                <span><?= (int) $it['jumlah'] ?>× <?= esc($p['nama']) ?></span>
                                <span class="text-nowrap"><?= $rupiah($it['subtotal']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Subtotal</span><span><?= $rupiah($total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkir</span><span id="teks-ongkir"><?= $rupiah($ongkir) ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total bayar</span><span id="teks-total"><?= $rupiah($total + $ongkir) ?></span>
                    </div>
                    <p class="small text-muted mt-2 mb-4">Bayar di tempat (COD) saat barang diterima atau diambil.</p>

                    <button type="submit" class="btn btn-success w-100 py-2">Pesan sekarang</button>
                    <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-secondary w-100 mt-2">Kembali ke keranjang</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Sembunyikan alamat dan hitung ulang total saat cara penerimaan diganti.
// Tanpa JavaScript form tetap berfungsi: server yang menentukan ongkir.
(function () {
    var subtotal = <?= json_encode((float) $total) ?>;
    var blok     = document.getElementById('blok-alamat');
    var alamat   = document.getElementById('alamat');
    var teksOng  = document.getElementById('teks-ongkir');
    var teksTot  = document.getElementById('teks-total');
    var rupiah   = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

    function perbarui() {
        var pilih  = document.querySelector('input[name="metode"]:checked');
        var antar  = pilih && pilih.value === 'antar';
        var ongkir = pilih ? Number(pilih.dataset.ongkir) : 0;
        blok.hidden     = !antar;
        alamat.required = antar;
        teksOng.textContent = rupiah(ongkir);
        teksTot.textContent = rupiah(subtotal + ongkir);
    }
    document.querySelectorAll('input[name="metode"]').forEach(function (el) {
        el.addEventListener('change', perbarui);
    });
    perbarui();
})();
</script>
<?= $this->endSection() ?>