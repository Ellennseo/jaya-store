<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $warna = ['dipesan' => 'warning', 'selesai' => 'success', 'batal' => 'secondary'][$trx['status']] ?? 'secondary'; ?>
<h1 class="h4 mb-1">Pesanan <?= esc($trx['kode_transaksi']) ?></h1>
<p class="text-muted">
    <?= esc($trx['tanggal']) ?> ·
    <span class="badge bg-<?= $warna ?>"><?= esc($trx['status']) ?></span>
</p>

<div class="table-responsive">
<table class="table bg-white">
    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($detail as $d): ?>
        <tr>
            <td><?= esc($d['nama']) ?></td>
            <td>Rp <?= number_format((float) $d['harga_satuan'], 0, ',', '.') ?></td>
            <td><?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?></td>
            <td>Rp <?= number_format((float) $d['subtotal'], 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="text-end">Total</th><th>Rp <?= number_format((float) $trx['total'], 0, ',', '.') ?></th></tr>
    </tfoot>
</table>
</div>
<a href="<?= esc($kembali) ?>" class="btn btn-outline-secondary">Kembali</a>
<?= $this->endSection() ?>