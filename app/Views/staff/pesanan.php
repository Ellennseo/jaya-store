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
        $warna = ['dipesan' => 'warning', 'selesai' => 'success', 'batal' => 'secondary'][$t['status']] ?? 'secondary'; ?>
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
            <td><span class="badge bg-<?= $warna ?>"><?= esc($t['status']) ?></span></td>
            <td class="d-flex gap-1">
                <a href="<?= site_url('staff/pesanan/' . $t['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                <a href="<?= site_url('staff/pesanan/nota/' . $t['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Cetak nota"><i class="bi bi-printer"></i> Nota</a>
                <?php if ($t['status'] === 'dipesan'): ?>
                    <form method="post" action="<?= site_url('staff/pesanan/selesai/' . $t['id']) ?>">
                        <?= csrf_field() ?><button class="btn btn-sm btn-success">Selesaikan</button>
                    </form>
                    <form method="post" action="<?= site_url('staff/pesanan/batal/' . $t['id']) ?>"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Batal</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?= $this->endSection() ?>