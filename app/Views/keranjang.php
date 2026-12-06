<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-3">Keranjang Belanja</h1>

<?php if (empty($items)): ?>
    <p class="text-muted">Keranjang masih kosong. <a href="<?= site_url('/') ?>">Lihat katalog</a></p>
<?php else: ?>
<div class="table-responsive">
<table class="table align-middle bg-white">
    <thead><tr><th>Produk</th><th>Harga</th><th style="width:170px">Jumlah</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): $p = $it['produk']; ?>
        <tr>
            <td><?= esc($p['nama']) ?></td>
            <td>Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?></td>
            <td>
                <form method="post" action="<?= site_url('keranjang/ubah/' . $p['id']) ?>" class="d-flex gap-1">
                    <?= csrf_field() ?>
                    <input type="number" name="jumlah" value="<?= $it['jumlah'] ?>" min="0" max="<?= (int) $p['stok'] ?>" class="form-control form-control-sm">
                    <button class="btn btn-sm btn-outline-success">Ubah</button>
                </form>
            </td>
            <td>Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></td>
            <td>
                <form method="post" action="<?= site_url('keranjang/hapus/' . $p['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="text-end">Total</th><th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th></tr>
    </tfoot>
</table>
</div>

<form method="post" action="<?= site_url('keranjang/checkout') ?>">
    <?= csrf_field() ?>
    <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary">Lanjut belanja</a>
    <button class="btn btn-success">Pesan Sekarang</button>
</form>
<?php endif; ?>
<?= $this->endSection() ?>