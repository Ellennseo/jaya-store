<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .grafik { display: flex; align-items: flex-end; gap: 3px; height: 180px; padding-top: 8px; }
    .grafik .batang { flex: 1; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; height: 100%; min-width: 0; }
    .grafik .isi { width: 100%; background: #15803D; border-radius: 3px 3px 0 0; min-height: 2px; }
    .grafik .isi.kosong { background: #E5E7EB; }
    .grafik .lbl { font-size: 10px; color: #6B7280; margin-top: 4px; }
    .angka-besar { font-size: 1.5rem; font-weight: 700; }
    @media print {
        nav, footer, .no-print { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        .grafik .isi { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * Laporan penjualan (Laporan::index).
 * Data: $periode, $mulai, $akhir, $ringkasan, $batal, $terlaris, $perHari, $transaksi.
 */
$rupiah  = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$namaBln = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tglIndo = static fn (string $t) => (int) date('j', strtotime($t)) . ' ' . $namaBln[(int) date('n', strtotime($t))] . ' ' . date('Y', strtotime($t));
$bulanan = $periode === 'bulanan';
$judulPeriode = $bulanan
    ? $namaBln[(int) date('n', strtotime($mulai))] . ' ' . date('Y', strtotime($mulai))
    : $tglIndo($mulai);

$jumlah     = (int) $ringkasan['jumlah'];
$pendapatan = (float) $ringkasan['pendapatan'];
$rataRata   = $jumlah > 0 ? $pendapatan / $jumlah : 0;
$puncak     = $bulanan ? max(array_column($perHari, 'pendapatan') ?: [0]) : 0;
?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">Laporan Penjualan</h1>
        <p class="text-muted mb-0"><?= $bulanan ? 'Bulan' : 'Tanggal' ?> <?= esc($judulPeriode) ?></p>
    </div>
    <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Cetak laporan
    </button>
</div>

<!-- Pilih periode -->
<form method="get" class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body d-flex flex-wrap align-items-end gap-3">
        <div class="btn-group" role="group" aria-label="Periode laporan">
            <input type="radio" class="btn-check" name="periode" id="p-harian" value="harian" <?= $bulanan ? '' : 'checked' ?>>
            <label class="btn btn-outline-success" for="p-harian">Harian</label>
            <input type="radio" class="btn-check" name="periode" id="p-bulanan" value="bulanan" <?= $bulanan ? 'checked' : '' ?>>
            <label class="btn btn-outline-success" for="p-bulanan">Bulanan</label>
        </div>
        <div id="isi-harian" <?= $bulanan ? 'hidden' : '' ?>>
            <label for="tanggal" class="form-label small mb-1">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= esc($bulanan ? date('Y-m-d') : $mulai) ?>">
        </div>
        <div id="isi-bulanan" <?= $bulanan ? '' : 'hidden' ?>>
            <label for="bulan" class="form-label small mb-1">Bulan</label>
            <input type="month" class="form-control" id="bulan" name="bulan" value="<?= esc(substr($mulai, 0, 7)) ?>">
        </div>
        <button class="btn btn-success">Tampilkan</button>
    </div>
</form>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Total pendapatan</div>
        <div class="angka-besar text-success"><?= $rupiah($pendapatan) ?></div>
        <div class="small text-muted">termasuk ongkir <?= $rupiah($ringkasan['ongkir']) ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Pesanan selesai</div>
        <div class="angka-besar"><?= $jumlah ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Rata-rata per pesanan</div>
        <div class="angka-besar"><?= $rupiah($rataRata) ?></div>
    </div></div></div>
    <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
        <div class="text-muted small">Pesanan dibatalkan</div>
        <div class="angka-besar text-secondary"><?= (int) $batal ?></div>
    </div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <?php if ($bulanan): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 mb-1">Pendapatan per hari</h2>
                    <p class="small text-muted mb-2">Hari tertinggi: <?= $rupiah($puncak) ?></p>
                    <div class="grafik" role="img" aria-label="Grafik pendapatan harian bulan <?= esc($judulPeriode) ?>">
                        <?php foreach ($perHari as $h):
                            $tinggi = $puncak > 0 ? round($h['pendapatan'] / $puncak * 100) : 0;
                            $tgl    = (int) date('j', strtotime($h['hari'])); ?>
                            <div class="batang" title="<?= esc($tglIndo($h['hari'])) ?>: <?= $rupiah($h['pendapatan']) ?> (<?= $h['jumlah'] ?> pesanan)">
                                <div class="isi <?= $h['pendapatan'] > 0 ? '' : 'kosong' ?>" style="height: <?= $tinggi ?>%"></div>
                                <div class="lbl"><?= ($tgl === 1 || $tgl % 5 === 0) ? $tgl : '&nbsp;' ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 mb-3">Pesanan selesai hari ini</h2>
                    <?php if (empty($transaksi)): ?>
                        <p class="text-muted mb-0">Belum ada pesanan selesai pada tanggal ini.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Jam</th><th>Kode</th><th>Pelanggan</th><th>Metode</th><th class="text-end">Total</th></tr></thead>
                            <tbody>
                            <?php foreach ($transaksi as $t): ?>
                                <tr>
                                    <td><?= esc(date('H:i', strtotime($t['tanggal']))) ?></td>
                                    <td><?= esc($t['kode_transaksi']) ?></td>
                                    <td><?= esc($t['pelanggan'] ?? 'Pembeli langsung') ?></td>
                                    <td><?= $t['metode'] === 'ambil' ? 'Ambil' : 'Diantar' ?></td>
                                    <td class="text-end"><?= $rupiah($t['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 mb-3">Produk terlaris</h2>
                <?php if (empty($terlaris)): ?>
                    <p class="text-muted mb-0">Belum ada produk terjual pada periode ini.</p>
                <?php else: ?>
                    <ol class="list-group list-group-numbered list-group-flush">
                        <?php foreach ($terlaris as $p): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start px-0">
                                <div class="ms-2 me-auto">
                                    <div class="fw-semibold"><?= esc($p['nama']) ?></div>
                                    <span class="small text-muted"><?= (int) $p['terjual'] ?> <?= esc($p['satuan']) ?> terjual</span>
                                </div>
                                <span class="text-nowrap"><?= $rupiah($p['omzet']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<p class="small text-muted mt-3 mb-0">Dihitung dari pesanan berstatus selesai, menurut tanggal pesanan dibuat.</p>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Ganti isian tanggal/bulan sesuai pilihan periode
document.querySelectorAll('input[name="periode"]').forEach(function (el) {
    el.addEventListener('change', function () {
        var bulanan = document.getElementById('p-bulanan').checked;
        document.getElementById('isi-harian').hidden  = bulanan;
        document.getElementById('isi-bulanan').hidden = ! bulanan;
    });
});
</script>
<?= $this->endSection() ?>