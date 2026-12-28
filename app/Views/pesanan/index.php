<?php
/**
 * Pesanan Saya (pelanggan).
 * @var array  $pesanan
 * @var string $tab
 * @var array  $daftarTab
 * @var int    $jumlahSemua
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pesanan Saya', 'sub' => $jumlahSemua . ' pesanan', 'tab' => 'Pesanan', 'menu' => 'Pesanan Saya', 'atas' => true]);
?>
<?= $this->section('content') ?>
<div class="judul-l lp"><div><h1>Pesanan Saya</h1><p class="mu"><?= $jumlahSemua ?> pesanan · status diperbarui otomatis</p></div></div>
<div class="baris-chip" style="padding-top:6px;padding-bottom:14px">
    <?php foreach ($daftarTab as $kunci => $tulisan): ?>
        <a class="ch <?= $tab === $kunci ? 'on' : '' ?>" href="<?= site_url('pesanan') . ($kunci === 'semua' ? '' : '?tab=' . $kunci) ?>" <?= $tab === $kunci ? 'aria-current="page"' : '' ?>><?= esc($tulisan) ?></a>
    <?php endforeach; ?>
</div>

<?php if (! $pesanan): ?>
    <div class="kosong">
        <span class="lingkar"><?= ikon('receipt', 42, 1.8) ?></span>
        <h2><?= $tab === 'semua' ? 'Belum ada pesanan' : 'Tidak ada pesanan di sini' ?></h2>
        <p><?= $tab === 'semua' ? 'Pesanan yang kamu buat akan tampil di sini, lengkap dengan statusnya.' : 'Coba lihat tab lain.' ?></p>
        <a class="bt" href="<?= site_url('/') ?>" style="margin-top:6px"><?= ikon('home', 16) ?> Mulai belanja</a>
    </div>
<?php else: ?>
    <div class="grid-pesanan">
        <?php foreach ($pesanan as $p): ?><?= view('pesanan/_kartu', ['p' => $p]) ?><?php endforeach; ?>
    </div>
<?php endif; ?>
<style>.grid-pesanan{display:flex;flex-direction:column;gap:12px}@media(min-width:992px){.grid-pesanan{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}}</style>
<?= $this->endSection() ?>