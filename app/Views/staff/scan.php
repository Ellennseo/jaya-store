<?php
/**
 * Scan Nota: kamera membaca kode QR di nota atau di HP pelanggan, lalu detail pesanan terbuka otomatis.
 * Kalau kamera tidak bisa, pakai foto kode QR atau ketik kodenya.
 * HP: kamera layar penuh + lembar di bawah. Laptop: kamera di kiri, hasil dan riwayat di kanan.
 * @var array $riwayat scan hari ini
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Scan Nota', 'tab' => 'Scan', 'menu' => 'Scan Nota', 'mode' => 'tanpa', 'kelasBody' => 'hal-scan']);
$errors = flash_errors();
$manual = static fn (string $id): string => '<form action="' . site_url('staff/scan/buka') . '" method="get">'
    . '<label class="lb" for="' . $id . '">Kode QR rusak atau tidak terbaca? Ketik kodenya</label>'
    . '<div class="baris g8"><input id="' . $id . '" name="kode" class="in bulat" placeholder="TRX-... atau AMB-..." autocomplete="off" autocapitalize="characters" spellcheck="false" required>'
    . '<button class="bt" type="submit" style="height:48px">Buka</button></div></form>';
// Laptop: kotak tarik dan taruh foto kode QR (bisa juga diklik atau ditempel dengan Ctrl+V)
$zonaFoto = '<label class="zona-foto" data-zona-foto>'
    . '<input type="file" accept="image/*" class="js-foto sr" aria-describedby="ketZonaFoto">'
    . '<span class="lingkar ikon-zona">' . ikon('image', 26, 2) . '</span>'
    . '<span class="kol g4"><b class="t15 judul-zona">Tarik foto kode QR ke sini</b>'
    . '<span class="mu t12" id="ketZonaFoto">Lepas file gambar di kotak ini, atau tempel dengan Ctrl+V</span></span>'
    . '<span class="bt s o">' . ikon('upload', 15) . ' Pilih file foto</span></label>';
// HP: tombol foto (kamera atau galeri)
$tombolFoto = '<label class="bt o w h50 tombol-foto"><input type="file" accept="image/*" class="js-foto sr">' . ikon('image', 18) . ' Pakai foto kode QR</label>'
    . '<p class="mu t12 tengah" style="margin-top:6px">Ambil foto baru atau pilih dari galeri</p>';
$atau = '<div class="atau" aria-hidden="true">atau</div>';
$sudut = '';
foreach (['left:0;top:0;border-width:4px 0 0 4px;border-radius:14px 0 0 0', 'right:0;top:0;border-width:4px 4px 0 0;border-radius:0 14px 0 0',
          'left:0;bottom:0;border-width:0 0 4px 4px;border-radius:0 0 0 14px', 'right:0;bottom:0;border-width:0 4px 4px 0;border-radius:0 0 14px 0'] as $pos) {
    $sudut .= '<span class="sudut" style="' . $pos . '"></span>';
}
?>
<?= $this->section('content') ?>
<div class="judul-l lp">
    <div><h1>Scan Nota</h1><p class="mu">Arahkan kode QR di nota atau di HP pelanggan ke kamera. Detail pesanan terbuka otomatis.</p></div>
    <div class="baris g10">
        <button class="bt o" type="button" id="tombolGanti" hidden><?= ikon('swap', 17) ?> Ganti kamera</button>
        <button class="bt d" type="button" id="tombolMati"><?= ikon('x', 16, 2.4) ?> Matikan kamera</button>
    </div>
</div>
<?php if ($errors): ?>
    <div class="kotak-peringatan lp" role="alert" style="margin-bottom:14px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div>
<?php endif; ?>

<div class="panel-scan" id="scanLayar" data-cari="<?= site_url('staff/scan/cari') ?>">
    <div class="kol-kamera">
        <div class="cd kotak-kamera">
            <div class="scan-atas hp">
                <a class="ik" href="<?= site_url('staff/pesanan') ?>" aria-label="Kembali ke pesanan masuk"><?= ikon('back', 19) ?></a>
                <b class="t16">Scan nota</b>
                <button type="button" class="ik" id="tombolSenter" aria-label="Nyalakan senter" aria-pressed="false" hidden><?= ikon('flash', 19) ?></button>
                <span id="senterKosong" style="width:44px"></span>
            </div>
            <div class="kamera">
                <video id="video" playsinline muted></video>
                <div class="bingkai" aria-hidden="true"><?= $sudut ?><span class="garis-scan" id="garisScan" hidden></span></div>
                <div class="pesan" id="pesanKamera" hidden>
                    <span id="teksPesanKamera"></span>
                    <div class="baris g8 bungkus" style="justify-content:center">
                        <button type="button" class="bt s" id="tombolNyala" hidden><?= ikon('cam', 15) ?> Nyalakan kamera</button>
                        <label class="bt s o" id="tombolFotoKamera" hidden style="color:#F3F5EF"><input type="file" accept="image/*" capture="environment" class="js-foto sr"><?= ikon('image', 15) ?> Foto kode QR</label>
                    </div>
                </div>
                <div class="petunjuk-kamera hp"><b>Arahkan kode QR ke dalam kotak</b><div class="t12" style="color:rgba(243,245,239,.78)">Bisa dari nota cetak atau layar HP pelanggan</div></div>
            </div>
            <div class="rw lp" style="padding:12px 18px">
                <span class="baris g8"><span class="titik-status" id="titikKamera"></span><span id="statusKamera">Menyiapkan kamera…</span></span>
                <span class="mu">Kode QR</span>
            </div>
        </div>
        <div class="cd p18 lp"><?= $manual('kodeL') ?></div>
    </div>

    <div class="kol-hasil" id="kolomHasil">
        <span class="gagang hp"></span>
        <?php if ($errors): ?><div class="kotak-peringatan hp" role="alert" style="margin-bottom:12px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>
        <div class="manual-hp hp kol g12"><div><?= $tombolFoto ?></div><?= $atau ?><?= $manual('kodeH') ?></div>

        <div id="kartuHasil" hidden>
            <div id="hasilBerhasil" class="cd p20 kol g10 kartu-hasil" style="border:2px solid var(--lime)">
                <div class="rw"><span class="pl lime"><?= ikon('check', 13, 2.6) ?> Pesanan ditemukan</span><span class="mu t12">baru saja</span></div>
                <div class="rw"><b class="t19" id="hasilKode"></b><span id="hasilStatus" class="pl"></span></div>
                <div class="mu t13" id="hasilInfo"></div>
                <hr class="dv">
                <div class="kol g6 t13" id="hasilBarang"></div>
                <div class="rw"><b>Total</b><b class="lm t22" id="hasilTotal"></b></div>
                <div class="mu t12 baris g6"><?= ikon('clock', 14) ?> <span id="hasilHitung"></span></div>
                <div class="baris g10"><a class="bt" id="tombolBuka" href="#" style="flex:1">Buka detail sekarang</a><button class="bt o js-lagi" type="button">Scan lagi</button></div>
            </div>
            <div id="hasilGagal" class="cd p20 kol g12 kartu-hasil" hidden>
                <div class="baris g12" style="align-items:flex-start">
                    <span class="lingkar bul-koral" style="width:46px;height:46px;border-radius:14px"><?= ikon('warn', 22) ?></span>
                    <div><b class="t16" id="gagalJudul">Kode QR tidak dikenali</b><p class="mu t13" id="gagalTeks" style="margin-top:2px"></p></div>
                </div>
                <button class="bt w js-lagi" type="button">Scan lagi</button>
            </div>
        </div>

        <div class="cd p18 lp kol g12">
            <h2 class="t15">Pakai foto kode QR</h2>
            <?= $zonaFoto ?>
        </div>

        <div class="cd riwayat lp" style="padding:18px 20px 8px;margin-top:16px">
            <h2 class="t15" style="margin-bottom:8px">Scan hari ini</h2>
            <?php if (! $riwayat): ?>
                <p class="mu t13" style="padding:4px 0 12px">Belum ada nota yang di-scan hari ini.</p>
            <?php endif; ?>
            <?php foreach ($riwayat as $r): ?>
                <a class="rw" href="<?= site_url('staff/pesanan/' . $r['id']) ?>" style="padding:10px 0;border-top:1px solid var(--ln);text-decoration:none;color:var(--tx)">
                    <div><b><?= esc($r['kode_transaksi']) ?></b><div class="mu t12"><?= esc($r['pelanggan'] ?? 'Pembeli langsung') ?> · <?= esc($r['jam']) ?></div></div>
                    <?= pil_status($r['status'], $r['metode']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<canvas id="kanvas" hidden></canvas>
<style>
    .panel-scan { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 24px; }
    .kol-kamera { display: flex; flex-direction: column; gap: 16px; }
    .kotak-kamera { overflow: hidden; }
    .panel-scan .kamera { height: 420px; }
    #pesanKamera .bt.o { border-color: rgba(243,245,239,.4); }
    @media (min-width: 992px) { #kartuHasil { margin-bottom: 16px; } }
    @media (max-width: 991.98px) {
        .hal-scan .isi { padding: 0; }
        .panel-scan { position: fixed; inset: 0; z-index: 30; display: flex; flex-direction: column; gap: 0; background: #050605; }
        .kol-kamera { display: contents; }
        .kotak-kamera { flex: 1; min-height: 0; border: 0; border-radius: 0; background: #050605; position: relative; display: flex; flex-direction: column; box-shadow: none; }
        .panel-scan .kamera { flex: 1; height: auto; }
        .scan-atas { position: absolute; left: 0; right: 0; top: 0; z-index: 3; padding: 16px 18px; display: flex; justify-content: space-between; align-items: center; color: #F3F5EF; }
        .scan-atas .ik { background: rgba(26,28,25,.85); color: #F3F5EF; border-color: transparent; }
        .petunjuk-kamera { position: absolute; left: 0; right: 0; bottom: 18px; text-align: center; color: #F3F5EF; padding: 0 18px; }
        .kol-hasil { background: var(--sf); border-top: 1px solid var(--ln); border-radius: 28px 28px 0 0; padding: 10px 18px calc(22px + env(safe-area-inset-bottom, 0px)); max-height: 62vh; overflow-y: auto; }
        .kol-hasil .gagang { display: block; width: 44px; height: 4px; border-radius: 4px; background: var(--ln2); margin: 0 auto 14px; }
        .kol-hasil .in { background: var(--bg); }
        .kartu-hasil { border: 0 !important; padding: 0 !important; background: transparent; box-shadow: none; }
        .ada-hasil .manual-hp { display: none; }
        .ada-hasil .petunjuk-kamera { display: none; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var layar = document.getElementById('scanLayar');
    var video = document.getElementById('video');
    var kanvas = document.getElementById('kanvas');
    var konteks = kanvas.getContext('2d', { willReadFrequently: true });
    var URL_CARI = layar.dataset.cari;
    var el = function (id) { return document.getElementById(id); };
    var aliran = null, kamera = [], kameraKe = 0, detektor = null, berjalan = false, sibuk = false;
    var pindahTimer = null, senterNyala = false, terakhir = '', abaikanSampai = 0;
    var IK_X = '<?= str_replace("'", "\\'", ikon('x', 16, 2.4)) ?>', IK_CAM = '<?= str_replace("'", "\\'", ikon('cam', 16)) ?>';

    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
    function pesanKamera(teks, opsi) {
        opsi = opsi || {};
        el('pesanKamera').hidden = !teks;
        el('teksPesanKamera').textContent = teks || '';
        el('tombolNyala').hidden = !opsi.nyala;
        el('tombolFotoKamera').hidden = !opsi.foto;
    }
    function statusKamera(aktif, teks) {
        el('titikKamera').classList.toggle('nyala', aktif);
        el('statusKamera').textContent = teks;
        el('garisScan').hidden = !aktif;
        el('tombolMati').innerHTML = aktif ? IK_X + ' Matikan kamera' : IK_CAM + ' Nyalakan kamera';
        el('tombolMati').className = 'bt ' + (aktif ? 'd' : '');
    }

    // Pustaka cadangan untuk browser tanpa BarcodeDetector (misalnya Chrome di Windows, Firefox)
    var muatJsQr = null;
    function pastikanJsQr() {
        if (window.jsQR) { return Promise.resolve(); }
        if (!muatJsQr) {
            muatJsQr = new Promise(function (ok, gagal) {
                var s = document.createElement('script');
                s.src = 'https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js';
                s.onload = ok; s.onerror = gagal;
                document.head.appendChild(s);
            });
        }
        return muatJsQr;
    }
    function siapkanDetektor() {
        if (!('BarcodeDetector' in window)) { return pastikanJsQr(); }
        return window.BarcodeDetector.getSupportedFormats().then(function (f) {
            if (f.indexOf('qr_code') >= 0) { detektor = new window.BarcodeDetector({ formats: ['qr_code'] }); return null; }
            return pastikanJsQr();
        }).catch(pastikanJsQr);
    }
    function baca(sumber, lebar, tinggi) {
        if (detektor) {
            return detektor.detect(sumber).then(function (h) { return h.length ? h[0].rawValue : null; }).catch(function () { return null; });
        }
        var skala = Math.min(1, 720 / Math.max(lebar, tinggi));
        kanvas.width = Math.round(lebar * skala);
        kanvas.height = Math.round(tinggi * skala);
        konteks.drawImage(sumber, 0, 0, kanvas.width, kanvas.height);
        var data = konteks.getImageData(0, 0, kanvas.width, kanvas.height);
        var h = window.jsQR ? window.jsQR(data.data, data.width, data.height, { inversionAttempts: 'attemptBoth' }) : null;
        return Promise.resolve(h ? h.data : null);
    }
    function putar() {
        if (!berjalan) { return; }
        if (!sibuk && video.readyState >= 2) {
            sibuk = true;
            baca(video, video.videoWidth, video.videoHeight).then(function (isi) {
                sibuk = false;
                if (isi && berjalan && !(isi === terakhir && Date.now() < abaikanSampai)) { ketemu(isi); }
            });
        }
        setTimeout(putar, 180);
    }
    function nyalakan() {
        if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            statusKamera(false, 'Kamera tidak tersedia');
            pesanKamera('Kamera langsung hanya bisa dipakai lewat https atau localhost. Ambil foto kode QR, atau ketik kodenya.', { foto: true });
            return;
        }
        pesanKamera('Menyalakan kamera…');
        var pilihan = kamera[kameraKe] ? { deviceId: { exact: kamera[kameraKe].deviceId } } : { facingMode: { ideal: 'environment' } };
        navigator.mediaDevices.getUserMedia({ video: pilihan, audio: false }).then(function (s) {
            aliran = s;
            video.srcObject = s;
            return video.play();
        }).then(function () {
            var trek = aliran.getVideoTracks()[0];
            statusKamera(true, 'Kamera aktif · ' + (trek.label || 'kamera'));
            pesanKamera('');
            var bisa = trek.getCapabilities ? trek.getCapabilities() : {};
            el('tombolSenter').hidden = !bisa.torch;
            el('senterKosong').hidden = !!bisa.torch;
            return navigator.mediaDevices.enumerateDevices();
        }).then(function (perangkat) {
            kamera = perangkat.filter(function (d) { return d.kind === 'videoinput'; });
            el('tombolGanti').hidden = kamera.length < 2;
            return siapkanDetektor();
        }).then(function () {
            berjalan = true;
            putar();
        }).catch(function (e) {
            matikan(true);
            var ditolak = e && (e.name === 'NotAllowedError' || e.name === 'SecurityError');
            statusKamera(false, ditolak ? 'Izin kamera ditolak' : 'Kamera tidak ditemukan');
            pesanKamera(ditolak
                ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, atau pakai foto kode QR.'
                : 'Kamera tidak bisa dinyalakan. Pakai foto kode QR, atau ketik kodenya.', { nyala: true, foto: true });
        });
    }
    function matikan(diam) {
        berjalan = false;
        if (aliran) { aliran.getTracks().forEach(function (t) { t.stop(); }); aliran = null; }
        video.srcObject = null;
        if (!diam) {
            statusKamera(false, 'Kamera mati');
            pesanKamera('Kamera dimatikan.', { nyala: true, foto: true });
        }
    }
    function tampilkanKartu(berhasil) {
        el('kartuHasil').hidden = false;
        el('hasilBerhasil').hidden = !berhasil;
        el('hasilGagal').hidden = berhasil;
        layar.classList.add('ada-hasil');
    }
    function gagal(judul, teks) {
        el('gagalJudul').textContent = judul;
        el('gagalTeks').innerHTML = '';
        el('gagalTeks').appendChild(teks);
        tampilkanKartu(false);
    }
    function ketemu(isi) {
        clearInterval(pindahTimer);
        berjalan = false;
        terakhir = isi;
        if (window.JayaGetar) { window.JayaGetar(80); }
        fetch(URL_CARI + '?kode=' + encodeURIComponent(isi), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) {
                var jenis = r.headers.get('content-type') || '';
                if (!r.ok || jenis.indexOf('json') < 0) { throw new Error('bukan-json'); }
                return r.json();
            })
            .then(function (d) {
                if (!d.ok) {
                    var teks = document.createElement('span');
                    if (d.asing) {
                        var potong = isi.length > 24 ? isi.slice(0, 24) + '…' : isi;
                        teks.append('Isi kode QR ');
                        var b = document.createElement('b'); b.className = 'tx'; b.textContent = potong; teks.append(b);
                        teks.append(' bukan nota Jaya Store. Coba scan kode QR di bagian bawah nota.');
                        gagal('Kode QR tidak dikenali', teks);
                    } else {
                        teks.textContent = d.pesan + ' Mungkin kodenya salah ketik.';
                        gagal('Pesanan tidak ditemukan', teks);
                    }
                    return;
                }
                el('hasilKode').textContent = d.kode;
                el('hasilStatus').textContent = d.label;
                el('hasilStatus').className = 'pl st-' + d.status;
                el('hasilInfo').textContent = [d.pelanggan, d.metode, d.kodeAmbil].filter(Boolean).join(' · ');
                var daftar = el('hasilBarang');
                daftar.innerHTML = '';
                d.barang.forEach(function (b) {
                    var baris = document.createElement('div');
                    baris.className = 'rw';
                    var kiri = document.createElement('span'); kiri.textContent = b.nama + ' × ' + b.jumlah;
                    var kanan = document.createElement('span'); kanan.className = 'nowrap'; kanan.textContent = rupiah(b.subtotal);
                    baris.append(kiri, kanan);
                    daftar.appendChild(baris);
                });
                el('hasilTotal').textContent = rupiah(d.total);
                el('tombolBuka').href = d.url;
                tampilkanKartu(true);
                var sisa = 2;
                el('hasilHitung').textContent = 'Membuka detail pesanan dalam ' + sisa + ' detik…';
                pindahTimer = setInterval(function () {
                    sisa -= 1;
                    if (sisa <= 0) {
                        clearInterval(pindahTimer);
                        el('hasilHitung').textContent = 'Membuka detail pesanan…';
                        window.location.href = d.url;
                    } else {
                        el('hasilHitung').textContent = 'Membuka detail pesanan dalam ' + sisa + ' detik…';
                    }
                }, 1000);
            })
            .catch(function () {
                var teks = document.createElement('span');
                teks.textContent = 'Tidak bisa menghubungi server. Muat ulang halaman ini; kalau sesi sudah habis, masuk lagi.';
                gagal('Pencarian gagal', teks);
            });
    }
    function scanLagi() {
        clearInterval(pindahTimer);
        abaikanSampai = Date.now() + 3000;
        el('kartuHasil').hidden = true;
        layar.classList.remove('ada-hasil');
        if (aliran) { berjalan = true; putar(); }
    }
    // Baca kode QR dari foto: dipilih lewat tombol, ditarik ke kotak, atau ditempel (Ctrl+V)
    var zona = document.querySelector('[data-zona-foto]');
    var judulZona = zona ? zona.querySelector('.judul-zona') : null;
    var teksZona = judulZona ? judulZona.textContent : '';
    function zonaMembaca(ya) {
        if (!zona) { return; }
        zona.classList.toggle('membaca', ya);
        judulZona.textContent = ya ? 'Membaca kode QR dari foto…' : teksZona;
    }
    function gagalTeks(judul, isi) {
        var teks = document.createElement('span');
        teks.textContent = isi;
        gagal(judul, teks);
    }
    function prosesFoto(file) {
        if (!file) { return; }
        if (!/^image\//.test(file.type)) {
            gagalTeks('Bukan file gambar', 'File "' + file.name + '" bukan gambar. Pakai foto JPG atau PNG yang berisi kode QR.');
            return;
        }
        zonaMembaca(true);
        var gambar = new Image();
        gambar.onload = function () {
            siapkanDetektor().then(function () {
                return baca(gambar, gambar.naturalWidth, gambar.naturalHeight);
            }).then(function (isi) {
                URL.revokeObjectURL(gambar.src);
                zonaMembaca(false);
                if (isi) { ketemu(isi); return; }
                gagalTeks('Kode QR tidak terbaca', 'Tidak ada kode QR yang terbaca di foto. Foto lebih dekat, pastikan terang dan tidak buram.');
            }).catch(function () {
                zonaMembaca(false);
                gagalTeks('Pembaca belum siap', 'Pembaca kode QR gagal dimuat. Periksa koneksi internet, atau ketik kodenya.');
            });
        };
        gambar.onerror = function () {
            URL.revokeObjectURL(gambar.src);
            zonaMembaca(false);
            gagalTeks('Gambar tidak bisa dibuka', 'File gambar rusak atau formatnya tidak didukung browser. Coba foto JPG atau PNG.');
        };
        gambar.src = URL.createObjectURL(file);
    }
    document.querySelectorAll('.js-foto').forEach(function (input) {
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            input.value = '';
            prosesFoto(file);
        });
    });

    // Tarik dan taruh: file boleh dilepas di mana saja di halaman ini, kotak foto ikut menyala
    var hitungSeret = 0;
    function bawaFile(e) { return !!(e.dataTransfer && [].indexOf.call(e.dataTransfer.types || [], 'Files') >= 0); }
    function selesaiSeret() {
        hitungSeret = 0;
        document.body.classList.remove('sedang-seret');
        if (zona) { zona.classList.remove('di-atas'); }
        if (judulZona && !zona.classList.contains('membaca')) { judulZona.textContent = teksZona; }
    }
    document.addEventListener('dragenter', function (e) {
        if (!bawaFile(e)) { return; }
        e.preventDefault();
        hitungSeret++;
        document.body.classList.add('sedang-seret');
        if (judulZona && !zona.classList.contains('membaca')) { judulZona.textContent = 'Lepaskan foto di sini'; }
    });
    document.addEventListener('dragover', function (e) {
        if (!bawaFile(e)) { return; }
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
        if (zona) { zona.classList.toggle('di-atas', zona.contains(e.target)); }
    });
    document.addEventListener('dragleave', function (e) {
        if (!bawaFile(e)) { return; }
        hitungSeret = Math.max(0, hitungSeret - 1);
        if (!hitungSeret) { selesaiSeret(); }
    });
    document.addEventListener('drop', function (e) {
        if (!bawaFile(e)) { return; }
        e.preventDefault();
        selesaiSeret();
        var file = e.dataTransfer.files && e.dataTransfer.files[0];
        if (file) { prosesFoto(file); } else { gagalTeks('Gambar tidak terbawa', 'Simpan dulu gambarnya ke laptop, lalu tarik file-nya ke kotak foto.'); }
    });

    // Tempel gambar (misalnya tangkapan layar chat WhatsApp) dengan Ctrl+V
    document.addEventListener('paste', function (e) {
        var isi = e.clipboardData && e.clipboardData.items;
        if (!isi) { return; }
        for (var i = 0; i < isi.length; i++) {
            if (isi[i].kind === 'file' && /^image\//.test(isi[i].type)) {
                e.preventDefault();
                prosesFoto(isi[i].getAsFile());
                return;
            }
        }
    });
    document.querySelectorAll('.js-lagi').forEach(function (b) { b.addEventListener('click', scanLagi); });
    el('tombolNyala').addEventListener('click', nyalakan);
    el('tombolMati').addEventListener('click', function () { if (aliran) { matikan(); } else { nyalakan(); } });
    el('tombolGanti').addEventListener('click', function () {
        if (kamera.length < 2) { return; }
        kameraKe = (kameraKe + 1) % kamera.length;
        matikan(true);
        nyalakan();
    });
    el('tombolSenter').addEventListener('click', function () {
        if (!aliran) { return; }
        senterNyala = !senterNyala;
        aliran.getVideoTracks()[0].applyConstraints({ advanced: [{ torch: senterNyala }] }).catch(function () {});
        this.setAttribute('aria-pressed', senterNyala ? 'true' : 'false');
    });
    window.addEventListener('pagehide', function () { matikan(true); });
    nyalakan();
})();
</script>
<?= $this->endSection() ?>