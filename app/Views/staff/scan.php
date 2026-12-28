<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Scan Nota untuk kasir dan admin (Staff\Pesanan::scan).
 * Kamera membaca kode QR di nota atau di HP pelanggan (isinya kode transaksi),
 * lalu detail pesanan terbuka otomatis setelah 2 detik.
 * Kalau kamera tidak bisa dipakai: ambil foto kode QR, atau ketik kode TRX-... / AMB-...
 * Data: $riwayat (pesanan yang di-scan hari ini oleh akun ini).
 */
$kembaliKe = site_url('staff/pesanan');
$errors    = (array) session()->getFlashdata('errors');
?>

<div class="scan-layar" id="scanLayar"
     data-cari="<?= esc(site_url('staff/scan/cari'), 'attr') ?>">

    <!-- HP: bar atas di atas gambar kamera -->
    <div class="scan-atas">
        <a href="<?= esc($kembaliKe) ?>" class="btn btn-ikon" aria-label="Kembali ke pesanan masuk"><i class="bi bi-chevron-left"></i></a>
        <strong>Scan nota</strong>
        <button type="button" class="btn btn-ikon" id="tombolSenter" aria-label="Nyalakan senter" aria-pressed="false" hidden><i class="bi bi-lightning"></i></button>
        <span id="senterKosong" style="width: 38px"></span>
    </div>

    <!-- Laptop: judul dan tombol kamera -->
    <div class="d-none d-md-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="judul-hal">Scan Nota</h1>
            <p class="sub-hal">Arahkan kode QR di nota atau di HP pelanggan ke kamera. Detail pesanan terbuka otomatis.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-secondary" id="tombolGanti" hidden><i class="bi bi-arrow-left-right me-1"></i>Ganti kamera</button>
            <button type="button" class="btn btn-outline-danger" id="tombolMati"><i class="bi bi-x-lg me-1"></i>Matikan kamera</button>
        </div>
    </div>

    <div class="row g-4 scan-baris">
        <div class="col-lg-7 d-flex flex-column gap-3 kolom-kamera">
            <div class="card kartu-kamera overflow-hidden">
                <div class="scan-kamera">
                    <video id="video" playsinline muted></video>
                    <div class="scan-bingkai" aria-hidden="true"><i></i><i></i><i></i><i></i><div class="scan-garis" id="garisScan"></div></div>
                    <div class="scan-petunjuk">
                        <div class="fw-bold">Arahkan kode QR ke dalam kotak</div>
                        <div class="small" style="color:#C9D3DF">Bisa dari nota cetak atau layar HP pelanggan</div>
                    </div>
                    <div class="scan-pesan" id="pesanKamera">
                        <div>
                            <p id="teksPesanKamera">Menyalakan kamera…</p>
                            <button type="button" class="btn btn-success btn-sm" id="tombolNyala" hidden><i class="bi bi-camera me-1"></i>Nyalakan kamera</button>
                            <label class="btn btn-outline-secondary btn-sm mt-2" id="tombolFotoKamera" hidden>
                                <i class="bi bi-image me-1"></i>Ambil foto kode QR
                                <input type="file" accept="image/*" capture="environment" class="d-none js-foto">
                            </label>
                        </div>
                    </div>
                </div>
                <div class="scan-info">
                    <span><span class="titik" id="titikKamera"></span><span id="statusKamera">Kamera belum aktif</span></span>
                    <span class="text-muted">Kode QR</span>
                </div>
            </div>

            <div class="card scan-lembar">
                <div class="card-body p-0 p-md-3">
                    <div class="lembar-pegangan" aria-hidden="true"></div>
                    <?php foreach ($errors as $err): ?>
                        <div class="alert alert-danger py-2 small d-md-none"><?= esc($err) ?></div>
                    <?php endforeach; ?>
                    <form method="get" action="<?= site_url('staff/scan/buka') ?>">
                        <label for="kodeManual" class="form-label">
                            <span class="d-none d-md-inline">Kode QR rusak atau tidak terbaca? Ketik kodenya</span>
                            <span class="d-md-none">Tidak terbaca? Ketik kodenya</span>
                        </label>
                        <div class="cari">
                            <div class="cari-isi">
                                <input type="text" id="kodeManual" name="kode" class="form-control ps-3" placeholder="TRX-... atau AMB-..."
                                       autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                            </div>
                            <button class="btn btn-success" type="submit">Buka</button>
                        </div>
                    </form>
                    <label class="btn btn-link btn-sm px-0 mt-1 text-decoration-underline fw-bold">
                        <i class="bi bi-image me-1"></i>Atau pakai foto kode QR
                        <input type="file" accept="image/*" capture="environment" class="d-none js-foto">
                    </label>
                </div>
            </div>
        </div>

        <div class="col-lg-5 scan-samping" id="kolomHasil">
            <!-- Hasil scan: diisi oleh script -->
            <div class="card mb-3" id="kartuHasil" hidden>
                <div class="card-body">
                    <div class="lembar-pegangan" aria-hidden="true"></div>
                    <div id="hasilBerhasil" hidden>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="pil pil-ada"><i class="bi bi-check-lg"></i>Pesanan ditemukan</span>
                            <span class="text-muted small d-none d-md-inline">baru saja</span>
                            <span class="pil d-md-none" id="hasilStatusHp"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div class="kode-trx fs-5" id="hasilKode"></div>
                            <span class="pil d-none d-md-inline-flex" id="hasilStatus"></span>
                        </div>
                        <div class="text-muted small mt-1" id="hasilInfo"></div>
                        <div class="garis-putus my-3"></div>
                        <div id="hasilBarang" class="d-flex flex-column gap-2 small"></div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <strong>Total</strong><span class="harga-besar fs-5" id="hasilTotal"></span>
                        </div>
                        <p class="text-muted small mt-3 mb-3"><i class="bi bi-clock me-1"></i><span id="hasilHitung">Membuka detail pesanan dalam 2 detik…</span></p>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-success flex-fill" id="tombolBuka">Buka detail<span class="d-none d-md-inline"> sekarang</span></a>
                            <button type="button" class="btn btn-outline-secondary js-lagi">Scan lagi</button>
                        </div>
                    </div>
                    <div id="hasilGagal" hidden>
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <div class="scan-hasil-ikon"><i class="bi bi-exclamation-triangle"></i></div>
                            <div>
                                <h2 class="h6 mb-1" id="gagalJudul">Kode QR tidak dikenali</h2>
                                <p class="small text-muted mb-0" id="gagalTeks"></p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success w-100 js-lagi">Scan lagi</button>
                    </div>
                </div>
            </div>

            <div class="card riwayat">
                <div class="card-body">
                    <h2 class="h6 mb-2">Scan hari ini</h2>
                    <?php if (empty($riwayat)): ?>
                        <p class="text-muted small mb-0">Belum ada. Pesanan yang di-scan akan muncul di sini.</p>
                    <?php else: ?>
                        <div class="riwayat-scan">
                            <?php foreach ($riwayat as $r): ?>
                                <a href="<?= site_url('staff/pesanan/' . $r['id']) ?>" class="d-flex justify-content-between align-items-center gap-2 py-2 text-decoration-none">
                                    <span>
                                        <span class="d-block fw-bold"><?= esc($r['kode_transaksi']) ?></span>
                                        <span class="d-block text-muted small fw-medium"><?= esc($r['pelanggan'] ?? 'Pembeli langsung') ?> · <?= esc($r['jam']) ?></span>
                                    </span>
                                    <span class="pil status-<?= esc($r['status'], 'attr') ?>"><?= esc(status_label($r['status'], $r['metode'] ?? null)) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <canvas id="kanvas" hidden></canvas>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var layar   = document.getElementById('scanLayar');
    var video   = document.getElementById('video');
    var kanvas  = document.getElementById('kanvas');
    var konteks = kanvas.getContext('2d', { willReadFrequently: true });
    var URL_CARI = layar.dataset.cari;

    var el = function (id) { return document.getElementById(id); };
    var aliran = null;        // MediaStream kamera
    var kamera = [];          // daftar kamera
    var kameraKe = 0;
    var detektor = null;      // BarcodeDetector bawaan browser, kalau ada
    var berjalan = false;     // sedang mencari kode QR
    var sibuk = false;
    var pindahTimer = null;
    var senterNyala = false;
    var terakhir = '';        // isi QR terakhir yang dibaca
    var abaikanSampai = 0;    // setelah "Scan lagi", kode yang sama diabaikan sebentar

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
        el('tombolMati').innerHTML = aktif
            ? '<i class="bi bi-x-lg me-1"></i>Matikan kamera'
            : '<i class="bi bi-camera me-1"></i>Nyalakan kamera';
        el('tombolMati').className = 'btn ' + (aktif ? 'btn-outline-danger' : 'btn-success');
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

    // Baca kode QR dari video atau gambar. Hasilnya teks isi QR, atau null.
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
            pesanKamera('Kamera langsung hanya bisa dipakai lewat https atau localhost. Ambil foto kode QR, atau ketik kodenya di bawah.', { foto: true });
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
            // Senter (hanya kamera belakang HP tertentu)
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
                : 'Kamera tidak bisa dinyalakan. Pakai foto kode QR, atau ketik kodenya di bawah.', { nyala: true, foto: true });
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
        el('kolomHasil').classList.add('ada-hasil');
    }

    function gagal(judul, teks) {
        el('gagalJudul').textContent = judul;
        el('gagalTeks').innerHTML = '';
        el('gagalTeks').appendChild(teks);
        tampilkanKartu(false);
    }

    function ketemu(isi) {
        berjalan = false;
        terakhir = isi;
        if (navigator.vibrate) { navigator.vibrate(80); }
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
                        var b = document.createElement('strong'); b.textContent = potong; teks.append(b);
                        teks.append(' bukan nota Jaya Store. Coba scan kode QR di bagian bawah nota.');
                        gagal('Kode QR tidak dikenali', teks);
                    } else {
                        teks.textContent = d.pesan + ' Mungkin pesanan sudah dihapus atau kodenya salah ketik.';
                        gagal('Pesanan tidak ditemukan', teks);
                    }
                    return;
                }
                el('hasilKode').textContent = d.kode;
                ['hasilStatus', 'hasilStatusHp'].forEach(function (id) {
                    el(id).textContent = d.label;
                    el(id).className = el(id).className.replace(/status-\S+/g, '').trim() + ' status-' + d.status;
                });
                el('hasilInfo').textContent = [d.pelanggan, d.metode, d.kodeAmbil].filter(Boolean).join(' · ');
                var daftar = el('hasilBarang');
                daftar.innerHTML = '';
                d.barang.forEach(function (b) {
                    var baris = document.createElement('div');
                    baris.className = 'd-flex justify-content-between gap-3';
                    var kiri = document.createElement('span'); kiri.textContent = b.nama + ' × ' + b.jumlah;
                    var kanan = document.createElement('span'); kanan.className = 'text-nowrap'; kanan.textContent = rupiah(b.subtotal);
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
        el('kolomHasil').classList.remove('ada-hasil');
        if (aliran) { berjalan = true; putar(); }
    }

    // Foto kode QR: dipakai kalau kamera langsung tidak bisa (misalnya dibuka lewat http di HP)
    document.querySelectorAll('.js-foto').forEach(function (input) {
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            input.value = '';
            if (!file) { return; }
            var gambar = new Image();
            gambar.onload = function () {
                siapkanDetektor().then(function () {
                    return baca(gambar, gambar.naturalWidth, gambar.naturalHeight);
                }).then(function (isi) {
                    URL.revokeObjectURL(gambar.src);
                    if (isi) { ketemu(isi); return; }
                    var teks = document.createElement('span');
                    teks.textContent = 'Tidak ada kode QR yang terbaca di foto. Foto lebih dekat, pastikan terang dan tidak buram.';
                    gagal('Kode QR tidak terbaca', teks);
                }).catch(function () {
                    var teks = document.createElement('span');
                    teks.textContent = 'Pembaca kode QR gagal dimuat. Periksa koneksi internet, atau ketik kodenya.';
                    gagal('Pembaca belum siap', teks);
                });
            };
            gambar.src = URL.createObjectURL(file);
        });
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