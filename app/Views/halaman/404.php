<?php
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => '', 'kiri' => 'back', 'kembali' => site_url('/'), 'labelKembali' => 'Ke katalog', 'tab' => '', 'menu' => '']);
?>
<?= $this->section('content') ?>
<div class="kol tengah g14" style="align-items:center;padding:40px 0 30px">
    <div class="baris g6 b8 lm angka-404" aria-hidden="true" style="letter-spacing:-.06em;line-height:1">4<span><?= logo_tanda(110) ?></span>4</div>
    <h1 class="t30">Halaman tidak ditemukan</h1>
    <p class="mu t15" style="max-width:460px">Mungkin link-nya sudah berubah, salah ketik, atau produknya sudah tidak dijual lagi.</p>
    <div class="baris g10 bungkus" style="justify-content:center;margin-top:6px">
        <a class="bt" href="<?= site_url('/') ?>"><?= ikon('home', 16) ?> Ke katalog</a>
        <a class="bt o" href="<?= esc(wa_toko(), 'attr') ?>" target="_blank" rel="noopener"><?= ikon('wa', 16) ?> Tanya toko</a>
    </div>
    <form action="<?= site_url('/') ?>" method="get" style="width:100%;max-width:460px;margin-top:18px;text-align:left" role="search">
        <label class="lb" for="cari404">Atau cari langsung</label>
        <div class="baris g8"><input id="cari404" class="in" name="cari" placeholder="Cari beras, minyak, gula…"><button class="bt" type="submit" aria-label="Cari" style="height:48px"><?= ikon('search', 16) ?></button></div>
    </form>
</div>
<style>.angka-404{font-size:120px}.angka-404 svg{width:110px;height:110px}@media(max-width:600px){.angka-404{font-size:84px}.angka-404 svg{width:78px;height:78px}}</style>
<?= $this->endSection() ?>