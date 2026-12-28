<?php
/**
 * Bingkai halaman akun sederhana (lupa password, cek email, buat password baru).
 * @var string $kembali  alamat tombol kembali
 * @var string $labelKembali
 * @var string $ikon     ikon lingkaran di atas
 * @var bool   $lime     lingkaran lime (true) atau abu (false)
 * @var string $judul2   judul besar
 * @var string $sub      HTML
 * @var string $isi      HTML
 */
?>
<div class="layar-akun">
    <div class="rw atas-layar">
        <a class="ik" href="<?= esc($kembali, 'attr') ?>" aria-label="<?= esc($labelKembali, 'attr') ?>"><?= ikon('back', 19) ?></a>
        <a class="logo lp" href="<?= site_url('/') ?>" style="font-size:19px"><?= logo_tanda(34) ?><span><b class="jaya">Jaya</b><span class="store"> Store</span></span></a>
        <?= tombol_tema(40) ?>
    </div>
    <div class="kol g14 badan-layar">
        <span class="lingkar <?= ! empty($lime) ? 'bul-lime' : 'bul-sf2' ?>" style="width:72px;height:72px"><?= ikon($ikon, 32, 2.2) ?></span>
        <h1 class="t26"><?= esc($judul2) ?></h1>
        <p class="mu" style="margin-top:-6px"><?= $sub ?></p>
        <?= $isi ?>
    </div>
</div>
<style>
    .layar-akun { max-width: 480px; margin: 0 auto; }
    .layar-akun .atas-layar { padding: 16px 18px 10px; }
    .layar-akun .badan-layar { padding: 8px 22px 28px; }
    @media (min-width: 992px) { .layar-akun { padding-top: 40px; } .layar-akun .badan-layar { background: var(--sf); border: 1px solid var(--ln); border-radius: 28px; padding: 28px; box-shadow: var(--cd-sh); } }
</style>