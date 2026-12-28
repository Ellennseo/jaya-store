<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $items  [['produk' => [...], 'jumlah' => n, 'subtotal' => x], ...]
 * @var float $total
 */
helper('produk');
$rp           = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$jumlahBarang = array_sum(array_column($items, 'jumlah'));
$terhapus     = session()->getFlashdata('terhapus');
?>
<?php if (empty($items)): ?>
    <div class="text-center mx-auto py-5" style="max-width: 420px">
        <div class="krj-kosong-ikon"><i class="bi bi-bag" aria-hidden="true"></i></div>
        <h1 class="h3 mt-4">Keranjang masih kosong</h1>
        <p class="text-muted">Pilih produk di katalog, atur jumlahnya, lalu masukkan ke keranjang.</p>
        <a href="<?= site_url('/') ?>" class="btn btn-success btn-lg w-100 mt-2">Mulai belanja</a>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 mb-md-4">
        <div>
            <h1 class="judul-hal">Keranjang Belanja</h1>
            <p class="text-muted mb-0"><?= count($items) ?> produk · <?= $jumlahBarang ?> barang</p>
        </div>
        <p class="text-muted small mb-0 d-none d-md-flex align-items-center gap-1">
            <i class="bi bi-check2" aria-hidden="true"></i>Jumlah tersimpan otomatis setiap kali diubah
        </p>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                <?php foreach ($items as $it): $p = $it['produk']; $stok = (int) $p['stok']; ?>
                    <div class="card krj-item" id="item-<?= (int) $p['id'] ?>">
                        <div class="krj-baris">
                            <div class="krj-foto tile <?= produk_warna((int) $p['id']) ?>"><?= produk_gambar($p) ?></div>

                            <div class="krj-info">
                                <div class="krj-nama"><?= esc($p['nama']) ?></div>
                                <div class="text-muted small"><?= $rp($p['harga']) ?> / <?= esc($p['satuan']) ?><span class="d-none d-md-inline"> · stok <?= $stok ?></span></div>
                            </div>

                            <form method="post" action="<?= site_url('keranjang/ubah/' . $p['id']) ?>" class="krj-jumlah krj-form" novalidate>
                                <?= csrf_field() ?>
                                <div class="stepper stepper-besar">
                                    <!-- Tombol tak terlihat: dipakai saat menekan Enter di kotak angka -->
                                    <button type="submit" name="ubah" value="0" class="visually-hidden" tabindex="-1">Simpan jumlah</button>
                                    <button type="submit" name="ubah" value="-1" class="stepper-btn"
                                            aria-label="Kurangi <?= esc($p['nama'], 'attr') ?>"><i class="bi bi-dash-lg"></i></button>
                                    <input type="number" name="jumlah" value="<?= (int) $it['jumlah'] ?>" min="0" max="<?= $stok ?>"
                                           inputmode="numeric" class="stepper-input js-auto" aria-label="Jumlah <?= esc($p['nama'], 'attr') ?>">
                                    <button type="submit" name="ubah" value="1" class="stepper-btn"
                                            aria-label="Tambah <?= esc($p['nama'], 'attr') ?>" <?= $it['jumlah'] >= $stok ? 'disabled' : '' ?>><i class="bi bi-plus-lg"></i></button>
                                </div>
                            </form>

                            <div class="krj-subtotal">
                                <div class="text-muted small d-md-none">Subtotal</div>
                                <strong><?= $rp($it['subtotal']) ?></strong>
                            </div>

                            <form method="post" action="<?= site_url('keranjang/hapus/' . $p['id']) ?>" class="krj-hapus krj-form">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-hapus" aria-label="Hapus <?= esc($p['nama'], 'attr') ?>">
                                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between gap-2 gap-md-3 mt-3 mt-md-4">
                <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary flex-fill flex-md-grow-0"><i class="bi bi-chevron-left me-1"></i>Lanjut belanja</a>
                <button type="button" class="btn btn-outline-secondary btn-kosongkan flex-fill flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalKosongkan">
                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Kosongkan<span class="d-none d-sm-inline"> keranjang</span>
                </button>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card krj-ringkas d-none d-lg-block">
                <div class="card-body">
                    <h2 class="h4 mb-1">Ringkasan</h2>
                    <div class="d-flex justify-content-between"><span>Subtotal (<?= $jumlahBarang ?> barang)</span><strong><?= $rp($total) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Ongkir</span><span class="text-muted">Dihitung saat checkout</span></div>
                    <div class="garis-putus"></div>
                    <div class="d-flex justify-content-between align-items-center"><strong>Total</strong><span class="krj-total"><?= $rp($total) ?></span></div>
                    <a href="<?= site_url('keranjang/checkout') ?>" class="btn btn-success btn-lg mt-1">Lanjut checkout <i class="bi bi-arrow-right ms-1"></i></a>
                    <div class="catatan">Bayar di tempat (COD) saat barang diterima atau diambil.</div>
                </div>
            </div>
            <div class="catatan d-lg-none">Ongkir dihitung di langkah berikutnya. Bayar di tempat (COD).</div>
        </div>
    </div>

    <!-- Jendela konfirmasi sebelum mengosongkan keranjang -->
    <div class="modal fade modal-krj" id="modalKosongkan" tabindex="-1" aria-labelledby="judulKosongkan" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="modal-krj-ikon"><i class="bi bi-trash3" aria-hidden="true"></i></div>
                    <h2 class="h4 mt-3 mb-2" id="judulKosongkan">Kosongkan keranjang?</h2>
                    <p class="text-muted mb-0">
                        Semua <strong><?= count($items) ?> produk (<?= $jumlahBarang ?> barang)</strong> akan dikeluarkan dari keranjang.
                        Langkah ini tidak bisa diurungkan.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">Tidak jadi</button>
                    <form method="post" action="<?= site_url('keranjang/kosongkan') ?>" class="m-0 flex-fill d-flex">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-hapus flex-fill">Ya, kosongkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="krj-ruang d-lg-none" aria-hidden="true"></div>
    <div class="krj-bar d-lg-none">
        <div>
            <div class="text-muted small">Total · <?= $jumlahBarang ?> barang</div>
            <strong class="fs-5 text-nowrap"><?= $rp($total) ?></strong>
        </div>
        <a href="<?= site_url('keranjang/checkout') ?>" class="btn btn-success">Lanjut checkout</a>
    </div>
