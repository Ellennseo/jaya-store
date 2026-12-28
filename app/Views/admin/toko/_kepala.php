<?php
/**
 * Judul dan tab halaman Pengaturan Toko.
 * @var string $aktif  data | kasir | whatsapp
 * @var string $sub
 */
?>
<div class="judul-l lp"><div><h1>Pengaturan Toko</h1><p class="mu"><?= esc($sub) ?></p></div></div>
<p class="mu hp" style="margin:0 0 12px"><?= esc($sub) ?></p>
<div class="tab-toko baris-chip">
    <?php foreach ([['data', 'admin/toko', 'store', 'Data toko'], ['kasir', 'admin/toko/kasir', 'user', 'Akun kasir'], ['whatsapp', 'admin/toko/whatsapp', 'wa', 'Balasan WhatsApp']] as [$k, $u, $ik, $t]): ?>
        <a class="ch h42 <?= $aktif === $k ? 'on' : '' ?>" href="<?= site_url($u) ?>" <?= $aktif === $k ? 'aria-current="page"' : '' ?>><?= ikon($ik, 16) ?> <?= $t ?></a>
    <?php endforeach; ?>
</div>