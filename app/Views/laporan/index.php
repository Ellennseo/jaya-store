<?php
/**
 * Laporan penjualan harian atau bulanan (admin dan pemilik).
 * @var string $periode    harian | bulanan
 * @var string $mulai
 * @var string $akhir
 * @var array  $ringkasan  jumlah, pendapatan, ongkir
 * @var int    $batal
 * @var array  $terlaris
 * @var array  $perHari    (bulanan)
 * @var array  $transaksi  (harian)
 */
$t        = strtotime($mulai);
$labelPer = $periode === 'bulanan' ? bulan_id((int) date('n', $t)) . ' ' . date('Y', $t) : hari_id((int) date('N', $t)) . ', ' . tgl($mulai, false);
$jumlah   = (int) $ringkasan['jumlah'];
$pend     = (float) $ringkasan['pendapatan'];
$puncak   = max(1, ...array_map(static fn ($h) => $h['pendapatan'], $perHari ?: [['pendapatan' => 1]]));
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Laporan', 'sub' => $labelPer, 'tab' => 'Laporan', 'menu' => 'Laporan', 'atas' => true]);
?>
<?= $this->section('content') ?>
<div class="judul-l">
    <div class="lp"><h1>Laporan Penjualan</h1><p class="mu"><?= esc($labelPer) ?></p></div>
    <button class="bt o tidak-dicetak" type="button" onclick="window.print()"><?= ikon('print', 17) ?> Cetak laporan</button>
</div>

<form method="get" action="<?= site_url('laporan') ?>" class="cd tidak-dicetak saring-laporan">
    <div>
        <span class="lb">Jenis</span>
        <div class="baris g6" role="radiogroup" aria-label="Jenis laporan">
            <label class="ch <?= $periode === 'harian' ? 'on' : '' ?>"><input type="radio" class="sr" name="periode" value="harian" <?= $periode === 'harian' ? 'checked' : '' ?>>Harian</label>
            <label class="ch <?= $periode === 'bulanan' ? 'on' : '' ?>"><input type="radio" class="sr" name="periode" value="bulanan" <?= $periode === 'bulanan' ? 'checked' : '' ?>>Bulanan</label>
        </div>
    </div>
    <div id="pilihBulan" <?= $periode === 'bulanan' ? '' : 'hidden' ?>><label class="lb" for="blnL">Bulan</label><input id="blnL" type="month" name="bulan" class="in bulat" value="<?= date('Y-m', $t) ?>" max="<?= date('Y-m') ?>" style="width:200px;height:40px"></div>
    <div id="pilihTanggal" <?= $periode === 'harian' ? '' : 'hidden' ?>><label class="lb" for="tglL">Tanggal</label><input id="tglL" type="date" name="tanggal" class="in bulat" value="<?= $periode === 'harian' ? $mulai : date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" style="width:200px;height:40px"></div>
    <button class="bt s" type="submit">Tampilkan</button>
</form>

<div class="grid4" style="margin-bottom:18px">
    <div class="stat lime"><div class="t13 b7">Total pendapatan</div><div class="angka"><?= rupiah($pend) ?></div><div class="t12 b6">termasuk ongkir <?= rupiah($ringkasan['ongkir']) ?></div></div>
    <div class="cd stat"><div class="mu b7">Pesanan selesai</div><div class="angka"><?= $jumlah ?></div></div>
    <div class="cd stat"><div class="mu b7">Rata-rata per pesanan</div><div class="angka"><?= rupiah($jumlah ? $pend / $jumlah : 0) ?></div></div>
    <div class="cd stat"><div class="mu b7">Pesanan dibatalkan</div><div class="angka" style="<?= $batal ? 'color:var(--koral)' : '' ?>"><?= $batal ?></div></div>
</div>

