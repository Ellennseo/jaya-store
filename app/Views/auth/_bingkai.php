<?php
/**
 * Bingkai halaman Masuk dan Daftar.
 * HP: kepala hijau berpola + panel melengkung. Laptop: dua kolom (hijau di kiri, formulir di kanan).
 * @var int    $tinggi  tinggi kepala hijau di HP
 * @var string $judul1  bagian judul berwarna hijau (HP)
 * @var string $judul2
 * @var string $sub
 * @var string $judulL  judul di laptop
 * @var string $subL
 * @var string $isi     formulir (HTML)
 * @var string $bawah   tautan di bawah formulir (HTML)
 */
?>
<div class="auth" style="--tinggi:<?= (int) $tinggi ?>px">
    <div class="bidang auth-bidang">
        <div class="tema hp"><?= tombol_tema(40) ?></div>
        <span class="lp"></span>
        <div class="isi-bidang">
            <a href="<?= site_url('/') ?>" aria-label="<?= esc(toko('nama'), 'attr') ?>, ke katalog" style="text-decoration:none"><span class="merek"><?= logo_tanda(62) ?><span><b class="jaya">Jaya</b><span class="store"> Store</span></span></span></a>
            <h2 class="t34 lp" style="margin-top:22px;max-width:420px">Belanja kebutuhan harian, lebih mudah.</h2>
            <ul class="b7 lp" style="list-style:none;padding:0;margin:18px 0 0;display:flex;flex-direction:column;gap:10px">
                <li class="baris g10"><?= ikon('check', 20, 2.6) ?>Lihat harga dan stok langsung</li>
                <li class="baris g10"><?= ikon('check', 20, 2.6) ?>Pesan sekali jalan, bayar di tempat</li>
                <li class="baris g10"><?= ikon('check', 20, 2.6) ?>Pantau status pesanan kapan saja</li>
            </ul>
        </div>
        <div class="b7 t13 lp">© <?= date('Y') ?> <span style="color:#3A5A00">Jaya</span> Store</div>
    </div>
    <div class="auth-panel">
        <div class="tema lp"><?= tombol_tema(44) ?></div>
        <div class="wadah-form">
            <h1 class="hp"><span class="lm"><?= esc($judul1) ?></span> <?= esc($judul2) ?></h1>
            <p class="mu hp" style="margin:8px 0 20px"><?= esc($sub) ?></p>
            <h1 class="t30 lp"><?= esc($judulL) ?></h1>
            <p class="mu lp" style="margin:6px 0 24px"><?= esc($subL) ?></p>
            <?= $isi ?>
            <?= $bawah ?>
        </div>
    </div>
</div>