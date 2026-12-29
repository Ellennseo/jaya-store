<?php
/**
 * Detail pesanan. Dipakai pelanggan (Pesanan Saya) dan petugas ($staf = true, dari Pesanan Masuk atau scan).
 * @var array  $trx
 * @var array  $detail
 * @var string $kembali
 * @var string $nota
 * @var bool   $staf
 * @var bool   $dariScan
 */
$staf     = $staf ?? false;
$dariScan = $dariScan ?? false;
$ambil    = ($trx['metode'] ?? 'antar') === 'ambil';
$status   = $trx['status'];
$langkah  = status_langkah($status);
$kodeAmbil = (string) ($trx['kode_pengambilan'] ?? '');
$subtotal = array_sum(array_column($detail, 'subtotal'));
$ongkir   = (float) ($trx['ongkir'] ?? 0);
$total    = (float) $trx['total'];
$uang     = $trx['uang_disiapkan'] !== null ? (float) $trx['uang_disiapkan'] : null;
$lanjut   = status_berikutnya($status);
$namaPel  = $trx['pelanggan'] ?? $trx['nama_penerima'] ?? 'Pembeli';
$subJudul = tgl($trx['tanggal']) . ' · ' . ($ambil ? 'Ambil di toko' : 'Diantar');

// Pesan WhatsApp dari toko ke pelanggan (petugas tinggal menekan kirim)
$waPelanggan = '';
if ($staf && ! empty($trx['no_hp'])) {
    $teks = 'Halo ' . $trx['nama_penerima'] . ', pesanan ' . $trx['kode_transaksi'] . ' di ' . toko('nama') . ' ';
    $teks .= match ($status) {
        'dipesan'  => 'sudah kami terima dan segera diproses.',
        'diproses' => 'sedang kami siapkan.',
        'siap'     => $ambil ? "sudah siap diambil.\nKode ambil: " . $kodeAmbil . "\nTotal: " . rupiah($total) . ' (bayar di kasir)' : "sedang diantar ke alamat Anda.\nTotal: " . rupiah($total) . ' (bayar di tempat)',
        'selesai'  => 'sudah selesai. Terima kasih sudah berbelanja!',
        'batal'    => 'kami batalkan. Mohon maaf, silakan hubungi kami bila ada pertanyaan.',
        default    => '',
    };
    if ($status === 'siap' && $ambil) {
        $teks .= "\nToko buka sampai " . jam_titik((string) toko('jam_tutup')) . '. Terima kasih!';
    }
    $waPelanggan = 'https://wa.me/' . nomor_wa((string) $trx['no_hp']) . '?text=' . rawurlencode($teks);
}
$waToko = wa_toko('Halo ' . toko('nama') . ', saya mau tanya pesanan ' . $trx['kode_transaksi'] . '.');

$this->extend('layouts/main');
$this->setVar('kepala', [
    'judul' => $trx['kode_transaksi'], 'sub' => $subJudul, 'kiri' => 'back', 'kembali' => $kembali,
    'labelKembali' => $staf ? 'Kembali ke pesanan masuk' : 'Kembali ke pesanan saya',
    'kanan' => '<a class="ik" href="' . esc($nota, 'attr') . '" target="_blank" rel="noopener" aria-label="Buka nota">' . ikon('print', 18) . '</a>',
    'tab' => 'Pesanan', 'menu' => $staf ? 'Pesanan Masuk' : 'Pesanan Saya', 'tanpaTab' => true,
]);

