<?php
/**
 * @var string $token
 * @var string $email
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true, 'errorSendiri' => true]);
$umum = array_filter((array) session()->getFlashdata('errors'), 'is_int', ARRAY_FILTER_USE_KEY);
?>
<?= $this->section('content') ?>
<?php ob_start(); ?>
<?php if ($umum): ?><div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($umum as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>
<form method="post" action="<?= site_url('reset-password/' . $token) ?>" class="kol g14" novalidate>
    <?= csrf_field() ?>
    <?= view('auth/_sandi_baru') ?>
    <button type="submit" class="geser"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Simpan password baru</span><span class="panah" aria-hidden="true">› › ›</span></button>
</form>
<div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Setelah disimpan, Anda keluar dari semua HP dan laptop lain demi keamanan.</span></div>
<?php $isi = ob_get_clean(); ?>
<?= view('auth/_layar', ['kembali' => site_url('login'), 'labelKembali' => 'Batal', 'ikon' => 'lock', 'judul2' => 'Buat password baru',
    'sub' => 'Untuk akun ' . esc($email), 'isi' => $isi]) ?>
<?= $this->endSection() ?>