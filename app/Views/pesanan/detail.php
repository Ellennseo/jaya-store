<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Detail pesanan, dipakai pelanggan (Pesanan::detail) dan kasir/admin (Staff\Pesanan::detail).
 * Data: $trx, $detail, $kembali, $nota. $staf = true hanya dari halaman staf.
 * $dariScan = true kalau dibuka dari halaman Scan Nota.
 */
$staf     = $staf ?? false;
$dariScan = $dariScan ?? false;
$rp       = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$bulan    = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggal  = date('j', strtotime($trx['tanggal'])) . ' ' . $bulan[(int) date('n', strtotime($trx['tanggal']))] . ' ' . date('Y, H.i', strtotime($trx['tanggal']));
$ambil    = ($trx['metode'] ?? 'antar') === 'ambil';
$aktif    = in_array($trx['status'], status_aktif(), true);
$ongkir   = (float) ($trx['ongkir'] ?? 0);
$subtotal = (float) $trx['total'] - $ongkir;
$uang     = $trx['uang_disiapkan'] ?? null;
$kodeAmbil = $ambil ? ($trx['kode_pengambilan'] ?? '') : '';

// Langkah status: yang sudah dilewati diberi tanda centang
$langkah = ['dipesan', 'diproses', 'siap', 'selesai'];
$posisi  = array_search($trx['status'], $langkah, true);

$waTeks = 'Halo Jaya Store, saya mau tanya pesanan ' . $trx['kode_transaksi'] . '.';
$waLink = 'https://wa.me/' . config('Toko')->waNomor . '?text=' . rawurlencode($waTeks);
?>

<?php if ($staf && $dariScan && $aktif): ?>
    <div class="banner-scan mb-3" role="status">
        <i class="bi bi-qr-code-scan fs-5"></i>
        <span>Dibuka dari scan kode QR.<?php if ($kodeAmbil): ?> Cocokkan kode <strong><?= esc($kodeAmbil) ?></strong> dengan HP pelanggan sebelum menyerahkan barang.<?php endif; ?></span>
        <a href="<?= site_url('staff/scan') ?>">Scan nota lain</a>
    </div>
<?php endif; ?>

<a class="kembali-kecil" href="<?= esc($kembali) ?>"><i class="bi bi-chevron-left"></i><?= $staf ? 'Pesanan masuk' : 'Pesanan saya' ?></a>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div class="flex-grow-1">
        <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-md-start gap-2">
            <h1 class="judul-hal text-break"><?= esc($trx['kode_transaksi']) ?></h1>
            <span class="pil status-<?= esc($trx['status'], 'attr') ?>"><?= esc(status_label($trx['status'], $trx['metode'] ?? null)) ?></span>
        </div>
        <p class="text-muted small mb-0 mt-1">
            <?= esc($tanggal) ?> · <?= $ambil ? 'Ambil di toko' : 'Diantar' ?>
            <?php if ($staf): ?> · <?= esc($trx['pelanggan'] ?? 'Pembeli langsung') ?><?php endif; ?>
        </p>
    </div>
    <?php if ($staf): ?>
        <div class="aksi-detail">
            <?= view('staff/_aksi_pesanan', ['t' => $trx, 'gaya' => 'detail']) ?>
            <a href="<?= esc($nota) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Cetak nota
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if ($trx['status'] === 'batal'): ?>
    <div class="alert alert-danger">Pesanan ini dibatalkan.</div>