/** Lingkaran progres "3/4 langkah". */
$cincin = static function (int $n, int $s) {
    $r = $s / 2 - 5; $kel = 2 * M_PI * $r; $isi = $kel * $n / 4;
    return '<div class="cincin" style="width:' . $s . 'px;height:' . $s . 'px"><svg viewBox="0 0 ' . $s . ' ' . $s . '" width="' . $s . '" height="' . $s . '" aria-hidden="true">'
        . '<circle cx="' . ($s / 2) . '" cy="' . ($s / 2) . '" r="' . $r . '" fill="none" stroke="rgba(12,13,11,.18)" stroke-width="6"/>'
        . '<circle cx="' . ($s / 2) . '" cy="' . ($s / 2) . '" r="' . $r . '" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round" stroke-dasharray="' . round($isi, 1) . ' ' . round($kel, 1) . '"/></svg>'
        . '<div class="teks"><b class="t17">' . $n . '/4</b><span style="font-size:9px;font-weight:700">langkah</span></div></div>';
};
$kartuStatus = static function (bool $besar) use ($status, $langkah, $ambil, $trx, $kodeAmbil, $cincin) {
    $kelas = $status === 'batal' ? 'batal' : ($status === 'selesai' ? 'selesai' : '');
    $ikonBesar = $status === 'batal' ? 'x' : ($status === 'selesai' ? 'check' : ($ambil ? 'store' : 'truck'));
    $kiri = $status === 'batal'
        ? '<span class="lingkar" style="width:' . ($besar ? 78 : 64) . 'px;height:' . ($besar ? 78 : 64) . 'px;background:var(--koral);color:var(--on-red)">' . ikon('x', 30, 2.4) . '</span>'
        : $cincin($langkah + 1, $besar ? 78 : 64);
    $pesan = status_pesan($status, $trx['metode'], $kodeAmbil);
    if ($status === 'siap' && $ambil) {
        $pesan = 'Pesanan sudah siap di toko. Tunjukkan kode QR ke kasir.';
    }

    return '<div class="status-besar ' . $kelas . '"' . ($besar ? ' style="padding:20px 22px;gap:18px"' : '') . '>' . $kiri
        . '<div class="isi1"><div class="' . ($besar ? 't24' : 't19') . ' b8">' . esc(status_label($status, $trx['metode'])) . '</div><div class="t12 b6">' . esc($pesan) . '</div></div>'
        . ($status === 'batal' ? '' : '<span class="lingkar bul-ink" style="width:' . ($besar ? 64 : 52) . 'px;height:' . ($besar ? 64 : 52) . 'px">' . ikon($ikonBesar, $besar ? 30 : 24) . '</span>') . '</div>';
};
?>
<?= $this->section('content') ?>
<?php if ($staf && $dariScan): ?>
    <div class="info-lime t14" style="border-radius:18px;padding:12px 18px;margin-bottom:18px;align-items:center">
        <?= ikon('scan', 20) ?><span class="isi1">Dibuka dari scan kode QR.<?= $ambil && $kodeAmbil ? ' Cocokkan kode <b>' . esc($kodeAmbil) . '</b> dengan HP pelanggan sebelum menyerahkan barang.' : ' Periksa nama penerima sebelum menyerahkan barang.' ?></span>
        <a href="<?= site_url('staff/scan') ?>">Scan nota lain</a>
    </div>
<?php endif; ?>

<!-- Judul (laptop) -->
<div class="lp">
    <a class="kembali-l" href="<?= esc($kembali, 'attr') ?>"><?= ikon('back', 14) ?> <?= $staf ? 'Pesanan masuk' : 'Pesanan saya' ?></a>
    <div class="rw atas" style="margin:8px 0 14px">
        <div>
            <div class="baris g12"><h1 class="t32"><?= esc($trx['kode_transaksi']) ?></h1><?= pil_status($status, $trx['metode']) ?></div>
            <p class="mu" style="margin-top:4px"><?= esc($subJudul) ?><?= $staf ? ' · ' . esc($namaPel) : '' ?></p>
        </div>
        <?php if ($staf): ?>
            <div class="baris g10"><?= view('staff/_aksi_pesanan', ['trx' => $trx, 'besar' => true]) ?><a class="bt o" href="<?= esc($nota, 'attr') ?>" target="_blank" rel="noopener"><?= ikon('print', 17) ?> Cetak nota</a></div>
        <?php endif; ?>
    </div>
</div>

<?php if ($staf): ?>
    <div class="langkah-pil" style="margin-bottom:20px">
        <?php foreach (['dipesan', 'diproses', 'siap', 'selesai'] as $i => $st): $lewat = $status !== 'batal' && $i <= $langkah; ?>
            <span class="pl h30 <?= $lewat ? 'lime' : 'abu' ?>"><?= $lewat ? ikon('check', 13, 2.6) : '' ?><?= esc(status_label($st, $trx['metode'])) ?></span>
            <?php if ($i < 3): ?><span class="mu"><?= ikon('right', 14) ?></span><?php endif; ?>
        <?php endforeach; ?>
        <?php if ($status === 'batal'): ?><span class="pl h30 st-batal">Dibatalkan</span><?php endif; ?>
    </div>
    <div class="hp kol g10" style="margin-bottom:16px"><?= view('staff/_aksi_pesanan', ['trx' => $trx, 'besar' => true, 'lebar' => true]) ?></div>
<?php endif; ?>

