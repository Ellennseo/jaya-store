<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Pesanan Masuk untuk kasir dan admin (Staff\Pesanan::index).
 * Data: $pesanan, $tab, $cari, $daftarTab, $berjalan, $baru, $hariIni.
 * Laptop: tabel. HP: kartu per pesanan.
 */
$rp      = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$bulan   = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tanggal = static fn (string $t): string => date('j', strtotime($t)) . ' ' . $bulan[(int) date('n', strtotime($t))] . ', ' . date('H.i', strtotime($t));
$ringkasRp = static function (float $n) use ($rp): string {
    return $n >= 1000000 ? 'Rp ' . str_replace('.', ',', rtrim(rtrim(number_format($n / 1000000, 2, '.', ''), '0'), '.')) . ' jt' : $rp($n);
};
$alamatTab = static function (string $kunci) use ($cari): string {
    $q = array_filter(['tab' => $kunci === 'berjalan' ? '' : $kunci, 'cari' => $cari]);
    return site_url('staff/pesanan') . ($q ? '?' . http_build_query($q) : '');
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div>
        <h1 class="judul-hal">Pesanan Masuk</h1>
        <p class="sub-hal d-none d-md-block">Proses pesanan dari atas. Stok berkurang saat pesanan ditandai Selesai.</p>
        <p class="sub-hal d-md-none"><?= (int) $berjalan ?> pesanan berjalan</p>
    </div>
    <form method="get" class="cari cari-hal" role="search">
        <?php if ($tab !== 'berjalan'): ?><input type="hidden" name="tab" value="<?= esc($tab, 'attr') ?>"><?php endif; ?>
        <div class="cari-isi">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="cari" value="<?= esc($cari) ?>" class="form-control" placeholder="Cari kode atau nama" aria-label="Cari kode atau nama">
        </div>
    </form>
</div>

<div class="row g-2 mb-3 d-md-none">
    <div class="col-6"><div class="card stat h-100"><div class="stat-label">Hari ini</div><div class="stat-angka"><?= esc($ringkasRp($hariIni)) ?></div></div></div>
    <div class="col-6"><div class="card stat h-100"><div class="stat-label">Pesanan baru</div><div class="stat-angka baru"><?= (int) $baru ?></div></div></div>
</div>

<nav class="chip-baris mb-3" aria-label="Saring pesanan">
    <?php foreach ($daftarTab as $kunci => $teks): ?>
        <a class="chip <?= $tab === $kunci ? 'active' : '' ?>" href="<?= esc($alamatTab($kunci), 'attr') ?>" <?= $tab === $kunci ? 'aria-current="page"' : '' ?>>
            <?= esc($teks) ?><?= $kunci === 'berjalan' ? ' (' . (int) $berjalan . ')' : '' ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($cari !== ''): ?>
    <p class="text-muted small mb-3">Hasil untuk <strong>“<?= esc($cari) ?>”</strong>: <?= count($pesanan) ?> pesanan. <a href="<?= site_url('staff/pesanan') . ($tab === 'berjalan' ? '' : '?tab=' . $tab) ?>">Hapus pencarian</a></p>
<?php endif; ?>

<?php if (empty($pesanan)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <h2 class="h5 mt-3">Belum ada pesanan di sini</h2>
            <p class="text-muted mb-0"><?= $tab === 'berjalan' ? 'Pesanan baru dari pelanggan akan muncul di bagian ini.' : 'Coba pilih tab lain.' ?></p>
        </div>
    </div>
<?php else: ?>
    <!-- Laptop: tabel -->
    <div class="table-responsive d-none d-md-block">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Metode</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($pesanan as $t): $ambil = ($t['metode'] ?? 'antar') === 'ambil'; ?>
                <tr>
                    <td class="fw-bold text-nowrap"><?= esc($t['kode_transaksi']) ?></td>
                    <td><?= esc($t['pelanggan'] ?? 'Pembeli langsung') ?></td>
                    <td class="text-muted small text-nowrap"><?= esc($tanggal($t['tanggal'])) ?></td>
                    <td>
                        <?= $ambil ? 'Ambil' : 'Diantar' ?>
                        <?php if ($ambil && ! empty($t['kode_pengambilan'])): ?><div class="small text-muted"><?= esc($t['kode_pengambilan']) ?></div><?php endif; ?>
                    </td>
                    <td class="fw-bold text-nowrap"><?= $rp($t['total']) ?></td>
                    <td><span class="pil status-<?= esc($t['status'], 'attr') ?>"><?= esc(status_label($t['status'], $t['metode'] ?? null)) ?></span></td>
                    <td>
                        <div class="tabel-aksi">
                            <?= view('staff/_aksi_pesanan', ['t' => $t, 'gaya' => 'tabel']) ?>
                            <a href="<?= site_url('staff/pesanan/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="<?= site_url('staff/pesanan/nota/' . $t['id']) ?>" target="_blank" rel="noopener"
                               class="btn btn-sm btn-outline-secondary btn-bulat-kecil" title="Cetak nota" aria-label="Cetak nota <?= esc($t['kode_transaksi'], 'attr') ?>"><i class="bi bi-printer"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- HP: kartu -->
    <div class="d-flex flex-column gap-3 d-md-none">
        <?php foreach ($pesanan as $t): $ambil = ($t['metode'] ?? 'antar') === 'ambil'; $aktif = in_array($t['status'], status_aktif(), true); ?>
            <article class="card kartu-pesanan">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="kode-trx text-break"><?= esc($t['kode_transaksi']) ?></div>
                        <span class="pil status-<?= esc($t['status'], 'attr') ?>"><?= esc(status_label($t['status'], $t['metode'] ?? null)) ?></span>
                    </div>
                    <div class="text-muted small mt-1">
                        <?= esc($t['pelanggan'] ?? 'Pembeli langsung') ?> · <?= esc($tanggal($t['tanggal'])) ?> · <?= $ambil ? 'Ambil' : 'Diantar' ?>
                    </div>
                    <div class="harga-besar my-2"><?= $rp($t['total']) ?></div>
                    <?php if (status_berikutnya($t['status'])): ?>
                        <div class="mb-2"><?= view('staff/_aksi_pesanan', ['t' => $t, 'gaya' => 'kartu', 'hanya' => 'lanjut', 'kelas' => 'w-100']) ?></div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <?php if ($aktif): ?>
                            <div class="flex-fill d-grid"><?= view('staff/_aksi_pesanan', ['t' => $t, 'gaya' => 'kartu', 'hanya' => 'batal', 'kelas' => 'w-100']) ?></div>
                        <?php endif; ?>
                        <a href="<?= site_url('staff/pesanan/' . $t['id']) ?>" class="btn btn-outline-secondary flex-fill">Detail</a>
                        <a href="<?= site_url('staff/pesanan/nota/' . $t['id']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary flex-fill"><i class="bi bi-printer me-1"></i>Nota</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>