<?php
/**
 * Isi kotak kuning "Tunjukkan kode QR ini ke kasir" di detail pesanan pelanggan.
 * @var array  $trx
 * @var string $kodeAmbil  kode pengambilan, misalnya AMB-7KQP
 */
?>
<p class="fw-bold mb-2">Tunjukkan kode QR ini ke kasir</p>
<div class="qr-kertas">
    <div class="qr" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>"></div>
    <div class="qr-teks"><?= esc($trx['kode_transaksi']) ?></div>
</div>
<p class="mt-2 mb-1">Kode pengambilan <span class="kode-besar"><?= esc($kodeAmbil) ?></span></p>
<p class="small fw-semibold mb-0">Naikkan kecerahan layar supaya mudah di-scan.</p>