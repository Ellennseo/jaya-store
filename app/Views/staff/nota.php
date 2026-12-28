<?php
/**
 * Nota pesanan siap cetak (Staff\Pesanan::nota dan Pesanan::nota untuk pelanggan).
 * Halaman berdiri sendiri tanpa layout, supaya hasil cetaknya bersih. Selalu terang karena untuk dicetak.
 * Data: $trx (dengan pelanggan dan kasir), $detail, $kembali. $scan hanya dikirim dari halaman staf.
 * Kode QR di bawah nota berisi kode transaksi, dibaca di halaman Scan Nota.
 */
$rupiah   = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$ambil    = ($trx['metode'] ?? 'antar') === 'ambil';
$ongkir   = (float) ($trx['ongkir'] ?? 0);
$subtotal = (float) $trx['total'] - $ongkir;
$uang     = $trx['uang_disiapkan'] ?? null;
$status   = $trx['status'] === 'batal' ? 'DIBATALKAN' : status_label($trx['status'], $trx['metode'] ?? null);
$scan     = $scan ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota <?= esc($trx['kode_transaksi']) ?> - Jaya Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #FBF8F2; font: 13px/1.45 "Courier New", monospace; color: #111; }
        .nota { width: 80mm; max-width: calc(100% - 24px); margin: 0 auto 24px; background: #fff; padding: 16px 14px; border: 1px solid #CBD3DD; }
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
        .qr-nota { text-align: center; padding: 6px 0 2px; }
        .qr-nota .qr { width: 132px; height: 132px; margin: 0 auto; }
        .qr-nota .qr svg { width: 100%; height: 100%; display: block; }
        .qr-nota .no { font-weight: bold; letter-spacing: 2px; font-size: 12px; margin-top: 2px; }

        /* Tombol di layar (tidak ikut tercetak) */
        .aksi { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin: 20px auto 18px; padding: 0 12px; }
        .aksi button, .aksi a {
            display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; cursor: pointer; text-decoration: none;
            font: 800 14px Archivo, system-ui, sans-serif; color: #0B0B0B; background: #fff; border: 2.5px solid #0B0B0B; border-radius: 999px;
        }
        .aksi button { background: #FFD21F; }
        .aksi .bi { font-size: 15px; }
        @media print {
            @page { margin: 6mm; }
            body { background: #fff; }
            .nota { margin: 0 auto; border: 0; max-width: 100%; }
            .qr-nota .qr svg { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .aksi { display: none; }
        }
    </style>
</head>
<body>

<div class="aksi">
    <button type="button" onclick="window.print()">
        <i class="bi bi-printer" aria-hidden="true"></i>
        Cetak nota
    </button>
    <?php if ($scan): ?>
        <a href="<?= esc($scan) ?>">
            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
            Buka halaman scan
        </a>
    <?php endif; ?>
    <a href="<?= esc($kembali ?? site_url('/')) ?>">
        <i class="bi bi-chevron-left" aria-hidden="true"></i>
        Kembali
    </a>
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
    <div class="qr-nota">
        <div class="qr" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>"></div>
        <div class="no"><?= esc($trx['kode_transaksi']) ?></div>
        <div class="kecil">Scan untuk membuka pesanan</div>
    </div>
    <hr>
    <div class="tengah kecil">Terima kasih sudah berbelanja<br>di Jaya Store</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@2.0.4/dist/qrcode.js"></script>
<script src="<?= base_url('js/qr.js') ?>"></script>

</body>
</html>