<?php
/**
 * Masuk. Keadaan khusus: salah password (sisa percobaan), akun dikunci sementara (hitung mundur).
 */
$sisa   = session()->getFlashdata('salah_masuk');
$sampai = (int) session()->getFlashdata('kunci_sampai');
$kunci  = $sampai > time();
$info   = session()->getFlashdata('info');
$errors = flash_errors();
$khusus = $sisa !== null || $kunci || $errors;
$this->extend('layouts/main');
$this->setVar('kepala', ['polos' => true, 'errorSendiri' => true]);

ob_start(); ?>
<form method="post" action="<?= site_url('login') ?>" novalidate>
    <?= csrf_field() ?>
    <?php if ($info): ?>
        <div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span><?= esc($info) ?></span></div>
    <?php endif; ?>
    <?php if ($kunci): ?>
        <div class="kotak-peringatan" role="alert"><?= ikon('lock', 20, 2.2) ?><div><b class="judul">Akun dikunci sementara</b>Terlalu banyak percobaan masuk yang salah. Demi keamanan, coba lagi dalam <b id="hitungKunci" data-sampai="<?= $sampai ?>"><?= gmdate('i:s', $sampai - time()) ?></b> menit.</div></div>
    <?php elseif ($sisa !== null): ?>
        <div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><b class="judul">Email atau password salah</b>Periksa lagi, lalu coba masuk. Sisa <b><?= (int) $sisa ?> kali</b> percobaan sebelum akun dikunci <?= 15 ?> menit.</div></div>
    <?php elseif ($errors): ?>
        <div class="kotak-peringatan" role="alert"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div>
    <?php endif; ?>

    <?= isian(['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'ph' => 'nama@email.com', 'wajib' => true, 'attr' => ' autocomplete="email" inputmode="email"' . ($kunci || $sisa !== null ? '' : ' autofocus')]) ?>

    <?php if ($kunci): ?>
        <div><label class="lb" for="f-password">Password</label><input id="f-password" class="in" type="password" disabled placeholder="Tunggu sampai waktu habis"></div>
        <button class="bt w mati" type="button" disabled style="height:58px"><?= ikon('clock', 17) ?> Bisa masuk lagi pukul <?= date('H.i', $sampai) ?></button>
        <div class="kotak-info"><?= ikon('lock', 18, 2.2) ?><span>Lupa password? Buat password baru sekarang tanpa perlu menunggu. <a href="<?= site_url('lupa-password') ?>" class="b8">Buat password baru</a></span></div>
    <?php else: ?>
        <div>
            <div class="rw" style="margin-bottom:6px"><label class="lb" for="f-password" style="margin:0">Password</label><?php if ($sisa === null): ?><a href="<?= site_url('lupa-password') ?>" class="t12 b7">Lupa password?</a><?php endif; ?></div>
            <?= isian(['nama' => 'password', 'tipe' => 'password', 'wajib' => true, 'galat' => $sisa !== null ? 'Email atau password tidak cocok.' : null, 'attr' => ' autocomplete="current-password"' . ($sisa !== null ? ' autofocus' : '')]) ?>
        </div>
        <?php if ($sisa !== null): ?>
            <a href="<?= site_url('lupa-password') ?>" class="t13 b7" style="margin-top:-4px">Lupa password? Buat yang baru</a>
        <?php else: ?>
            <label class="cek"><input type="checkbox" name="ingat" value="1" <?= old('ingat') ? 'checked' : '' ?>> Ingat saya selama 30 hari</label>
        <?php endif; ?>
        <button type="submit" class="geser"><span class="bul"><?= ikon('right', 20, 2.4) ?></span><span class="teks"><?= $sisa !== null ? 'Coba masuk lagi' : 'Masuk' ?></span><span class="panah" aria-hidden="true">› › ›</span></button>
    <?php endif; ?>
</form>
<?php $isi = ob_get_clean(); ?>
<?= $this->section('content') ?>
<?= view('auth/_bingkai', [
    'tinggi' => $khusus ? 210 : 323,
    'judul1' => $khusus ? 'Masuk' : 'Belanja sembako?', 'judul2' => $khusus ? 'ke akun Anda' : 'Pesan cepat.',
    'sub'    => $khusus ? 'Pakai email yang didaftarkan.' : 'Harga jelas, ambil di toko atau diantar.',
    'judulL' => 'Masuk ke akun Anda', 'subL' => 'Pakai email yang didaftarkan.',
    'isi'    => $isi,
    'bawah'  => '<p class="mu tengah" style="margin-top:18px">Belum punya akun? <a href="' . site_url('register') . '" class="b8">Daftar gratis</a></p>',
]) ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var h = document.getElementById('hitungKunci');
    if (!h) { return; }
    var sampai = Number(h.dataset.sampai) * 1000, selisih = Date.now() - <?= time() ?> * 1000;
    setInterval(function () {
        var sisa = Math.max(0, Math.round((sampai - (Date.now() - selisih)) / 1000));
        h.textContent = String(Math.floor(sisa / 60)).padStart(2, '0') + ':' + String(sisa % 60).padStart(2, '0');
        if (sisa === 0) { window.location.href = window.location.pathname; }
    }, 1000);
})();
</script>
<?= $this->endSection() ?>