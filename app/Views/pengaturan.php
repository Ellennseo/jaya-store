<?php
/**
 * Pengaturan tampilan. Semua pilihan disimpan di perangkat ini (lihat public/js/tema.js)
 * dan dikendalikan public/js/jaya.js (bagian "halaman Pengaturan").
 */
$login = (bool) session()->get('logged_in');
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pengaturan', 'sub' => 'Disimpan di HP ini', 'kiri' => 'back', 'kembali' => url_asal('/'), 'kanan' => 'kosong', 'tab' => '', 'menu' => '', 'tanpaTab' => true]);

$kartu = static fn (string $judul, string $ikon, string $isi, bool $sorot = false): string =>
    '<section class="cd p16 kol g14' . ($sorot ? ' sorot' : '') . '"><h2 class="t15 baris g8"><span class="lingkar bul-lime" style="width:30px;height:30px">'
    . ikon($ikon, 16, 2.2) . '</span>' . $judul . '</h2>' . $isi . '</section>';
$saklar = static fn (string $kunci, string $judul, string $ket, string $tanda = ''): string =>
    '<div class="baris-saklar"><div class="isi1"><div class="b8">' . $judul . $tanda . '</div><div class="mu t12" style="margin-top:2px">' . $ket . '</div></div>'
    . '<button type="button" class="saklar" role="switch" aria-checked="false" aria-label="' . esc(strip_tags($judul), 'attr') . '" data-atur-saklar="' . $kunci . '"></button></div>';

$contoh = [
    'terang' => ['Terang', '#F2F3EF', '#FEFEFE', '#141613', 'Putih bersih, paling terang'],
    'krem'   => ['Krem', '#F4ECD8', '#FBF5E6', '#2A2318', 'Mode baca: agak kuning, lembut di mata'],
    'gelap'  => ['Gelap', '#0C0D0B', '#1A1C19', '#F3F5EF', 'Hitam, hemat baterai layar OLED'],
    'ikuti'  => ['Ikuti HP', null, null, null, 'Terang siang, gelap malam sesuai HP'],
];
ob_start(); ?>
<div>
    <div class="lb">Tema</div>
    <div role="group" aria-label="Tema" class="grid2" style="gap:8px">
        <?php foreach ($contoh as $kunci => [$nama, $bg, $kartuW, $teks, $ket]): ?>
            <button type="button" class="ubin-tema" aria-pressed="false" data-atur-tema="<?= $kunci ?>">
                <?php if ($bg): ?>
                    <span class="cth" style="background:<?= $bg ?>"><span style="background:<?= $kartuW ?>;color:<?= $teks ?>">Aa</span></span>
                <?php else: ?>
                    <span class="cth dua"><span style="background:#F2F3EF"></span><span style="background:#0C0D0B"></span></span>
                <?php endif; ?>
                <span class="cek-ubin"><?= ikon('check', 12, 3) ?></span>
                <span><b class="t14" style="display:block"><?= $nama ?></b><span class="mu t11" style="display:block;line-height:1.3"><?= $ket ?></span></span>
            </button>
        <?php endforeach; ?>
    </div>
</div>
<?= $saklar('kremMalam', 'Krem otomatis malam hari', 'Mulai 18.00 sampai 06.00 layar pindah ke Krem supaya mata tidak cepat lelah.') ?>
<div>
    <div class="lb">Ukuran huruf</div>
    <div class="segmen" role="group" aria-label="Ukuran huruf">
        <button type="button" aria-pressed="false" data-atur-huruf="normal">Normal</button>
        <button type="button" aria-pressed="false" data-atur-huruf="besar">Besar</button>
        <button type="button" aria-pressed="false" data-atur-huruf="sangat">Sangat besar</button>
    </div>
</div>
<div class="mu t12">Contoh: <b class="tx">Beras 5 kg · Rp 68.000</b></div>
<?php $isiTema = ob_get_clean();

ob_start(); ?>
<div class="mu t12" style="margin-top:-6px">Bawaan: tampilan solid, paling ringan dan paling jelas dibaca. Kaca bening murni hiasan, cara belanja tetap sama.</div>
<?= $saklar('kaca', 'Kaca bening', 'Hiasan tampilan "mewah": menu bawah, kolom cari, dan bar pilihan jadi tembus pandang seperti iPhone terbaru.') ?>
<?= $saklar('lensa', 'Efek lensa di tepi kaca', 'Bisa dinyalakan setelah kaca bening nyala. Isi di belakang kaca terlihat melengkung di tepinya. Paling berat untuk HP. Khusus Chrome.', ' <span class="pl sisa" style="margin-left:4px">Berat</span>') ?>
<div style="border-radius:16px;background:var(--sf2);padding:12px 14px;display:flex;gap:10px;align-items:flex-start">
    <span class="lm" style="flex:none"><?= ikon('phone', 20, 2.2) ?></span>
    <div class="t13 b6" data-info-hp="<?= esc($alat ?? 'Perangkat ini', 'attr') ?>">Memeriksa kemampuan perangkat…</div>
