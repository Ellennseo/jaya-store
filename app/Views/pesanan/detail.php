<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Detail pesanan, dipakai pelanggan (Pesanan::detail) dan kasir/admin (Staff\Pesanan::detail).
 * $nota hanya dikirim dari halaman staf.
 */
$rupiah   = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$warna    = status_warna($trx['status']);
$ambil    = ($trx['metode'] ?? 'antar') === 'ambil';
$ongkir   = (float) ($trx['ongkir'] ?? 0);
$subtotal = (float) $trx['total'] - $ongkir;
$uang     = $trx['uang_disiapkan'] ?? null;
?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Pesanan <?= esc($trx['kode_transaksi']) ?></h1>
        <p class="text-muted mb-0">
            <?= esc($trx['tanggal']) ?> ·
            <span class="badge bg-<?= $warna ?>"><?= esc(status_label($trx['status'], $trx['metode'] ?? null)) ?></span>
            <?php if (! empty($trx['pelanggan'])): ?> · Pelanggan: <?= esc($trx['pelanggan']) ?><?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (! empty($nota)): // tombol khusus kasir/admin ?>
            <?= view('staff/_aksi_pesanan', ['t' => $trx, 'ukuran' => '']) ?>
            <a href="<?= esc($nota) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Cetak nota
            </a>
        <?php endif; ?>
        <a href="<?= esc($kembali) ?>" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<?php
// Langkah status pesanan: yang sudah dilewati dan yang sedang berjalan diberi warna
$langkah  = ['dipesan', 'diproses', 'siap', 'selesai'];
$posisi   = array_search($trx['status'], $langkah, true);
?>
<?php if ($trx['status'] === 'batal'): ?>
    <div class="alert alert-danger">Pesanan ini dibatalkan.</div>
<?php else: ?>
    <ol class="list-unstyled d-flex flex-wrap align-items-center gap-2 mb-4" aria-label="Status pesanan">
        <?php foreach ($langkah as $i => $l): ?>
            <li class="d-flex align-items-center gap-2">
                <span class="badge <?= $i <= $posisi ? 'bg-' . status_warna($l) : 'text-bg-light' ?> fs-6 fw-bold"
                      <?= $i === $posisi ? 'aria-current="step"' : '' ?>>
                    <?= $i < $posisi ? '<i class="bi bi-check-lg"></i> ' : '' ?><?= esc(status_label($l, $trx['metode'] ?? null)) ?>
                </span>
                <?php if ($i < count($langkah) - 1): ?><i class="bi bi-arrow-right" aria-hidden="true"></i><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<?php if ($ambil && ! empty($trx['kode_pengambilan']) && in_array($trx['status'], status_aktif(), true)): ?>
    <div class="alert alert-success d-flex align-items-center gap-3">
        <i class="bi bi-shop fs-3"></i>
        <div>
            Kode pengambilan: <strong class="fs-5"><?= esc($trx['kode_pengambilan']) ?></strong><br>
            <span class="small">Tunjukkan kode ini ke kasir saat mengambil pesanan di toko.</span>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="table-responsive">
        <table class="table bg-white mb-0">
            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($detail as $d): ?>
                <tr>
                    <td><?= esc($d['nama']) ?></td>
                    <td><?= $rupiah($d['harga_satuan']) ?></td>
                    <td><?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?></td>
                    <td class="text-end"><?= $rupiah($d['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="text-end">Subtotal barang</td><td class="text-end"><?= $rupiah($subtotal) ?></td></tr>
                <tr><td colspan="3" class="text-end">Ongkir</td><td class="text-end"><?= $rupiah($ongkir) ?></td></tr>
                <tr><th colspan="3" class="text-end">Total</th><th class="text-end"><?= $rupiah($trx['total']) ?></th></tr>
            </tfoot>
        </table>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 mb-3">Data penerima</h2>
                <dl class="mb-0 small">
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
                        <dd class="mb-0"><?= $rupiah($uang) ?>, kembalian <?= $rupiah((float) $uang - (float) $trx['total']) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>