<?php elseif ($staf): ?>
    <ol class="langkah-pil mb-4 d-none d-md-flex" aria-label="Status pesanan">
        <?php foreach ($langkah as $i => $l): ?>
            <li class="d-flex align-items-center gap-2">
                <span class="pil <?= $i <= $posisi ? 'pil-ada' : 'pil-polos' ?>" <?= $i === $posisi ? 'aria-current="step"' : '' ?>>
                    <?php if ($i <= $posisi): ?><i class="bi bi-check-lg"></i><?php endif; ?><?= esc(status_label($l, $trx['metode'] ?? null)) ?>
                </span>
                <?php if ($i < count($langkah) - 1): ?><i class="bi bi-arrow-right" aria-hidden="true"></i><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<div class="row g-3 g-lg-4">
    <div class="col-lg-<?= $staf ? '8' : '7' ?> d-flex flex-column gap-3">
        <?php if ($trx['status'] !== 'batal'): ?>
            <div class="card <?= $staf ? 'd-md-none' : '' ?>">
                <ol class="langkah list-unstyled m-0" aria-label="Status pesanan">
                    <?php foreach ($langkah as $i => $l): ?>
                        <li class="langkah-item <?= $i <= $posisi ? 'lewat' : 'nanti' ?>" <?= $i === $posisi ? 'aria-current="step"' : '' ?>>
                            <span class="langkah-bulat"><?= $i <= $posisi ? '<i class="bi bi-check-lg"></i>' : $i + 1 ?></span>
                            <?= esc(status_label($l, $trx['metode'] ?? null)) ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        <?php endif; ?>

        <?php if (! $staf && $aktif && $kodeAmbil): ?>
            <!-- Di HP kotak kode QR tampil di atas isi pesanan -->
            <div class="kotak-qr d-lg-none">
                <?= view('pesanan/_kode_qr', ['trx' => $trx, 'kodeAmbil' => $kodeAmbil]) ?>
            </div>
        <?php endif; ?>

        <?php if ($staf): ?>
            <div class="table-responsive d-none d-md-block">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($detail as $d): ?>
                        <tr>
                            <td class="fw-bold"><?= esc($d['nama']) ?></td>
                            <td><?= $rp($d['harga_satuan']) ?></td>
                            <td><?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?></td>
                            <td class="text-end fw-bold"><?= $rp($d['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php if ($ongkir > 0): ?>
                            <tr><td colspan="3" class="text-end">Subtotal barang</td><td class="text-end"><?= $rp($subtotal) ?></td></tr>
                            <tr><td colspan="3" class="text-end">Ongkir</td><td class="text-end"><?= $rp($ongkir) ?></td></tr>
                        <?php endif; ?>
                        <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="text-end harga-besar fs-5"><?= $rp($trx['total']) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
            <div class="card <?= $staf ? 'd-md-none' : '' ?>">
                <div class="card-body">
                    <h2 class="h6 mb-3">Isi pesanan</h2>
                    <?php foreach ($detail as $d): ?>
                        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                            <div>
                                <div class="fw-bold"><?= esc($d['nama']) ?></div>
                                <div class="text-muted small"><?= (int) $d['jumlah'] ?> × <?= $rp($d['harga_satuan']) ?></div>
                            </div>
                            <strong class="text-nowrap"><?= $rp($d['subtotal']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($ongkir > 0): ?>
                        <div class="d-flex justify-content-between text-muted small"><span>Ongkir</span><span><?= $rp($ongkir) ?></span></div>
                    <?php endif; ?>
                    <div class="garis-putus my-2"></div>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total</strong><span class="harga-besar fs-5"><?= $rp($trx['total']) ?></span>
                    </div>
                </div>
            </div>
    </div>

    <div class="col-lg-<?= $staf ? '4' : '5' ?> d-flex flex-column gap-3">
        <?php if ($staf): ?>
            <div class="card">
                <div class="card-body text-center">
                    <h2 class="h6 mb-3">Kode QR nota</h2>
                    <div class="qr-kertas">
                        <div class="qr qr-kecil" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>"></div>
                        <div class="qr-teks"><?= esc($trx['kode_transaksi']) ?></div>
                    </div>
                    <p class="text-muted small mt-3 mb-0">Ikut tercetak di bagian bawah nota.</p>
                </div>
            </div>
        <?php elseif ($aktif && $kodeAmbil): ?>
            <div class="kotak-qr d-none d-lg-block">
                <?= view('pesanan/_kode_qr', ['trx' => $trx, 'kodeAmbil' => $kodeAmbil]) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <h2 class="h6 mb-3">Data penerima</h2>
                <dl class="dl-rapat mb-0 small">
                    <dt>Cara penerimaan</dt>
                    <dd><?= $ambil ? 'Ambil sendiri di toko' : 'Diantar ke alamat' ?></dd>
                    <dt>Nama penerima</dt>
                    <dd><?= esc($trx['nama_penerima'] ?: '-') ?></dd>
                    <dt>Nomor HP</dt>
                    <dd>
                        <?php if (! empty($trx['no_hp'])): ?>
                            <a href="tel:<?= esc($trx['no_hp'], 'attr') ?>"><?= esc($trx['no_hp']) ?></a>
                        <?php else: ?>-<?php endif; ?>
                    </dd>
                    <?php if (! $ambil): ?>
                        <dt>Alamat</dt>
                        <dd><?= nl2br(esc($trx['alamat'] ?: '-')) ?></dd>
                    <?php endif; ?>
                    <?php if (! empty($trx['catatan'])): ?>
                        <dt>Catatan</dt>
                        <dd><?= esc($trx['catatan']) ?></dd>
                    <?php endif; ?>
                    <dt>Pembayaran</dt>
                    <dd><?= esc($trx['metode_bayar'] ?? 'COD') ?> (bayar di tempat)</dd>
                    <?php if ($uang !== null && $uang !== ''): ?>
                        <dt>Uang disiapkan</dt>
                        <dd class="mb-0"><?= $rp($uang) ?>, kembalian <?= $rp((float) $uang - (float) $trx['total']) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <?php if (! $staf): ?>
            <div class="d-flex gap-2">
                <a href="<?= esc($nota) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary flex-fill"><i class="bi bi-printer me-1"></i>Nota</a>
                <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary flex-fill"><i class="bi bi-whatsapp me-1"></i>Tanya toko</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@2.0.4/dist/qrcode.js"></script>
<script src="<?= base_url('js/qr.js') ?>"></script>
<?= $this->endSection() ?>