</div>
<div>
    <div class="lb" style="margin-bottom:0">Panduan memilih</div>
    <?php foreach ([
        ['check', 'lm', 'HP mampu', 'Memori 6 GB ke atas, keluaran 3 tahun terakhir, scroll terasa lancar.', 'Boleh nyala'],
        ['warn', 'koral', 'HP kurang mampu', 'Memori 4 GB ke bawah, HP lama, mudah panas, atau baterai cepat habis.', 'Biarkan mati'],
        ['info', 'tx', 'iPhone', 'Efek lensa tidak tersedia. Kaca bening biasa tetap ringan.', 'Boleh nyala'],
    ] as [$ik, $warna, $j, $k, $h]): ?>
        <div style="display:flex;gap:10px;align-items:flex-start;padding:10px 0;border-top:1px solid var(--ln)">
            <span class="<?= $warna ?>" style="flex:none;margin-top:2px"><?= ikon($ik, 18, 2.2) ?></span>
            <div class="isi1"><b class="t13"><?= $j ?></b><div class="mu t12"><?= $k ?></div></div>
            <span class="pl" style="background:var(--sf2);color:var(--<?= ['lm' => 'aksen', 'koral' => 'koral', 'tx' => 'tx'][$warna] ?>)"><?= $h ?></span>
        </div>
    <?php endforeach; ?>
</div>
<?php $isiKaca = ob_get_clean();

$isiGerak = $saklar('gerak', 'Kurangi gerakan', 'Matikan animasi geser. Membantu yang mudah pusing.')
    . $saklar('getar', 'Getar saat menekan tombol', 'Getaran pendek waktu menambah barang atau checkout.');

ob_start();
if ($login): ?>
    <div class="rw">
        <div class="isi1"><b><?= esc(session()->get('nama')) ?></b><div class="mu t12"><?= esc(session()->get('email') ?: 'Masuk sebagai ' . session()->get('role')) ?></div></div>
        <a class="bt s d" href="<?= site_url('logout') ?>" data-konfirm="Keluar dari akun?" data-konfirm-teks="Keranjang tetap tersimpan di akun." data-konfirm-ya="Keluar" data-konfirm-ikon="logout" data-konfirm-aman="1"><?= ikon('logout', 15) ?> Keluar</a>
    </div>
<?php else: ?>
    <div class="rw"><div class="mu t13">Belum masuk. Pengaturan ini tetap tersimpan di perangkat.</div><a class="bt s" href="<?= site_url('login') ?>">Masuk</a></div>
<?php endif;
$isiAkun = ob_get_clean();
?>
<?= $this->section('content') ?>
<div id="halamanAtur">
    <div class="lp" style="margin-bottom:20px">
        <a class="kembali-l" href="<?= esc(url_asal('/'), 'attr') ?>"><?= ikon('back', 14) ?> Kembali</a>
        <h1 class="t32" style="margin:8px 0 4px">Pengaturan</h1>
        <p class="mu">Disimpan di perangkat ini. Berlaku untuk semua halaman.</p>
    </div>
    <div class="atur-grid">
        <div class="kol g14">
            <?= $kartu('Tampilan', 'sun', $isiTema) ?>
            <div class="lp kol g14"><?= $kartu('Kenyamanan', 'eye', $isiGerak) ?><?= $kartu('Akun', 'user', $isiAkun) ?></div>
        </div>
        <?= $kartu('Kaca bening (opsional)', 'layers', $isiKaca, true) ?>
        <div class="hp kol g14"><?= $kartu('Kenyamanan', 'eye', $isiGerak) ?><?= $kartu('Akun', 'user', $isiAkun) ?></div>
    </div>
</div>
<style>
    .atur-grid { display: grid; gap: 14px; }
    @media (min-width: 992px) { .atur-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: 20px; align-items: start; } }
    .ubin-tema { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 8px; text-align: left; padding: 12px; border-radius: 18px; border: 1px solid var(--ln); background: transparent; color: var(--tx); }
    .ubin-tema[aria-pressed="true"] { border: 2px solid var(--lime); background: var(--sf2); padding: 11px; }
    .ubin-tema .cth { flex: none; width: 44px; height: 44px; border-radius: 14px; border: 1px solid rgba(0,0,0,.12); display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .ubin-tema .cth > span { width: 30px; height: 22px; border-radius: 7px; font-size: 11px; font-weight: 800; display: flex; align-items: center; justify-content: center; }
    .ubin-tema .cth.dua > span { flex: 1; width: auto; height: 100%; border-radius: 0; }
    .ubin-tema .cek-ubin { position: absolute; top: 8px; right: 8px; width: 20px; height: 20px; border-radius: 999px; background: var(--lime); color: var(--ink); display: none; align-items: center; justify-content: center; }
    .ubin-tema[aria-pressed="true"] .cek-ubin { display: flex; }
</style>
<?= $this->endSection() ?>