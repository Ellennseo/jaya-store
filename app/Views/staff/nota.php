<?php
/**
 * Nota pesanan siap cetak (selalu terang karena untuk dicetak). Kode QR di bawah nota dibaca halaman Scan Nota.
 * @var array  $trx
 * @var array  $detail
 * @var string $kembali
 * @var string $scan    (khusus petugas) alamat halaman scan
 */
$ambil  = ($trx['metode'] ?? 'antar') === 'ambil';
$sub    = array_sum(array_column($detail, 'subtotal'));
$ongkir = (float) ($trx['ongkir'] ?? 0);
$uang   = $trx['uang_disiapkan'] !== null ? (float) $trx['uang_disiapkan'] : null;
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Nota', 'sub' => $trx['kode_transaksi'], 'kiri' => 'back', 'kembali' => $kembali, 'kanan' => 'kosong', 'tanpaTab' => true, 'tanpaKaki' => true,
    'menu' => isset($scan) ? 'Pesanan Masuk' : 'Pesanan Saya']);
$garis = '<hr style="border:0;border-top:1px dashed #555;margin:8px 0">';
?>
<?= $this->section('content') ?>
<div class="kol g18" style="align-items:center;gap:18px;padding:8px 0 28px">
    <div class="tengah tidak-dicetak"><h1 class="t24">Nota pesanan</h1><p class="mu" style="margin-top:2px">Tampilan layar sebelum dicetak. Nota selalu terang karena untuk dicetak.</p></div>
    <div class="baris g10 bungkus tidak-dicetak" style="justify-content:center">
        <button class="bt" type="button" onclick="window.print()"><?= ikon('print', 17) ?> Cetak nota</button>
        <?php if (isset($scan)): ?><a class="bt o" href="<?= esc($scan, 'attr') ?>"><?= ikon('scan', 17) ?> Buka halaman scan</a><?php endif; ?>
        <a class="bt o" href="<?= esc($kembali, 'attr') ?>"><?= ikon('back', 16) ?> Kembali</a>
    </div>
    <div class="kertas-nota">
        <div class="tengah"><span style="display:inline-flex;align-items:center;gap:6px"><?= logo_tanda(26) ?><b style="font-size:18px"><?= esc(strtoupper((string) toko('nama'))) ?></b></span><div style="font-size:11px">Toko Sembako · <?= esc(toko_jam()) ?></div><div style="font-size:10px"><?= esc(toko('alamat')) ?></div><div style="font-size:10px">WA <?= esc(tampil_hp((string) toko('wa'))) ?></div></div>
        <?= $garis ?>
        <div style="font-size:11px;display:grid;grid-template-columns:1fr auto;gap:1px 8px">
            <span>No</span><span><?= esc($trx['kode_transaksi']) ?></span>
            <span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></span>
            <span>Pelanggan</span><span><?= esc($trx['pelanggan'] ?? $trx['nama_penerima'] ?? '-') ?></span>
            <span>Kasir</span><span><?= esc($trx['kasir'] ?? '-') ?></span>
            <span>Status</span><span><?= esc(status_label($trx['status'], $trx['metode'])) ?></span>
            <span>Terima</span><span><?= $ambil ? 'Ambil di toko' : 'Diantar' ?></span>
        </div>
        <?php if (! $ambil && $trx['alamat']): ?><div style="font-size:11px;margin-top:4px">Alamat: <?= esc($trx['alamat']) ?></div><?php endif; ?>
        <?= $garis ?>
        <?php foreach ($detail as $d): ?>
            <div><?= esc($d['nama']) ?></div>
            <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:5px"><span>&nbsp;&nbsp;<?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?> x <?= rupiah($d['harga_satuan']) ?></span><span style="font-size:13px"><?= rupiah($d['subtotal']) ?></span></div>
        <?php endforeach; ?>
        <?= $garis ?>
        <div style="display:flex;justify-content:space-between"><span>Subtotal</span><span><?= rupiah($sub) ?></span></div>
        <div style="display:flex;justify-content:space-between"><span>Ongkir</span><span><?= rupiah($ongkir) ?></span></div>
        <div style="display:flex;justify-content:space-between;font-weight:bold;font-size:15px"><span>TOTAL</span><span><?= rupiah($trx['total']) ?></span></div>
        <div style="display:flex;justify-content:space-between"><span>Bayar</span><span><?= esc($trx['metode_bayar'] ?? 'COD') ?></span></div>
        <?php if ($uang !== null): ?>
            <div style="display:flex;justify-content:space-between"><span>Uang disiapkan</span><span><?= rupiah($uang) ?></span></div>
            <?php if ($uang >= (float) $trx['total']): ?><div style="display:flex;justify-content:space-between"><span>Kembalian</span><span><?= rupiah($uang - (float) $trx['total']) ?></span></div><?php endif; ?>
        <?php endif; ?>
        <?php if ($trx['catatan']): ?><div style="font-size:11px;margin-top:4px">Catatan: <?= esc($trx['catatan']) ?></div><?php endif; ?>
        <?= $garis ?>
        <?php if ($ambil && $trx['kode_pengambilan']): ?>
            <div style="text-align:center;font-weight:bold;letter-spacing:2px;border:1px dashed #111;padding:4px;margin:6px 0"><?= esc($trx['kode_pengambilan']) ?></div>
        <?php endif; ?>
        <div style="text-align:center;margin-top:8px">
            <div class="qr" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>" style="width:130px;height:130px;margin:0 auto"></div>
            <div style="font-size:11px;margin-top:2px">Scan untuk membuka pesanan</div>
        </div>
        <?= $garis ?>
        <div style="text-align:center;font-size:11px">Terima kasih sudah berbelanja<br>di <?= esc(toko('nama')) ?></div>
    </div>
</div>
<style>
    .kertas-nota { width: 330px; max-width: 100%; background: #fff; color: #111; border-radius: 6px; padding: 18px 16px; font: 13px/1.45 'Courier New', monospace; box-shadow: var(--cd-sh); }
    .kertas-nota .tanda { --lg-atas-ln: #AEB4A6; --lg-kiri-ln: #AEB4A6; --lg-w: 1.6; --lg-kanan: #2E312D; }
    .kertas-nota .qr svg { width: 100%; height: 100%; }
    @media print {
        @page { margin: 6mm; }
        body > *:not(main) { display: none !important; }
        .kertas-nota { width: 72mm; box-shadow: none; padding: 0; border-radius: 0; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@2.0.4/dist/qrcode.js"></script>
<script src="<?= base_url('js/qr.js') ?>"></script>
<?= $this->endSection() ?>