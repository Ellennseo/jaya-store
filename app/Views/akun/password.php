<?php
/**
 * Ganti password. $wajib = true kalau akun memakai password sementara dari admin (harus diganti dulu).
 * @var bool  $wajib
 * @var array $user
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true, 'errorSendiri' => true]);
$umum = array_filter((array) session()->getFlashdata('errors'), 'is_int', ARRAY_FILTER_USE_KEY);
?>
<?= $this->section('content') ?>
<?php ob_start(); ?>
<?php if ($wajib): ?>
    <div class="info-lime t13"><?= ikon('info', 16) ?><span>Akun ini memakai password sementara dari admin. Ganti dulu dengan password milik Anda sendiri sebelum lanjut.</span></div>
<?php endif; ?>
<?php if ($umum): ?><div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($umum as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>
<form method="post" action="<?= site_url('akun/password') ?>" class="kol g14" novalidate>
    <?= csrf_field() ?>
    <?= isian(['nama' => 'lama', 'label' => $wajib ? 'Password sementara dari admin' : 'Password sekarang', 'tipe' => 'password', 'wajib' => true, 'attr' => ' autocomplete="current-password"']) ?>
    <?= view('auth/_sandi_baru') ?>
    <button type="submit" class="geser"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks">Simpan password baru</span><span class="panah" aria-hidden="true">› › ›</span></button>
</form>
<div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Setelah disimpan, HP dan laptop lain yang memakai "Ingat saya" harus masuk ulang demi keamanan.</span></div>
<?php if ($wajib): ?><p class="mu tengah t13"><a href="<?= site_url('logout') ?>">Keluar dulu</a></p><?php endif; ?>
<?php $isi = ob_get_clean(); ?>
<?= view('auth/_layar', ['kembali' => $wajib ? site_url('logout') : site_url('akun'), 'labelKembali' => $wajib ? 'Keluar' : 'Kembali ke akun', 'ikon' => 'lock',
    'judul2' => $wajib ? 'Buat password Anda' : 'Ganti password', 'sub' => 'Untuk akun ' . esc($user['email']), 'isi' => $isi]) ?>
<?= $this->endSection() ?>