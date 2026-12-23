<?php
/**
 * Nota pesanan siap cetak (Staff\Pesanan::nota).
 * Halaman berdiri sendiri tanpa layout dan tanpa CDN, supaya hasil cetaknya bersih.
 * Data: $trx (dengan pelanggan dan kasir), $detail.
 */
$rupiah   = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$ambil    = ($trx['metode'] ?? 'antar') === 'ambil';
$ongkir   = (float) ($trx['ongkir'] ?? 0);
$subtotal = (float) $trx['total'] - $ongkir;
$uang     = $trx['uang_disiapkan'] ?? null;
$status   = ['dipesan' => 'Belum selesai', 'selesai' => 'Selesai', 'batal' => 'DIBATALKAN'][$trx['status']] ?? $trx['status'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?= esc($trx['kode_transaksi']) ?> - Jaya Store</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f3f4f6; font: 13px/1.45 "Courier New", monospace; color: #111; }
        .nota { width: 80mm; max-width: 100%; margin: 24px auto; background: #fff; padding: 16px 14px; box-shadow: 0 1px 4px rgba(0,0,0,.12); }
        .tengah { text-align: center; }
        h1 { font-size: 18px; margin: 0; }
        .kecil { font-size: 11px; }
        hr { border: 0; border-top: 1px dashed #555; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        td.kanan { text-align: right; white-space: nowrap; }
        .tebal td { font-weight: bold; font-size: 15px; }
        .batal { text-align: center; border: 2px solid #b91c1c; color: #b91c1c; font-weight: bold; padding: 4px; margin: 8px 0; }
        .kode { text-align: center; font-size: 16px; font-weight: bold; letter-spacing: 2px; border: 1px dashed #111; padding: 4px; margin: 6px 0; }
        .aksi { text-align: center; margin: 16px auto; }
        .aksi button, .aksi a { font: 14px system-ui, sans-serif; padding: 8px 16px; margin: 0 4px; border-radius: 6px; cursor: pointer; text-decoration: none; }
        .aksi button { background: #15803D; color: #fff; border: 0; }
        .aksi a { border: 1px solid #9ca3af; color: #111; background: #fff; }
        @media print {
            @page { margin: 6mm; }
            body { background: #fff; }
            .nota { margin: 0 auto; box-shadow: none; }
            .aksi { display: none; }
        }
    </style>
</head>
<body>

<div class="aksi">
    <button type="button" onclick="window.print()">Cetak nota</button>
    <a href="<?= site_url('staff/pesanan/' . $trx['id']) ?>">Kembali</a>
</div>

<div class="nota">
    <div class="tengah">
        <h1>JAYA STORE</h1>
        <div class="kecil">Toko Sembako</div>
    </div>
    <hr>
    <table class="kecil">
        <tr><td>No</td><td class="kanan"><?= esc($trx['kode_transaksi']) ?></td></tr>
        <tr><td>Tanggal</td><td class="kanan"><?= esc(date('d/m/Y H:i', strtotime($trx['tanggal']))) ?></td></tr>
        <tr><td>Pelanggan</td><td class="kanan"><?= esc($trx['pelanggan'] ?? 'Pembeli langsung') ?></td></tr>
        <?php if (! empty($trx['kasir'])): ?>
            <tr><td>Kasir</td><td class="kanan"><?= esc($trx['kasir']) ?></td></tr>
        <?php endif; ?>
        <tr><td>Status</td><td class="kanan"><?= esc($status) ?></td></tr>
    </table>

    <?php if ($trx['status'] === 'batal'): ?>
        <div class="batal">PESANAN DIBATALKAN</div>
    <?php endif; ?>

    <hr>
    <table>
        <?php foreach ($detail as $d): ?>
            <tr><td colspan="2"><?= esc($d['nama']) ?></td></tr>
            <tr>
                <td class="kecil">&nbsp;&nbsp;<?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?> x <?= $rupiah($d['harga_satuan']) ?></td>
                <td class="kanan"><?= $rupiah($d['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <hr>
    <table>
        <tr><td>Subtotal</td><td class="kanan"><?= $rupiah($subtotal) ?></td></tr>
        <tr><td>Ongkir</td><td class="kanan"><?= $rupiah($ongkir) ?></td></tr>
        <tr class="tebal"><td>TOTAL</td><td class="kanan"><?= $rupiah($trx['total']) ?></td></tr>
        <tr><td>Bayar</td><td class="kanan"><?= esc($trx['metode_bayar'] ?? 'COD') ?></td></tr>
        <?php if ($uang !== null && $uang !== ''): ?>
            <tr><td>Uang disiapkan</td><td class="kanan"><?= $rupiah($uang) ?></td></tr>
            <tr><td>Kembalian</td><td class="kanan"><?= $rupiah((float) $uang - (float) $trx['total']) ?></td></tr>
        <?php endif; ?>
    </table>
    <hr>
    <table class="kecil">
        <tr><td><?= $ambil ? 'Ambil sendiri' : 'Diantar' ?></td><td class="kanan"><?= esc($trx['nama_penerima'] ?? '') ?></td></tr>
        <?php if (! empty($trx['no_hp'])): ?>
            <tr><td>HP</td><td class="kanan"><?= esc($trx['no_hp']) ?></td></tr>
        <?php endif; ?>
        <?php if (! $ambil && ! empty($trx['alamat'])): ?>
            <tr><td colspan="2">Alamat: <?= esc($trx['alamat']) ?></td></tr>
        <?php endif; ?>
        <?php if (! empty($trx['catatan'])): ?>
            <tr><td colspan="2">Catatan: <?= esc($trx['catatan']) ?></td></tr>
        <?php endif; ?>
    </table>
    <?php if ($ambil && ! empty($trx['kode_pengambilan'])): ?>
        <div class="kode"><?= esc($trx['kode_pengambilan']) ?></div>
    <?php endif; ?>
    <hr>
    <div class="tengah kecil">Terima kasih sudah berbelanja<br>di Jaya Store</div>
</div>

</body>
</html>