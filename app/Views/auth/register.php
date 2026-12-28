<?php
$errors = session()->getFlashdata('errors');
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true, 'errorSendiri' => true]);
$umum = is_array($errors) ? array_filter($errors, 'is_int', ARRAY_FILTER_USE_KEY) : [];

ob_start(); ?>
<form method="post" action="<?= site_url('register') ?>" novalidate>
    <?= csrf_field() ?>
    <?php if ($umum): ?><div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($umum as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>
    <?= isian(['nama' => 'nama', 'label' => 'Nama', 'ph' => 'Nama lengkap Anda', 'wajib' => true, 'attr' => ' autocomplete="name"']) ?>
    <?= isian(['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'ph' => 'nama@email.com', 'wajib' => true, 'attr' => ' autocomplete="email" inputmode="email"']) ?>
    <?= isian(['nama' => 'password', 'label' => 'Password', 'tipe' => 'password', 'ph' => 'Minimal 8 karakter', 'petunjuk' => 'Minimal 8 karakter.', 'wajib' => true, 'attr' => ' autocomplete="new-password" minlength="8"']) ?>
    <?= isian(['nama' => 'konfirmasi', 'label' => 'Ulangi password', 'tipe' => 'password', 'ph' => 'Ketik password yang sama', 'wajib' => true, 'attr' => ' autocomplete="new-password"']) ?>
    <button type="submit" class="geser"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Daftar</span><span class="panah" aria-hidden="true">› › ›</span></button>
</form>
<?php $isi = ob_get_clean(); ?>
<?= $this->section('content') ?>
<?= view('auth/_bingkai', [
    'tinggi' => $errors ? 210 : 250,
    'judul1' => 'Daftar sekali,', 'judul2' => 'belanja kapan saja.', 'sub' => 'Cukup nama, email, dan password.',
    'judulL' => 'Buat akun baru', 'subL' => 'Cukup nama, email, dan password. Gratis.',
    'isi'    => $isi,
    'bawah'  => '<p class="mu tengah" style="margin-top:18px">Sudah punya akun? <a href="' . site_url('login') . '" class="b8">Masuk</a></p>',
]) ?>
<?= $this->endSection() ?>