<?php
/**
 * Tombol aksi kasir untuk satu pesanan, sesuai statusnya:
 * dipesan -> Proses, diproses -> Tandai siap, siap -> Selesaikan, ditambah Batal selama belum selesai.
 * Dipakai di daftar Pesanan Masuk (staff/pesanan.php) dan di detail pesanan staf (pesanan/detail.php).
 * @var array  $t       baris transaksi (minimal id dan status)
 * @var string $ukuran  'btn-sm' untuk tabel, '' untuk halaman detail
 */
$ukuran   = $ukuran ?? 'btn-sm';
$berikut  = status_berikutnya($t['status']);
?>
<?php if ($berikut): ?>
    <form method="post" action="<?= site_url('staff/pesanan/' . $berikut[0] . '/' . $t['id']) ?>">
        <?= csrf_field() ?><button class="btn <?= $ukuran ?> btn-success text-nowrap"><?= esc($berikut[1]) ?></button>
    </form>
<?php endif; ?>
<?php if (in_array($t['status'], status_aktif(), true)): ?>
    <form method="post" action="<?= site_url('staff/pesanan/batal/' . $t['id']) ?>"
          onsubmit="return confirm('Batalkan pesanan ini?')">
        <?= csrf_field() ?><button class="btn <?= $ukuran ?> btn-outline-danger">Batal</button>
    </form>
<?php endif; ?>