<?php
/**
 * Tombol langkah berikutnya + Batal untuk satu pesanan (kasir/admin).
 * @var array $trx
 * @var bool  $besar  tombol ukuran biasa (detail pesanan / kartu HP), bukan kecil (tabel)
 * @var bool  $lebar  tombol memenuhi lebar (HP)
 */
$besar  = $besar ?? false;
$lebar  = $lebar ?? false;
$lanjut = status_berikutnya($trx['status']);
if (! $lanjut) {
    return;
}
$label = $besar ? ['proses' => 'Proses pesanan', 'siap' => 'Tandai siap', 'selesai' => 'Selesaikan pesanan'][$lanjut[0]] : $lanjut[1];
$uk    = $besar ? ($lebar ? 'bt w' : 'bt') : 'bt xs';
?>
<form method="post" action="<?= site_url('staff/pesanan/' . $lanjut[0] . '/' . $trx['id']) ?>" style="<?= $lebar ? 'width:100%' : '' ?>">
    <?= csrf_field() ?>
    <button type="submit" class="<?= $uk ?>" data-getar><?= $lanjut[0] === 'selesai' && $besar ? ikon('check', 17, 2.6) : '' ?><?= esc($label) ?></button>
</form>
<form method="post" action="<?= site_url('staff/pesanan/batal/' . $trx['id']) ?>" style="<?= $lebar ? 'width:100%' : '' ?>"
      data-konfirm="Batalkan pesanan ini?" data-konfirm-teks="Pesanan {b} dibatalkan. Pelanggan langsung melihat status Dibatalkan. Stok tidak berubah karena belum dikurangi." data-konfirm-b="<?= esc($trx['kode_transaksi'], 'attr') ?>" data-konfirm-ya="Ya, batalkan" data-konfirm-tidak="Jangan batalkan">
    <?= csrf_field() ?>
    <button type="submit" class="<?= $besar ? ($lebar ? 'bt d w' : 'bt d') : 'bt xs d' ?>">Batal<?= $besar ? 'kan' : '' ?></button>
</form>