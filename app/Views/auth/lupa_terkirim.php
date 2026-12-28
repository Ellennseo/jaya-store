<?php
/**
 * @var string $samar   email yang disamarkan, misalnya pe*******@jaya.test
 * @var string $domain
 * @var int    $sisa    detik sebelum boleh kirim ulang
 */
$link = session()->getFlashdata('link_reset');
$buka = in_array($domain, ['gmail.com', 'googlemail.com'], true) ? 'https://mail.google.com/mail/u/0/#inbox'
    : (in_array($domain, ['yahoo.com', 'yahoo.co.id'], true) ? 'https://mail.yahoo.com' : 'mailto:');
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true]);
ob_start(); ?>
<section class="cd p16 kol g12">
    <?php foreach ([1 => 'Buka email dari ' . esc(toko('nama')) . '.', 2 => 'Tekan tombol <b>Buat password baru</b>.', 3 => 'Masuk lagi pakai password baru.'] as $i => $t): ?>
        <div class="baris g12" style="align-items:flex-start"><b class="lingkar t12" style="width:24px;height:24px;background:var(--sf2)"><?= $i ?></b><span class="t14"><?= $t ?></span></div>
    <?php endforeach; ?>
</section>
<?php if ($link): ?>
    <div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Mode development: pengiriman email belum diatur di .env, jadi link ditampilkan di sini. <a href="<?= esc($link, 'attr') ?>" class="b8">Buka link reset</a></span></div>
<?php endif; ?>
<a class="bt o w h50" href="<?= esc($buka, 'attr') ?>" <?= $buka !== 'mailto:' ? 'target="_blank" rel="noopener"' : '' ?>><?= ikon('mail', 16) ?> Buka aplikasi email</a>
<form method="post" action="<?= site_url('lupa-password/kirim-ulang') ?>" class="mu t13 tengah">
    <?= csrf_field() ?>
    Belum masuk?
    <b class="tx" id="tungguKirim" data-sisa="<?= (int) $sisa ?>" <?= $sisa > 0 ? '' : 'hidden' ?>>Kirim ulang dalam <span>0:<?= str_pad((string) $sisa, 2, '0', STR_PAD_LEFT) ?></span></b>
    <button type="submit" class="tautan-tombol" id="tombolKirim" <?= $sisa > 0 ? 'hidden' : '' ?>>Kirim ulang link</button>
</form>
<?php $isi = ob_get_clean(); ?>
<?= $this->section('content') ?>
<?= view('auth/_layar', ['kembali' => site_url('login'), 'labelKembali' => 'Kembali ke halaman masuk', 'ikon' => 'mail', 'lime' => true, 'judul2' => 'Cek email Anda',
    'sub' => 'Kalau email itu terdaftar, link reset sudah dikirim ke <b class="tx">' . esc($samar) . '</b>.', 'isi' => $isi]) ?>
<style>.tautan-tombol{background:none;border:0;padding:0;color:var(--aksen);font-weight:800;text-decoration:underline}</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var t = document.getElementById('tungguKirim'), b = document.getElementById('tombolKirim');
    var sisa = Number(t.dataset.sisa);
    if (sisa <= 0) { return; }
    var j = setInterval(function () {
        sisa--;
        t.querySelector('span').textContent = '0:' + String(Math.max(sisa, 0)).padStart(2, '0');
        if (sisa <= 0) { clearInterval(j); t.hidden = true; b.hidden = false; }
    }, 1000);
})();
</script>
<?= $this->endSection() ?>