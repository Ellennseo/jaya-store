<?php
/**
 * Tombol aksi kasir untuk satu pesanan, sesuai statusnya:
 * dipesan -> Proses, diproses -> Tandai siap, siap -> Selesaikan, ditambah Batal selama belum selesai.
 * Warna tombol mengikuti langkahnya (kelas aksi-proses, aksi-siap, aksi-selesai di jaya.css).
 *
 * Dipakai di Pesanan Masuk (tabel dan kartu HP) dan di detail pesanan staf.
 * @var array       $t      baris transaksi (minimal id dan status)
 * @var string      $gaya   'tabel' (tombol kecil, tulisan pendek), 'kartu' (HP), atau 'detail'
 * @var string|null $hanya  null = dua-duanya, 'lanjut' = hanya langkah berikutnya, 'batal' = hanya Batal
 * @var string      $kelas  kelas tambahan untuk tombol, misalnya 'w-100'
 */
$gaya    = $gaya ?? 'tabel';
$hanya   = $hanya ?? null;
$kelas   = $kelas ?? '';
$ukuran  = $gaya === 'tabel' ? 'btn-sm' : '';
$berikut = status_berikutnya($t['status']);

$tulisan = [
    'tabel'  => ['proses' => 'Proses', 'siap' => 'Siap', 'selesai' => 'Selesai'],
    'kartu'  => ['proses' => 'Proses pesanan', 'siap' => 'Tandai siap', 'selesai' => 'Selesaikan'],
    'detail' => ['proses' => 'Proses pesanan', 'siap' => 'Tandai siap', 'selesai' => 'Selesaikan pesanan'],
][$gaya] ?? [];
?>
<?php if ($berikut && $hanya !== 'batal'): ?>
    <form method="post" action="<?= site_url('staff/pesanan/' . $berikut[0] . '/' . $t['id']) ?>" class="m-0">
        <?= csrf_field() ?>
        <button class="btn <?= $ukuran ?> aksi-<?= esc($berikut[0], 'attr') ?> text-nowrap <?= esc($kelas, 'attr') ?>">
            <?php if ($gaya === 'detail'): ?><i class="bi bi-check-lg me-1"></i><?php endif; ?><?= esc($tulisan[$berikut[0]] ?? $berikut[1]) ?>
        </button>
    </form>
<?php endif; ?>
<?php if (in_array($t['status'], status_aktif(), true) && $hanya !== 'lanjut'): ?>
    <form method="post" action="<?= site_url('staff/pesanan/batal/' . $t['id']) ?>" class="m-0"
          onsubmit="return confirm('Batalkan pesanan <?= esc($t['kode_transaksi'] ?? '', 'js') ?>?')">
        <?= csrf_field() ?>
        <button class="btn <?= $ukuran ?> btn-outline-danger <?= esc($kelas, 'attr') ?>"><?= $gaya === 'detail' ? 'Batalkan' : 'Batal' ?></button>
    </form>
<?php endif; ?>