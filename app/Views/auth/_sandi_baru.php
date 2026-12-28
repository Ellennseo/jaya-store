<?php
/** Kolom password baru + kekuatan + syarat + ulangi. Dipakai halaman reset dan ganti password. */
?>
<div id="ukurSandi" class="kol g10">
    <?= isian(['nama' => 'password', 'label' => 'Password baru', 'tipe' => 'password', 'wajib' => true, 'attr' => ' autocomplete="new-password" minlength="8" data-kekuatan="ukurSandi"']) ?>
    <div>
        <div class="kekuatan" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <div class="label-kekuatan t12 b7 lm" style="margin-top:6px" aria-live="polite">Belum diisi</div>
    </div>
    <div class="kol g6">
        <div class="syarat" data-syarat="8"><span class="ik-s"><?= ikon('x', 14, 2.6) ?></span>Minimal 8 karakter</div>
        <div class="syarat" data-syarat="campur"><span class="ik-s"><?= ikon('x', 14, 2.6) ?></span>Ada huruf dan angka</div>
        <div class="syarat"><span><?= ikon('info', 14, 2.4) ?></span>Berbeda dari password lama</div>
    </div>
</div>
<?= isian(['nama' => 'konfirmasi', 'label' => 'Ulangi password baru', 'tipe' => 'password', 'wajib' => true, 'attr' => ' autocomplete="new-password"']) ?>