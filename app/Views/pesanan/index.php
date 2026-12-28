<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Pesanan Saya (Pesanan::index).
 * Data: $pesanan, $tab, $daftarTab, $jumlahSemua.
 */
$rp      = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$bulan   = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggal = static fn (string $t): string => date('j', strtotime($t)) . ' ' . $bulan[(int) date('n', strtotime($t))] . ' ' . date('Y, H.i', strtotime($t));
?>

<h1 class="judul-hal">Pesanan Saya</h1>
<p class="sub-hal mb-3"><?= (int) $jumlahSemua ?> pesanan</p>

<nav class="chip-baris mb-3" aria-label="Saring pesanan">
    <?php foreach ($daftarTab as $kunci => $teks): ?>
        <a class="chip <?= $tab === $kunci ? 'active' : '' ?>" href="<?= site_url('pesanan') . ($kunci === 'semua' ? '' : '?tab=' . $kunci) ?>"
           <?= $tab === $kunci ? 'aria-current="page"' : '' ?>><?= esc($teks) ?></a>
    <?php endforeach; ?>
</nav>

<?php if (empty($pesanan)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-receipt fs-1 text-muted"></i>
            <h2 class="h5 mt-3"><?= $jumlahSemua ? 'Tidak ada pesanan di bagian ini' : 'Belum ada pesanan' ?></h2>
            <p class="text-muted mb-3">Pesanan yang Anda buat akan muncul di sini beserta statusnya.</p>
            <a href="<?= site_url('/') ?>" class="btn btn-success">Mulai belanja</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($pesanan as $t):
            $ambil = ($t['metode'] ?? 'antar') === 'ambil'; ?>
            <div class="col-md-6 col-xl-4">
                <article class="card kartu-pesanan h-100">
                    <div class="card-body d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="kode-trx text-break"><?= esc($t['kode_transaksi']) ?></div>
                            <span class="pil status-<?= esc($t['status'], 'attr') ?>"><?= esc(status_label($t['status'], $t['metode'] ?? null)) ?></span>
                        </div>
                        <div class="text-muted small"><?= esc($tanggal($t['tanggal'])) ?> · <?= $ambil ? 'Ambil di toko' : 'Diantar' ?></div>
                        <?php if ($ambil && ! empty($t['kode_pengambilan']) && in_array($t['status'], status_aktif(), true)): ?>
                            <div class="kode-ambil">Kode pengambilan <strong><?= esc($t['kode_pengambilan']) ?></strong></div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-1">
                            <span class="harga-besar"><?= $rp($t['total']) ?></span>
                            <a href="<?= site_url('pesanan/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>