<?php
/**
 * Pesanan Masuk (kasir dan admin). Halaman memuat ulang sendiri saat ada pesanan baru atau status berubah
 * (lihat "pembaruan otomatis" di public/js/jaya.js dan atribut <body> di layouts/main.php).
 * @var array  $pesanan
 * @var string $tab
 * @var string $cari
 * @var array  $daftarTab
 * @var int    $berjalan
 * @var int    $baru
 * @var float  $hariIni
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pesanan Masuk', 'sub' => $berjalan ? $berjalan . ' pesanan berjalan' : 'Belum ada pesanan', 'tab' => 'Pesanan', 'menu' => 'Pesanan Masuk', 'atas' => true]);
$labelTab = static fn (string $k, string $t): string => $k === 'berjalan' ? $t . ' (' . $berjalan . ')' : $t;
$url = static fn (string $k): string => site_url('staff/pesanan') . '?' . http_build_query(array_filter(['tab' => $k === 'berjalan' ? null : $k, 'cari' => $cari ?: null]));
?>
<?= $this->section('content') ?>
<div class="judul-l lp">
    <div><h1>Pesanan Masuk</h1><p class="mu">Proses pesanan dari atas. Stok berkurang saat pesanan ditandai Selesai.</p></div>
    <form class="cari" action="<?= site_url('staff/pesanan') ?>" method="get" role="search" style="width:320px">
        <?= ikon('search', 18) ?><input type="search" name="cari" value="<?= esc($cari) ?>" aria-label="Cari kode atau nama" placeholder="Cari kode atau nama">
        <?php if ($tab !== 'berjalan'): ?><input type="hidden" name="tab" value="<?= esc($tab, 'attr') ?>"><?php endif; ?>
    </form>
</div>

<div class="grid2 hp" style="gap:10px;padding-top:4px">
    <div class="<?= $hariIni > 0 ? 'stat lime' : 'cd stat' ?>" style="padding:14px"><div class="t12 b7 <?= $hariIni > 0 ? '' : 'mu' ?>">Penjualan hari ini</div><div class="t22 b8"><?= rupiah_ringkas($hariIni) ?></div></div>
    <div class="cd stat" style="padding:14px"><div class="mu t12 b7">Pesanan baru</div><div class="t22 b8" style="<?= $baru ? 'color:var(--kuning)' : '' ?>"><?= $baru ?></div></div>
</div>

<div class="rw bungkus" style="padding:14px 0 16px;gap:10px">
    <div class="baris-chip">
        <?php foreach ($daftarTab as $k => $t): ?>
            <a class="ch <?= $tab === $k ? 'on' : '' ?>" href="<?= $url($k) ?>" <?= $tab === $k ? 'aria-current="page"' : '' ?>><?= esc($labelTab($k, $t)) ?></a>
        <?php endforeach; ?>
    </div>
    <span class="pl abu-lm h30 lp"><span class="titik"></span>Terhubung · diperbarui <span data-jam-pantau><?= date('H.i') ?></span></span>
</div>
<?php if ($cari !== ''): ?><p class="mu" style="margin:-6px 0 12px">Hasil untuk <b class="tx">"<?= esc($cari) ?>"</b> · <a href="<?= site_url('staff/pesanan') . ($tab !== 'berjalan' ? '?tab=' . $tab : '') ?>">Hapus pencarian</a></p><?php endif; ?>

<?php if (! $pesanan): ?>
    <div class="kosong">
        <span class="lingkar"><?= ikon('receipt', 42, 1.8) ?></span>
        <h2><?= $cari !== '' ? 'Pesanan tidak ditemukan' : ($tab === 'berjalan' ? 'Belum ada pesanan baru' : 'Belum ada pesanan di sini') ?></h2>
        <p><?= $cari !== '' ? 'Periksa lagi kode atau nama yang diketik.' : 'Pesanan baru muncul di sini otomatis, disertai bunyi pemberitahuan. Tidak perlu memuat ulang halaman.' ?></p>
    </div>
    <div class="baris" style="justify-content:center;padding:6px 0"><span class="pl abu-lm h30"><span class="titik"></span>Terhubung · diperbarui <span data-jam-pantau><?= date('H.i') ?></span></span></div>
    <?php if (session()->get('role') === 'kasir'): ?>
        <div style="padding:14px 0;max-width:420px;margin:0 auto"><a class="bt o w" href="<?= site_url('staff/scan') ?>"><?= ikon('scan', 16) ?> Scan nota pelanggan</a></div>
    <?php endif; ?>
<?php else: ?>
    <!-- Laptop: tabel -->
    <div class="cd lp" style="overflow:hidden">
        <div class="gulir-x"><table class="tb">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Metode</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($pesanan as $p): $ambil = $p['metode'] === 'ambil'; ?>
                <tr>
                    <td><b><?= esc($p['kode_transaksi']) ?></b></td>
                    <td><?= esc($p['pelanggan'] ?? $p['nama_penerima'] ?? '-') ?></td>
                    <td class="mu nowrap"><?= tgl($p['tanggal'], 'pendek') ?></td>
                    <td><?= $ambil ? 'Ambil' : 'Diantar' ?><?php if ($ambil && $p['kode_pengambilan']): ?><div class="mu t12"><?= esc($p['kode_pengambilan']) ?></div><?php endif; ?></td>
                    <td class="nowrap"><b><?= rupiah($p['total']) ?></b></td>
                    <td><?= pil_status($p['status'], $p['metode']) ?></td>
                    <td><div class="baris g6">
                        <?= view('staff/_aksi_pesanan', ['trx' => $p]) ?>
                        <a class="bt xs o" href="<?= site_url('staff/pesanan/' . $p['id']) ?>">Detail</a>
                        <a class="ik s32" href="<?= site_url('staff/pesanan/nota/' . $p['id']) ?>" target="_blank" rel="noopener" aria-label="Cetak nota <?= esc($p['kode_transaksi'], 'attr') ?>"><?= ikon('print', 15) ?></a>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>

    <!-- HP: kartu -->
    <div class="hp kol g12">
        <?php foreach ($pesanan as $p): $ambil = $p['metode'] === 'ambil'; ?>
            <article class="cd p14 kol g6">
                <div class="rw"><b><?= esc($p['kode_transaksi']) ?></b><?= pil_status($p['status'], $p['metode']) ?></div>
                <div class="mu t12"><?= esc($p['pelanggan'] ?? $p['nama_penerima'] ?? '-') ?> · <?= tgl($p['tanggal'], 'pendek') ?> · <?= $ambil ? 'Ambil' . ($p['kode_pengambilan'] ? ' ' . esc($p['kode_pengambilan']) : '') : 'Diantar' ?></div>
                <b class="t18"><?= rupiah($p['total']) ?></b>
                <?php if (status_berikutnya($p['status'])): ?>
                    <?php $l = status_berikutnya($p['status']); ?>
                    <form method="post" action="<?= site_url('staff/pesanan/' . $l[0] . '/' . $p['id']) ?>" style="margin-top:4px"><?= csrf_field() ?><button type="submit" class="bt s w" data-getar><?= esc(['proses' => 'Proses pesanan', 'siap' => 'Tandai siap', 'selesai' => 'Selesaikan'][$l[0]]) ?></button></form>
                <?php endif; ?>
                <div class="baris g8" style="margin-top:4px">
                    <?php if (status_berikutnya($p['status'])): ?>
                        <form method="post" action="<?= site_url('staff/pesanan/batal/' . $p['id']) ?>" style="flex:1" data-konfirm="Batalkan pesanan ini?" data-konfirm-teks="Pesanan {b} dibatalkan. Pelanggan langsung melihat status Dibatalkan." data-konfirm-b="<?= esc($p['kode_transaksi'], 'attr') ?>" data-konfirm-ya="Ya, batalkan" data-konfirm-tidak="Jangan batalkan">
                            <?= csrf_field() ?><button type="submit" class="bt s d w">Batal</button>
                        </form>
                    <?php endif; ?>
                    <a class="bt s o" href="<?= site_url('staff/pesanan/' . $p['id']) ?>" style="flex:1">Detail</a>
                    <a class="bt s o" href="<?= site_url('staff/pesanan/nota/' . $p['id']) ?>" target="_blank" rel="noopener" style="flex:1"><?= ikon('print', 15) ?> Nota</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>