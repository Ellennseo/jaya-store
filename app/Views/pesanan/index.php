<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Pesanan Saya</h1>
<div class="table-responsive">
<table class="table bg-white align-middle">
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php if (empty($pesanan)): ?>
        <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan.</td></tr>
    <?php endif; ?>
    <?php foreach ($pesanan as $t):
        $warna = ['dipesan' => 'warning', 'selesai' => 'success', 'batal' => 'secondary'][$t['status']] ?? 'secondary'; ?>
        <tr>
            <td><?= esc($t['kode_transaksi']) ?></td>
            <td><?= esc($t['tanggal']) ?></td>
            <td>Rp <?= number_format((float) $t['total'], 0, ',', '.') ?></td>
            <td><span class="badge bg-<?= $warna ?>"><?= esc($t['status']) ?></span></td>
            <td><a href="<?= site_url('pesanan/' . $t['id']) ?>" class="btn btn-sm btn-outline-success">Detail</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>