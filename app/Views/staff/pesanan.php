<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Pesanan Masuk</h1>
<div class="table-responsive">
<table class="table bg-white align-middle">
    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Metode</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php if (empty($pesanan)): ?>
        <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
    <?php endif; ?>
    <?php foreach ($pesanan as $t):
        $warna = status_warna($t['status']); ?>
        <tr>
            <td><?= esc($t['kode_transaksi']) ?></td>
            <td><?= esc($t['pelanggan'] ?? 'Pembeli langsung') ?></td>
            <td><?= esc($t['tanggal']) ?></td>
            <td>
                <?php if (($t['metode'] ?? 'antar') === 'ambil'): ?>
                    <span class="badge text-bg-light border">Ambil</span>
                    <?php if (! empty($t['kode_pengambilan'])): ?><div class="small text-muted"><?= esc($t['kode_pengambilan']) ?></div><?php endif; ?>
                <?php else: ?>
                    <span class="badge text-bg-light border">Diantar</span>
                <?php endif; ?>
            </td>
            <td>Rp <?= number_format((float) $t['total'], 0, ',', '.') ?></td>
            <td><span class="badge bg-<?= $warna ?>"><?= esc(status_label($t['status'], $t['metode'] ?? null)) ?></span></td>
            <td>
                <div class="d-flex flex-wrap gap-1">
                    <a href="<?= site_url('staff/pesanan/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                    <a href="<?= site_url('staff/pesanan/nota/' . $t['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary text-nowrap" title="Cetak nota"><i class="bi bi-printer"></i> Nota</a>
                    <?= view('staff/_aksi_pesanan', ['t' => $t]) ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>