<div class="laporan-grid">
    <?php if ($periode === 'bulanan'): ?>
        <div class="cd p20">
            <h2 class="t16">Pendapatan per hari</h2>
            <p class="mu t12">1 - <?= (int) date('j', strtotime($akhir)) ?> <?= bulan_id((int) date('n', $t)) ?>, dalam ribu rupiah<?= date('Y-m') === date('Y-m', $t) ? ' · batang <span class="batang-ket"></span>: hari ini' : '' ?></p>
            <div class="gulir-x"><div class="batang-wadah" style="min-width:<?= count($perHari) * 16 ?>px;gap:<?= count($perHari) > 20 ? 4 : 8 ?>px" role="img" aria-label="Grafik pendapatan per hari">
                <?php foreach ($perHari as $h): $kini = $h['hari'] === date('Y-m-d'); ?>
                    <div class="batang <?= $kini ? 'kini' : '' ?>" title="<?= tgl($h['hari'], false) ?>: <?= rupiah($h['pendapatan']) ?> (<?= $h['jumlah'] ?> pesanan)">
                        <div class="isi-batang" style="height:<?= round($h['pendapatan'] / $puncak * 180) ?>px"></div>
                        <span class="mu t11"><?= (int) date('j', strtotime($h['hari'])) ?></span>
                    </div>
                <?php endforeach; ?>
            </div></div>
        </div>
    <?php else: ?>
        <div class="cd" style="overflow:hidden;align-self:start">
            <h2 class="t16" style="padding:18px 20px 6px">Pesanan selesai</h2>
            <?php if (! $transaksi): ?>
                <p class="mu" style="padding:0 20px 20px">Belum ada pesanan selesai di tanggal ini.</p>
            <?php else: ?>
                <div class="gulir-x"><table class="tb">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Jam</th><th>Metode</th><th class="ka">Total</th></tr></thead>
                    <tbody>
                    <?php foreach ($transaksi as $x): ?>
                        <tr><td><a href="<?= site_url(session()->get('role') === 'admin' ? 'staff/pesanan/' . $x['id'] : 'laporan') ?>" class="b7"><?= esc($x['kode_transaksi']) ?></a></td><td><?= esc($x['pelanggan'] ?? '-') ?></td>
                            <td class="mu"><?= date('H.i', strtotime($x['tanggal'])) ?></td><td><?= $x['metode'] === 'ambil' ? 'Ambil' : 'Diantar' ?></td><td class="ka nowrap"><b><?= rupiah($x['total']) ?></b></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="cd" style="padding:20px 20px 8px">
        <h2 class="t16" style="margin-bottom:8px">Produk terlaris</h2>
        <?php if (! $terlaris): ?><p class="mu" style="padding:4px 0 14px">Belum ada penjualan di periode ini.</p><?php endif; ?>
        <?php foreach ($terlaris as $i => $p): ?>
            <div class="rw" style="padding:10px 0;border-top:1px solid var(--ln)">
                <span class="baris g12" style="min-width:0">
                    <span class="lingkar t12 b8" style="width:28px;height:28px;<?= $i === 0 ? 'background:var(--lime);color:var(--ink)' : 'background:var(--sf2)' ?>"><?= $i + 1 ?></span>
                    <?= foto_produk($p, 40, 12) ?><b style="min-width:0"><?= esc($p['nama']) ?></b>
                </span>
                <span class="mu nowrap"><?= (int) $p['terjual'] ?> terjual</span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<p class="mu t12" style="margin-top:12px">Dihitung dari pesanan berstatus selesai, menurut tanggal pesanan dibuat.</p>
<style>
    .saring-laporan { padding: 16px 18px; display: flex; gap: 14px; align-items: flex-end; margin-bottom: 18px; flex-wrap: wrap; }
    .saring-laporan .ch { cursor: pointer; }
    .laporan-grid { display: grid; gap: 16px; }
    .laporan-grid > * { min-width: 0; }
    .batang-ket { display: inline-block; width: 10px; height: 10px; border-radius: 3px; background: var(--tx); vertical-align: -1px; }
    html[data-tema="terang"] .batang-ket, html[data-tema="krem"] .batang-ket { background: var(--ph); }
    @media (min-width: 992px) { .laporan-grid { grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr); } }
    @media print { .stat.lime { border: 1px solid #000; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var f = document.querySelector('.saring-laporan');
    f.addEventListener('change', function (e) {
        if (e.target.name !== 'periode') { return; }
        var bulanan = e.target.value === 'bulanan';
        document.getElementById('pilihBulan').hidden = !bulanan;
        document.getElementById('pilihTanggal').hidden = bulanan;
        [].forEach.call(f.querySelectorAll('label.ch'), function (l) { l.classList.toggle('on', l.querySelector('input').checked); });
    });
})();
</script>
<?= $this->endSection() ?>