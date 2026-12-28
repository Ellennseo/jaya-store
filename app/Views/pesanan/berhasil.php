<?php
/**
 * Pesanan berhasil dibuat (tampil sekali sesudah checkout).
 * @var array $trx
 * @var array $detail
 */
$ambil = ($trx['metode'] ?? 'antar') === 'ambil';
$total = (float) $trx['total'];
$uang  = $trx['uang_disiapkan'] !== null ? (float) $trx['uang_disiapkan'] : null;
$namaDepan = explode(' ', trim((string) session()->get('nama')))[0];
$this->extend('layouts/main');
$this->setVar('kepala', ['mode' => 'tanpa', 'tab' => 'Pesanan', 'menu' => 'Pesanan Saya']);
$langkah = [
    ['Pesanan diterima toko', 'Baru saja, ' . date('H.i', strtotime($trx['tanggal']))],
    ['Diproses kasir', 'Biasanya 5-15 menit'],
    $ambil ? ['Siap diambil di toko', 'Tunjukkan kode pengambilan ke kasir'] : ['Diantar ke alamat', 'Kurir toko mengantar'],
    ['Selesai', $ambil ? 'Bayar tunai di kasir' : 'Bayar tunai saat barang sampai'],
];
?>
<?= $this->section('content') ?>
<div style="max-width:560px;margin:0 auto">
    <div class="kol tengah g10" style="align-items:center;padding:46px 6px 8px">
        <span class="lingkar bul-lime" style="width:96px;height:96px"><?= ikon('check', 46, 2.2) ?></span>
        <h1 class="t24" style="margin-top:8px">Pesanan berhasil dibuat</h1>
        <p class="mu t14" style="max-width:300px">Terima kasih, <?= esc($namaDepan) ?>. Toko sudah menerima pesanan kamu dan akan segera memprosesnya.</p>
    </div>
    <div class="kol g12" style="padding:14px 0 28px">
        <section class="cd p16 kol g10">
            <div class="rw"><span class="mu">Nomor pesanan</span><b><?= esc($trx['kode_transaksi']) ?></b></div>
            <div class="rw"><span class="mu">Cara terima</span><b><?= $ambil ? 'Ambil di toko' : 'Diantar' ?></b></div>
            <?php if ($ambil): ?>
                <div class="rw"><span class="mu">Kode pengambilan</span><b class="lm" style="letter-spacing:.06em"><?= esc($trx['kode_pengambilan']) ?></b></div>
            <?php else: ?>
                <div class="rw atas"><span class="mu" style="flex:none">Alamat</span><b class="kanan" style="max-width:240px"><?= esc((string) $trx['alamat']) ?></b></div>
            <?php endif; ?>
            <hr class="dv">
            <div class="rw"><b>Total bayar (COD)</b><b class="lm t22"><?= rupiah($total) ?></b></div>
            <div class="mu t12">
                <?php if ($uang !== null && $uang > $total): ?>
                    Siapkan uang tunai <?= rupiah($uang) ?>. Kembalian <?= rupiah($uang - $total) ?> disiapkan <?= $ambil ? 'kasir' : 'kurir' ?>.
                <?php else: ?>
                    Siapkan uang tunai <?= rupiah($total) ?><?= $ambil ? ', bayar di kasir saat mengambil.' : ' saat barang sampai.' ?>
                <?php endif; ?>
            </div>
        </section>
        <section class="cd p16 kol g14">
            <h2 class="t15">Langkah selanjutnya</h2>
            <?php foreach ($langkah as $i => [$j, $k]): ?>
                <div class="baris g12" style="align-items:flex-start">
                    <span class="lingkar <?= $i === 0 ? 'bul-lime' : '' ?>" style="width:26px;height:26px;<?= $i === 0 ? '' : 'background:var(--sf2);color:var(--mu)' ?>"><?= $i === 0 ? ikon('check', 14, 3) : '<b class="t12">' . ($i + 1) . '</b>' ?></span>
                    <div><b class="t14 <?= $i === 0 ? '' : 'mu' ?>"><?= $j ?></b><div class="mu t12"><?= $k ?></div></div>
                </div>
            <?php endforeach; ?>
        </section>
        <div class="kotak-info"><?= ikon('bell', 18, 2.2) ?><span>Kami kirim pemberitahuan setiap status pesanan berubah selama halaman ini atau katalog terbuka. <?= $ambil ? 'Kode pengambilan juga ada di detail pesanan.' : 'Toko juga bisa mengabari lewat WhatsApp.' ?>
            <button type="button" class="bt xs o" id="izinNotif" style="display:flex;margin-top:8px" hidden><?= ikon('bell', 13) ?> Izinkan pemberitahuan</button></span></div>
        <a class="bt w h52" href="<?= site_url('pesanan/' . $trx['id']) ?>"><?= ikon('receipt', 17) ?> Lihat status pesanan</a>
        <a class="bt o w h52" href="<?= site_url('/') ?>">Belanja lagi</a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var b = document.getElementById('izinNotif');
    if (!('Notification' in window) || Notification.permission !== 'default') { return; }
    b.hidden = false;
    b.addEventListener('click', function () { Notification.requestPermission().then(function () { b.hidden = true; }); });
})();
</script>
<?= $this->endSection() ?>