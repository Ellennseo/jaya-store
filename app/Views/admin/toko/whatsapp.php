<?php
/**
 * Panduan balasan otomatis WhatsApp Business (gratis) + teks siap salin yang sudah terisi data toko.
 * @var array  $balasan [[kata kunci, pertanyaan, teks], ...]
 * @var string $sambutan
 * @var string $luarJam
 * @var string $jadwal  jam tutup sampai jam buka
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pengaturan Toko', 'sub' => 'Balasan WhatsApp', 'tab' => 'Dashboard', 'menu' => 'Toko', 'atas' => true]);
$kartuTeks = static fn (string $kunci, string $judul, string $teks): string =>
    '<div class="cd p14 kol g8 r18"><div class="rw"><b class="lm" style="font-family:monospace;font-size:15px">' . esc($kunci) . '</b><span class="mu t12 kanan">' . esc($judul) . '</span></div>'
    . '<div class="gelembung-wa">' . nl2br(esc($teks)) . '</div>'
    . '<button type="button" class="bt xs o" data-salin="' . esc($teks, 'attr') . '" style="align-self:flex-start">' . ikon('check', 13, 2.4) . ' Salin teks</button></div>';
?>
<?= $this->section('content') ?>
<?= view('admin/toko/_kepala', ['aktif' => 'whatsapp', 'sub' => 'Gratis lewat aplikasi WhatsApp Business. Semua pesanan tetap diarahkan ke website supaya stok, total, dan nota tercatat.']) ?>
<div class="wa-grid">
    <div class="kol g14">
        <section class="cd" style="padding:16px 18px 8px">
            <h2 class="t15">Cara mengatur (sekali saja)</h2>
            <?php foreach ([['Profil bisnis', 'Isi alamat, jam buka, link website, kategori "Toko Bahan Makanan".'], ['Pesan sambutan', 'Alat bisnis → Pesan sambutan → tempel teks sambutan.'],
                ['Pesan saat tidak ada', 'Atur jadwal "Di luar jam kerja" (' . $jadwal . ').'], ['Balasan cepat', 'Alat bisnis → Balasan cepat → buat ' . count($balasan) . ' kata kunci di samping.'], ['Label chat', 'Pesanan baru, Menunggu dibalas, Komplain, Selesai.']] as $i => [$a, $b]): ?>
                <div class="baris g10" style="align-items:flex-start;padding:10px 0;border-top:1px solid var(--ln)"><b class="lingkar t12" style="width:24px;height:24px;background:var(--sf2)"><?= $i + 1 ?></b><div><b class="t14"><?= $a ?></b><div class="mu t12"><?= esc($b) ?></div></div></div>
            <?php endforeach; ?>
        </section>
        <section class="cd p16 kol g10">
            <h2 class="t15">Label chat</h2>
            <div class="baris g6 bungkus"><span class="pl h30 st-dipesan">Pesanan baru</span><span class="pl h30 st-diproses">Menunggu dibalas</span><span class="pl h30 sisa">Komplain</span><span class="pl h30 st-selesai">Selesai</span></div>
            <div class="mu t12">Supaya chat yang belum dibalas tidak kelewat.</div>
        </section>
        <?= $kartuTeks('Sambutan', 'Pesan pertama otomatis', $sambutan) ?>
        <?= $kartuTeks('Di luar jam', 'Terkirim saat toko tutup', $luarJam) ?>
        <div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Teks sudah memakai alamat website, alamat toko, jam buka, dan ongkir dari Data toko. Kalau data toko diubah, salin ulang teksnya.</span></div>
    </div>
    <div class="grid-balasan">
        <?php foreach ($balasan as [$k, $q, $t]): ?><?= $kartuTeks('/' . $k, $q, $t) ?><?php endforeach; ?>
    </div>
</div>
<style>
    .wa-grid { display: grid; gap: 16px; }
    .grid-balasan { display: grid; gap: 12px; align-content: start; }
    .gelembung-wa { font-size: calc(var(--f13) * var(--sk)); line-height: 1.45; background: var(--gel-toko); border-radius: 12px; padding: 9px 11px; overflow-wrap: anywhere; }
    @media (min-width: 992px) { .wa-grid { grid-template-columns: 340px minmax(0, 1fr); gap: 20px; align-items: start; } .grid-balasan { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-salin]');
    if (!b) { return; }
    var teks = b.getAttribute('data-salin');
    function selesai() { window.JayaToast && window.JayaToast('Teks disalin. Tempel di WhatsApp Business.'); }
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(teks).then(selesai); return; }
    var t = document.createElement('textarea'); t.value = teks; document.body.appendChild(t); t.select();
    try { document.execCommand('copy'); selesai(); } catch (err) {} t.remove();
});
</script>
<?= $this->endSection() ?>