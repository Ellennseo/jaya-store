<?php
$errors = flash_errors();
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true, 'errorSendiri' => true]);
ob_start(); ?>
<?php if (galat('email') === null && $errors): ?>
    <div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div>
<?php endif; ?>
<form method="post" action="<?= site_url('lupa-password') ?>" class="kol g14" novalidate>
    <?= csrf_field() ?>
    <?= isian(['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'ph' => 'nama@email.com', 'wajib' => true, 'attr' => ' autocomplete="email" inputmode="email" autofocus']) ?>
    <button type="submit" class="geser"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Kirim link reset</span><span class="panah" aria-hidden="true">› › ›</span></button>
</form>
<div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Link berlaku 30 menit dan hanya bisa dipakai sekali. Tidak ada email? Cek folder Spam atau Promosi.</span></div>
<p class="mu tengah">Ingat password? <a href="<?= site_url('login') ?>" class="b8">Masuk</a></p>
<?php $isi = ob_get_clean(); ?>
<?= $this->section('content') ?>
<?= view('auth/_layar', ['kembali' => site_url('login'), 'labelKembali' => 'Kembali ke halaman masuk', 'ikon' => 'lock', 'judul2' => 'Lupa password?',
    'sub' => 'Masukkan email akun Anda. Kami kirim link untuk membuat password baru.', 'isi' => $isi]) ?>
<?= $this->endSection() ?>