<?php endif; ?>

<?php if (is_array($terhapus)): ?>
    <div class="krj-toast" id="krjToast" role="status">
        <span class="flex-grow-1"><?= esc($terhapus['nama']) ?> dihapus</span>
        <form method="post" action="<?= site_url('keranjang/urungkan') ?>" class="m-0">
            <?= csrf_field() ?>
            <input type="hidden" name="produk_id" value="<?= (int) $terhapus['id'] ?>">
            <input type="hidden" name="jumlah" value="<?= (int) $terhapus['jumlah'] ?>">
            <button type="submit">Urungkan</button>
        </form>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    (function () {
        // Jumlah langsung tersimpan saat angka diketik lalu pindah kolom
        document.querySelectorAll('.js-auto').forEach(function (input) {
            input.addEventListener('change', function () {
                if (input.form.requestSubmit) { input.form.requestSubmit(); } else { input.form.submit(); }
            });
        });

        // Cegah terkirim dua kali saat tombol ditekan cepat
        document.querySelectorAll('.krj-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (form.dataset.kirim) { e.preventDefault(); return; }
                form.dataset.kirim = '1';
            });
        });

        var toast = document.getElementById('krjToast');
        if (toast) { setTimeout(function () { toast.hidden = true; }, 10000); }
    })();
</script>
<?= $this->endSection() ?>