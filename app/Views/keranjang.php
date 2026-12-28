<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .krj-judul { font-size: clamp(1.8rem, 4vw, 2.4rem); font-weight: 800; margin: 0; }

    /* Satu baris produk: di laptop berjajar, di HP jadi dua baris */
    .krj-item { scroll-margin-top: 100px; }
    .krj-item .card-body { padding: 14px 16px; }
    .krj-baris {
        display: grid;
        grid-template-columns: 72px minmax(0, 1fr) 150px 130px auto;
        grid-template-areas: "foto info jumlah subtotal hapus";
        align-items: center;
        gap: 12px 18px;
    }
    .krj-foto {
        grid-area: foto; width: 72px; height: 72px; overflow: hidden;
        display: grid; place-items: center; font-size: 2rem;
        border: 2.5px solid #0B0B0B; border-radius: 10px;
    }
    .krj-foto img { width: 100%; height: 100%; object-fit: cover; }
    .krj-info { grid-area: info; min-width: 0; }
    .krj-nama { font-weight: 800; font-size: 1.05rem; }
    .krj-jumlah { grid-area: jumlah; margin: 0; }
    .krj-subtotal { grid-area: subtotal; text-align: right; font-weight: 800; font-size: 1.15rem; white-space: nowrap; }
    .krj-hapus { grid-area: hapus; margin: 0; }
    @media (max-width: 767.98px) {
        .krj-baris {
            grid-template-columns: 64px minmax(0, 1fr) auto;
            grid-template-areas: "foto info hapus" "foto subtotal jumlah";
            align-items: start;
            gap: 12px;
        }
        .krj-foto { width: 64px; height: 64px; }
        .krj-subtotal { text-align: left; align-self: center; }
        .krj-jumlah { width: 132px; }
    }

    /* Pengatur jumlah: - angka + */
    .stepper { position: relative; display: flex; height: 44px; background: #fff;
               border: 2.5px solid #0B0B0B; border-radius: 10px; overflow: hidden; }
    .stepper-btn { width: 44px; flex: none; border: 0; background: #fff; color: #0B0B0B;
                   display: grid; place-items: center; font-size: 1.1rem; }
    .stepper-btn:hover:not(:disabled) { background: #FBF8F2; }
    .stepper-btn:disabled { background: #E9E7E1; color: #8A8780; }
    .stepper-input { flex: 1; min-width: 0; border: 0; border-left: 2.5px solid #0B0B0B; border-right: 2.5px solid #0B0B0B;
                     text-align: center; font-weight: 800; -moz-appearance: textfield; }
    .stepper-input::-webkit-outer-spin-button,
    .stepper-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .stepper-input:focus { outline: 3px solid #FFD21F; outline-offset: -3px; }

    /* Tombol merah */
    .btn.btn-hapus { --bs-btn-bg: #D92D2D; --bs-btn-hover-bg: #B91C1C; --bs-btn-active-bg: #B91C1C;
                     --bs-btn-color: #fff; --bs-btn-hover-color: #fff; --bs-btn-active-color: #fff;
                     background: #D92D2D; color: #fff; white-space: nowrap; }
    .btn.btn-kosongkan { --bs-btn-bg: #fff; --bs-btn-hover-bg: #FFF1F2; --bs-btn-active-bg: #FFE4E6;
                         background: #fff; color: #B3123F; }

    /* Ringkasan */
    .krj-ringkas { position: sticky; top: 90px; }
    .krj-ringkas .card-body { padding: 22px; display: flex; flex-direction: column; gap: 12px; }
    .krj-garis { border-top: 2px dashed #0B0B0B; margin: 4px 0; }
    .krj-total { font-size: 1.8rem; font-weight: 800; white-space: nowrap; }
    .krj-cod { padding: 10px 12px; border: 2.5px solid #0B0B0B; border-radius: 10px; background: #BFE32B; font-weight: 600; font-size: .9rem; }

    /* HP: total dan tombol checkout menempel di bawah layar */
    .krj-bar { position: fixed; left: 0; right: 0; bottom: 0; z-index: 1030; display: flex; align-items: center; gap: 16px;
               padding: 12px 16px; background: #fff; border-top: 2.5px solid #0B0B0B; }
    .krj-bar .btn { flex: 1; }
    .krj-ruang { height: 100px; }

    /* Pemberitahuan "dihapus, urungkan" */
    .krj-toast { position: fixed; z-index: 1040; right: 24px; bottom: 24px; max-width: 420px;
                 display: flex; align-items: center; gap: 12px; padding: 12px 16px;
                 background: #0B0B0B; color: #fff; border-radius: 10px; font-weight: 600; }
    .krj-toast button { border: 0; background: none; padding: 0; color: #FFD21F; font-weight: 800; text-decoration: underline; }
    @media (max-width: 991.98px) { .krj-toast { left: 16px; right: 16px; bottom: 100px; max-width: none; } }

    /* Jendela konfirmasi */
    .modal-krj .modal-content { border: 2.5px solid #0B0B0B; border-radius: 14px; background: #fff;
                                box-shadow: 1px 1px 0 #0B0B0B, 2px 2px 0 #0B0B0B, 3px 3px 0 #0B0B0B, 4px 4px 0 #0B0B0B, 5px 5px 0 #0B0B0B, 6px 6px 0 #0B0B0B; }
    .modal-krj-ikon { width: 72px; height: 72px; margin: 0 auto; display: grid; place-items: center; font-size: 2rem;
                      background: #D92D2D; color: #fff; border: 2.5px solid #0B0B0B; border-radius: 16px; }
    .modal-backdrop.show { opacity: .6; }

    /* Keranjang kosong */
    .krj-kosong-ikon { width: 120px; height: 120px; display: grid; place-items: center; margin: 0 auto;
                       font-size: 4rem; background: #FFD21F; border: 2.5px solid #0B0B0B; border-radius: 24px;
                       box-shadow: 1px 1px 0 #0B0B0B, 2px 2px 0 #0B0B0B, 3px 3px 0 #0B0B0B, 4px 4px 0 #0B0B0B, 5px 5px 0 #0B0B0B; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array $items  [['produk' => [...], 'jumlah' => n, 'subtotal' => x], ...]
 * @var float $total
 */
$rp           = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$jumlahBarang = array_sum(array_column($items, 'jumlah'));
$terhapus     = session()->getFlashdata('terhapus');
$warna        = ['#FFA63D', '#9B85FF', '#FF6B95', '#FFD21F', '#BFE32B', '#3FCB57'];

// Ikon pengganti foto, sama seperti di katalog
$ikon = static function (string $nama): string {
    $peta = [
        'beras' => 'bi-basket2-fill', 'tepung' => 'bi-basket2-fill', 'minyak' => 'bi-droplet-fill',
        'telur' => 'bi-egg-fill', 'kopi' => 'bi-cup-hot-fill', 'susu' => 'bi-cup-straw',
        'mie'   => 'bi-cup-hot-fill', 'gula' => 'bi-cookie',
    ];
    $n = strtolower($nama);
    foreach ($peta as $kata => $kelas) {
        if (str_contains($n, $kata)) {
            return $kelas;
        }
    }
    return 'bi-box-seam-fill';
};
?>

<?php if (empty($items)): ?>
    <div class="text-center mx-auto py-5" style="max-width: 420px">
        <div class="krj-kosong-ikon"><i class="bi bi-cart3" aria-hidden="true"></i></div>
        <h1 class="h3 mt-4">Keranjang masih kosong</h1>
        <p class="text-muted">Pilih produk di katalog, atur jumlahnya, lalu masukkan ke keranjang.</p>
        <a href="<?= site_url('/') ?>" class="btn btn-success btn-lg w-100 mt-2">Mulai belanja</a>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <h1 class="krj-judul">Keranjang Belanja</h1>
            <p class="text-muted mb-0"><?= count($items) ?> produk · <?= $jumlahBarang ?> barang</p>
        </div>
        <p class="text-muted small mb-0 d-none d-md-flex align-items-center gap-1">
            <i class="bi bi-check2" aria-hidden="true"></i>Jumlah tersimpan otomatis setiap kali diubah
        </p>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                <?php foreach ($items as $i => $it): $p = $it['produk']; $stok = (int) $p['stok']; ?>
                    <div class="card krj-item" id="item-<?= (int) $p['id'] ?>">
                        <div class="card-body krj-baris">
                            <div class="krj-foto" style="background: <?= $warna[$i % count($warna)] ?>">
                                <?php if (! empty($p['gambar'])): ?>
                                    <img src="<?= base_url('uploads/produk/' . $p['gambar']) ?>" alt="">
                                <?php else: ?>
                                    <i class="bi <?= $ikon($p['nama']) ?>" aria-hidden="true"></i>
                                <?php endif; ?>
                            </div>

                            <div class="krj-info">
                                <div class="krj-nama"><?= esc($p['nama']) ?></div>
                                <div class="text-muted small"><?= $rp($p['harga']) ?> / <?= esc($p['satuan']) ?><span class="d-none d-md-inline"> · stok <?= $stok ?></span></div>
                            </div>

                            <form method="post" action="<?= site_url('keranjang/ubah/' . $p['id']) ?>" class="krj-jumlah krj-form" novalidate>
                                <?= csrf_field() ?>
                                <div class="stepper">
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

                            <div class="krj-subtotal"><?= $rp($it['subtotal']) ?></div>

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

            <div class="d-flex flex-wrap justify-content-between gap-3 mt-4">
                <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary"><i class="bi bi-chevron-left me-1"></i>Lanjut belanja</a>
                <button type="button" class="btn btn-kosongkan" data-bs-toggle="modal" data-bs-target="#modalKosongkan">
                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Kosongkan keranjang
                </button>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card krj-ringkas d-none d-lg-block">
                <div class="card-body">
                    <h2 class="h4 mb-1">Ringkasan</h2>
                    <div class="d-flex justify-content-between"><span>Subtotal (<?= $jumlahBarang ?> barang)</span><strong><?= $rp($total) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Ongkir</span><span class="text-muted">Dihitung saat checkout</span></div>
                    <div class="krj-garis"></div>
                    <div class="d-flex justify-content-between align-items-center"><strong>Total</strong><span class="krj-total"><?= $rp($total) ?></span></div>
                    <a href="<?= site_url('keranjang/checkout') ?>" class="btn btn-success btn-lg mt-1">Lanjut checkout <i class="bi bi-arrow-right ms-1"></i></a>
                    <div class="krj-cod">Bayar di tempat (COD) saat barang diterima atau diambil.</div>
                </div>
            </div>
            <div class="krj-cod d-lg-none">Ongkir dihitung di langkah berikutnya, sesuai cara penerimaan. Bayar di tempat (COD).</div>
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