<div class="dua-kolom <?= $staf ? 'k340' : 'k380' ?>">
    <div class="kol g16">
        <?php if (! $staf): ?>
            <div class="hp"><?= $kartuStatus(false) ?></div>
            <div class="lp"><?= $kartuStatus(true) ?></div>
            <?php if ($ambil && $kodeAmbil && in_array($status, status_aktif(), true)): ?>
                <div class="cd p18 tengah hp">
                    <div class="b8" style="margin-bottom:12px">Tunjukkan kode QR ini ke kasir</div>
                    <div class="qr-kertas"><div class="qr" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>"></div><div class="kode"><?= esc($trx['kode_transaksi']) ?></div></div>
                    <div style="margin-top:12px">Kode pengambilan <b class="lm kode-ambil"><?= esc($kodeAmbil) ?></b></div>
                    <div class="mu t12" style="margin-top:4px">Naikkan kecerahan layar supaya mudah di-scan.</div>
                </div>
            <?php endif; ?>
            <div class="cd hp" style="padding:12px 14px;display:flex;align-items:center;gap:12px">
                <span class="inisial" style="width:46px;height:46px;background:var(--sf2)"><?= $trx['kasir'] ? esc(inisial($trx['kasir'])) : logo_tanda(30) ?></span>
                <div class="isi1"><b><?= esc($trx['kasir'] ?: toko('nama')) ?></b><div class="mu t12"><?= $trx['kasir'] ? 'Kasir · ' . esc(toko('nama')) : ($status === 'dipesan' ? 'Menunggu diproses kasir' : 'Petugas toko') ?></div></div>
                <a class="ik lime" href="<?= esc($waToko, 'attr') ?>" target="_blank" rel="noopener" aria-label="Tanya toko lewat WhatsApp"><?= ikon('wa', 19) ?></a>
            </div>
            <div class="cd p16">
                <ol class="timeline" aria-label="Status pesanan">
                    <?php
                    $daftar = [['receipt', 'Pesanan dibuat'], ['box', 'Diproses kasir'], [$ambil ? 'store' : 'truck', $ambil ? 'Siap diambil' : 'Siap diantar'], ['check', 'Selesai']];
                    foreach ($daftar as $i => [$ik, $t]):
                        $lewat = $status !== 'batal' && $i < $langkah; $kini = $status !== 'batal' && $i === $langkah;
                        $ket = $i === 0 ? date('H.i', strtotime($trx['tanggal'])) : ($kini ? 'Sekarang' : ($lewat ? 'Sudah' : '-'));
                        ?>
                        <li class="<?= $lewat ? 'lewat' : '' ?> <?= $kini ? 'kini' : '' ?>" <?= $kini ? 'aria-current="step"' : '' ?>>
                            <?php if ($i < 3): ?><span class="garis"></span><?php endif; ?>
                            <span class="bul"><?= ikon($ik, 17) ?></span><span class="nama"><?= $t ?></span><span class="mu t12"><?= $ket ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if ($status === 'batal'): ?>
                        <li class="kini"><span class="bul" style="background:var(--koralt);color:var(--koral)"><?= ikon('x', 17) ?></span><span class="nama">Dibatalkan</span><span class="mu t12">Selesai</span></li>
                    <?php endif; ?>
                </ol>
            </div>
        <?php endif; ?>

        <?php if ($staf): ?>
        <div class="cd lp" style="overflow:hidden">
                <div class="gulir-x"><table class="tb">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="ka">Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($detail as $d): ?>
                        <tr><td><b><?= esc($d['nama']) ?></b></td><td class="nowrap"><?= rupiah($d['harga_satuan']) ?></td><td class="nowrap"><?= (int) $d['jumlah'] ?> <?= esc($d['satuan']) ?></td><td class="ka nowrap"><b><?= rupiah($d['subtotal']) ?></b></td></tr>
                    <?php endforeach; ?>
                    <?php if ($ongkir > 0): ?><tr><td colspan="3" class="ka mu">Ongkir</td><td class="ka nowrap"><?= rupiah($ongkir) ?></td></tr><?php endif; ?>
                    <tr><td colspan="3" class="ka"><b>Total</b></td><td class="ka nowrap"><b class="lm t22"><?= rupiah($total) ?></b></td></tr>
                    </tbody>
                </table></div>
        </div>
        <?php endif; ?>
        <div class="cd p16 kol g8 <?= $staf ? 'hp' : '' ?>">
                <h2 class="t15" style="margin-bottom:4px">Isi pesanan</h2>
                <?php foreach ($detail as $d): ?>
                    <div class="rw"><span><?= esc($d['nama']) ?> <span class="mu">× <?= (int) $d['jumlah'] ?><?= $staf ? ' ' . esc($d['satuan']) : '' ?></span></span><span class="nowrap"><?= rupiah($d['subtotal']) ?></span></div>
                <?php endforeach; ?>
                <?php if ($ongkir > 0): ?><div class="rw"><span class="mu">Ongkir</span><span><?= rupiah($ongkir) ?></span></div><?php endif; ?>
                <hr class="dv" style="margin:4px 0">
                <div class="rw"><b>Total</b><b class="lm t20"><?= rupiah($total) ?></b></div>
        </div>
    </div>

    <div class="kol g16">
        <?php if ($staf || ($ambil && $kodeAmbil && in_array($status, status_aktif(), true))): ?>
            <div class="cd p20 tengah <?= $staf ? '' : 'lp' ?>">
                <div class="b8" style="margin-bottom:12px"><?= $staf ? 'Kode QR nota' : 'Tunjukkan kode QR ini ke kasir' ?></div>
                <div class="qr-kertas"><div class="qr" style="<?= $staf ? 'width:150px;height:150px' : 'width:180px;height:180px' ?>" data-qr="<?= esc($trx['kode_transaksi'], 'attr') ?>"></div><div class="kode"><?= esc($trx['kode_transaksi']) ?></div></div>
                <?php if ($ambil && $kodeAmbil): ?><div style="margin-top:12px">Kode pengambilan <b class="lm kode-ambil"><?= esc($kodeAmbil) ?></b></div><?php endif; ?>
                <p class="mu t12" style="margin-top:10px"><?= $staf ? 'Ikut tercetak di bagian bawah nota.' : 'Naikkan kecerahan layar supaya mudah di-scan.' ?></p>
            </div>
        <?php endif; ?>
        <div class="cd p20 kol g6">
            <h2 class="t16" style="margin-bottom:6px">Data penerima</h2>
            <span><?= esc($trx['nama_penerima'] ?: $namaPel) ?></span>
            <?php if ($trx['no_hp']): ?><span class="mu"><?= esc(tampil_hp($trx['no_hp'])) ?></span><?php endif; ?>
            <span class="mu"><?= $ambil ? 'Ambil sendiri di toko' : esc((string) $trx['alamat']) ?> · Bayar di tempat (COD)</span>
            <?php if ($trx['catatan']): ?><span class="t13"><b>Catatan:</b> <?= esc($trx['catatan']) ?></span><?php endif; ?>
            <?php if ($uang !== null): ?><span class="t13">Uang disiapkan <?= rupiah($uang) ?><?= $uang >= $total ? ' · kembalian ' . rupiah($uang - $total) : '' ?></span><?php endif; ?>
        </div>
        <?php if ($staf && $waPelanggan): ?>
            <a class="bt o w" href="<?= esc($waPelanggan, 'attr') ?>" target="_blank" rel="noopener"><?= ikon('wa', 17) ?> Kabari pelanggan lewat WhatsApp</a>
        <?php endif; ?>
        <?php if (! $staf): ?>
            <div class="baris g10">
                <a class="bt o" href="<?= esc($nota, 'attr') ?>" target="_blank" rel="noopener" style="flex:1"><?= ikon('print', 17) ?> Nota</a>
                <a class="bt o" href="<?= esc($waToko, 'attr') ?>" target="_blank" rel="noopener" style="flex:1"><?= ikon('wa', 17) ?> Tanya toko</a>
            </div>
            <?php if ($status === 'dipesan'): ?>
                <form method="post" action="<?= site_url('pesanan/batal/' . $trx['id']) ?>" data-konfirm="Batalkan pesanan ini?" data-konfirm-teks="Pesanan {b} dibatalkan dan tidak bisa diaktifkan lagi. Kalau mau ubah isi pesanan, hubungi toko saja." data-konfirm-b="<?= esc($trx['kode_transaksi'], 'attr') ?>" data-konfirm-ya="Ya, batalkan pesanan" data-konfirm-tidak="Jangan batalkan">
                    <?= csrf_field() ?><button type="submit" class="bt d w"><?= ikon('x', 15, 2.4) ?> Batalkan pesanan</button>
                </form>
                <p class="mu t12 tengah">Bisa dibatalkan sendiri selama belum diproses kasir.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@2.0.4/dist/qrcode.js"></script>
<script src="<?= base_url('js/qr.js') ?>"></script>
<?= $this->endSection() ?>