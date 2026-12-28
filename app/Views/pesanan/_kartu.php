<?php
/**
 * Kartu satu pesanan di daftar Pesanan Saya.
 * @var array $p baris transaksi
 */
$ambil = ($p['metode'] ?? 'antar') === 'ambil';
?>
<article class="cd p14 kol g8">
    <div class="rw"><b><?= esc($p['kode_transaksi']) ?></b><?= pil_status($p['status'], $p['metode']) ?></div>
    <div class="mu t12"><?= tgl($p['tanggal']) ?> · <?= $ambil ? 'Ambil di toko' : 'Diantar' ?></div>
    <?php if ($ambil && ! empty($p['kode_pengambilan']) && in_array($p['status'], status_aktif(), true)): ?>
        <div class="info-lime t13" style="border-radius:14px;padding:9px 12px">Kode pengambilan <b style="letter-spacing:.06em"><?= esc($p['kode_pengambilan']) ?></b></div>
    <?php endif; ?>
    <div class="rw">
        <b class="t17"><?= rupiah($p['total']) ?></b>
        <div class="baris g6">
            <?php if ($p['status'] === 'dipesan'): ?>
                <form method="post" action="<?= site_url('pesanan/batal/' . $p['id']) ?>" data-konfirm="Batalkan pesanan ini?" data-konfirm-teks="Pesanan {b} dibatalkan dan tidak bisa diaktifkan lagi. Kalau mau ubah isi pesanan, hubungi toko saja." data-konfirm-b="<?= esc($p['kode_transaksi'], 'attr') ?>" data-konfirm-ya="Ya, batalkan pesanan" data-konfirm-tidak="Jangan batalkan">
                    <?= csrf_field() ?><button type="submit" class="bt xs d">Batalkan</button>
                </form>
            <?php endif; ?>
            <a class="bt xs o" href="<?= site_url('pesanan/' . $p['id']) ?>">Detail <?= ikon('chev', 14) ?></a>
        </div>
    </div>
</article>