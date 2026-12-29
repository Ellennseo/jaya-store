<?php
/**
 * @var string $peran peran akun yang sedang masuk
 * @var array  $boleh peran yang boleh membuka halaman itu
 */
$staf  = $peran !== 'pelanggan';
$nama  = ['admin' => 'admin', 'kasir' => 'kasir', 'pemilik' => 'pemilik toko', 'pelanggan' => 'pelanggan'];
$boleh = array_values(array_filter((array) ($boleh ?? []), static fn ($r) => $r !== $peran));
$untuk = $boleh ? implode(' dan ', array_map(static fn ($r) => $nama[$r] ?? $r, $boleh)) : '';
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => '', 'kiri' => 'back', 'kembali' => site_url($staf ? 'dashboard' : '/'), 'kanan' => 'kosong', 'tab' => '', 'menu' => '', 'tanpaTab' => true]);
?>
<?= $this->section('content') ?>
<div style="max-width:520px;margin:0 auto">
    <div class="kosong">
        <span class="lingkar koral"><?= ikon('lock', 42, 1.8) ?></span>
        <h2><?= $staf ? 'Halaman ini bukan untuk akunmu' : 'Halaman ini khusus petugas toko' ?></h2>
        <p>Kamu masuk sebagai <b class="tx"><?= esc($peran) ?></b>. <?= $staf ? ($untuk ? 'Halaman ini khusus ' . esc($untuk) . '.' : 'Halaman ini hanya bisa dibuka peran lain.') : 'Halaman kasir dan admin hanya bisa dibuka akun petugas.' ?></p>
    </div>
    <div class="kol g10" style="padding:14px 4px">
        <a class="bt w h52" href="<?= site_url($staf ? 'dashboard' : '/') ?>"><?= ikon('home', 16) ?> <?= $staf ? 'Kembali ke dashboard' : 'Kembali ke katalog' ?></a>
        <a class="bt o w h52" href="<?= site_url('logout') ?>"><?= ikon('logout', 16) ?> Keluar, lalu masuk sebagai <?= $staf ? esc($boleh ? ($nama[$boleh[0]] ?? $boleh[0]) : 'petugas lain') : 'petugas' ?></a>
    </div>
    <div class="kotak-info" style="margin:4px"><?= ikon('info', 18, 2.2) ?><span>Kode galat 403. Kalau kamu petugas dan tetap melihat pesan ini, minta admin memeriksa peran akunmu.</span></div>
</div>
<?= $this->endSection() ?>