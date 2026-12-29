/*
 * Perilaku tampilan Jaya Store yang dipakai di semua halaman:
 * laci menu, kotak konfirmasi, pemberitahuan singkat, kembali ke atas, internet terputus,
 * tampilkan password, pilihan berbentuk kartu, saklar, getar, halaman Pengaturan,
 * pembaruan otomatis (status pesanan pelanggan, pesanan baru kasir, dashboard, stok, laporan), dan efek lensa kaca.
 */
(function () {
    'use strict';
    var $ = function (s, a) { return (a || document).querySelector(s); };
    var $$ = function (s, a) { return [].slice.call((a || document).querySelectorAll(s)); };
    var akar = document.documentElement;
    var atur = function () { return window.JayaTema ? window.JayaTema.baca() : {}; };
    var IKON = {
        warn: '<path d="M12 3l10 18H2z"/><path d="M12 10v4M12 17h.01"/>',
        trash: '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        logout: '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
        lock: '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        bag: '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        check: '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        bell: '<path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
        x: '<path d="M6 6l12 12M18 6L6 18"/>'
    };
    function svg(n, s, t) {
        return '<svg viewBox="0 0 24 24" width="' + (s || 20) + '" height="' + (s || 20) + '" fill="none" stroke="currentColor" stroke-width="' + (t || 2.2) +
            '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (IKON[n] || IKON.warn) + '</svg>';
    }
    function getar(ms) {
        if (atur().getar && navigator.vibrate) { try { navigator.vibrate(ms || 12); } catch (e) {} }
    }
    window.JayaGetar = getar;

    /* ---------- pemberitahuan singkat ---------- */
    function toast(teks, opsi) {
        opsi = opsi || {};
        var wadah = $('#toastWadah');
        if (!wadah) { return; }
        var el = document.createElement('div');
        el.className = 'toast';
        el.setAttribute('role', 'status');
        el.innerHTML = (opsi.ikon === false ? '' : svg(opsi.ikon || 'check', 18, 2.6)) + '<span class="teks"></span>';
        el.querySelector('.teks').textContent = teks;
        if (opsi.tautan) {
            var a = document.createElement('a');
            a.href = opsi.tautan; a.textContent = opsi.label || 'Lihat';
            el.appendChild(a);
        }
        if (opsi.form) { el.appendChild(opsi.form); }
        wadah.appendChild(el);
        var lama = opsi.lama || 6000;
        setTimeout(function () { el.style.transition = 'opacity .3s'; el.style.opacity = '0'; setTimeout(function () { el.remove(); }, 320); }, lama);
        return el;
    }
    window.JayaToast = toast;
    $$('[data-toast]').forEach(function (d) {
        var f = d.querySelector('form');
        toast(d.getAttribute('data-toast'), { tautan: d.getAttribute('data-tautan'), label: d.getAttribute('data-label'), ikon: d.getAttribute('data-ikon') || 'check', form: f, lama: f ? 10000 : 6000 });
    });

    /* ---------- laci menu (garis tiga) ---------- */
    var laci = $('#laci');
    if (laci && laci.showModal) {
        $$('[data-buka-laci]').forEach(function (b) { b.addEventListener('click', function () { laci.showModal(); }); });
        $$('[data-tutup-laci]').forEach(function (b) { b.addEventListener('click', function () { laci.close(); }); });
        laci.addEventListener('click', function (e) { if (e.target === laci) { laci.close(); } });
    }

    /* ---------- kotak konfirmasi sebelum aksi penting ---------- */
    var dlg = $('#konfirm');
    var lanjut = null;
    function bukaKonfirm(sumber, aksi) {
        if (!dlg || !dlg.showModal) { if (window.confirm(sumber.getAttribute('data-konfirm'))) { aksi(); } return; }
        var aman = sumber.getAttribute('data-konfirm-aman') === '1';
        var teks = sumber.getAttribute('data-konfirm-teks') || '';
        var tebal = sumber.getAttribute('data-konfirm-b') || '';
        $('#konfirmIkon').className = 'lingkar ' + (aman ? 'bul-sf2' : 'bul-koral');
        $('#konfirmIkon').innerHTML = svg(sumber.getAttribute('data-konfirm-ikon') || 'warn', 28);
        $('#konfirmJudul').textContent = sumber.getAttribute('data-konfirm');
        var p = $('#konfirmTeks');
        p.textContent = '';
        var bagian = teks.split('{b}');
        p.appendChild(document.createTextNode(bagian[0]));
        if (bagian.length > 1) {
            var b = document.createElement('b'); b.className = 'tx'; b.textContent = tebal; p.appendChild(b);
            p.appendChild(document.createTextNode(bagian.slice(1).join('')));
        }
        var ya = $('#konfirmYa');
        ya.className = 'bt ya ' + (aman ? '' : 'red');
        ya.innerHTML = (aman ? '' : svg(sumber.getAttribute('data-konfirm-ikon') === 'trash' ? 'trash' : 'x', 15)) + '<span></span>';
        ya.querySelector('span').textContent = sumber.getAttribute('data-konfirm-ya') || 'Ya, lanjutkan';
        $('#konfirmTidak').textContent = sumber.getAttribute('data-konfirm-tidak') || 'Batal';
        lanjut = aksi;
        dlg.showModal();
    }
    if (dlg) {
        $('#konfirmYa').addEventListener('click', function () { dlg.close(); getar(20); if (lanjut) { var f = lanjut; lanjut = null; f(); } });
        $('#konfirmTidak').addEventListener('click', function () { lanjut = null; dlg.close(); });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) { lanjut = null; dlg.close(); } });
    }
    document.addEventListener('submit', function (e) {
        var f = e.target;
        var pemicu = e.submitter && e.submitter.hasAttribute('data-konfirm') ? e.submitter : (f.hasAttribute('data-konfirm') ? f : null);
        if (!pemicu || f.dataset.sudahYakin === '1') { return; }
        e.preventDefault();
        bukaKonfirm(pemicu, function () {
            f.dataset.sudahYakin = '1';
            if (e.submitter && e.submitter.name) {
                var h = document.createElement('input'); h.type = 'hidden'; h.name = e.submitter.name; h.value = e.submitter.value; f.appendChild(h);
            }
            f.submit();
        });
    }, true);
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a[data-konfirm]') : null;
        if (!a) { return; }
        e.preventDefault();
        bukaKonfirm(a, function () { window.location.href = a.href; });
    });

    /* ---------- cegah formulir terkirim dua kali ---------- */
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (e.defaultPrevented || f.method.toLowerCase() !== 'post') { return; }
        setTimeout(function () { $$('button[type="submit"], button:not([type])', f).forEach(function (b) { b.disabled = true; }); }, 0);
    });

    /* ---------- tampilkan / sembunyikan password ---------- */
    $$('[data-lihat-sandi]').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = b.parentNode.querySelector('input');
            var lihat = input.type === 'password';
            input.type = lihat ? 'text' : 'password';
            b.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
            b.setAttribute('aria-pressed', lihat ? 'true' : 'false');
            b.querySelector('.i-buka').hidden = lihat;
            b.querySelector('.i-tutup').hidden = !lihat;
        });
    });

    /* ---------- pilihan berbentuk kartu (radio) ---------- */
    function rapikanPilihan() {
        $$('.opsi, .pilih-peran').forEach(function (l) {
            var i = l.querySelector('input');
            if (!i) { return; }
            l.classList.toggle('terpilih', i.checked);
            l.classList.toggle('mati', i.disabled);
        });
    }
    document.addEventListener('change', function (e) { if (e.target.closest && e.target.closest('.opsi, .pilih-peran')) { rapikanPilihan(); } });
    rapikanPilihan();

    /* ---------- saklar nyala / mati ---------- */
    document.addEventListener('click', function (e) {
        var s = e.target.closest ? e.target.closest('button.saklar') : null;
        if (!s || s.disabled) { return; }
        var on = s.getAttribute('aria-checked') !== 'true';
        s.setAttribute('aria-checked', on ? 'true' : 'false');
        var target = s.getAttribute('data-input') ? document.getElementById(s.getAttribute('data-input')) : null;
        if (target) { target.value = on ? '1' : '0'; }
        s.dispatchEvent(new CustomEvent('ubah', { bubbles: true, detail: on }));
        if (s.hasAttribute('data-kirim') && s.form) {
            var f = s.form;
            if (on && s.hasAttribute('data-minta-notif') && 'Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission().then(function () { f.submit(); }, function () { f.submit(); });
            } else {
                f.submit();
            }
        }
    });

    /* ---------- kekuatan password baru ---------- */
    $$('[data-kekuatan]').forEach(function (inp) {
        var w = document.getElementById(inp.getAttribute('data-kekuatan'));
        if (!w) { return; }
        var CEK = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
        var SILANG = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
        function cek() {
            var v = inp.value;
            var syarat = { '8': v.length >= 8, 'campur': /[a-zA-Z]/.test(v) && /\d/.test(v), 'panjang': v.length >= 12, 'simbol': /[^a-zA-Z0-9]/.test(v) };
            var skor = (syarat['8'] ? 1 : 0) + (syarat.campur ? 1 : 0) + (syarat.panjang ? 1 : 0) + (syarat.simbol ? 1 : 0);
            if (!syarat['8']) { skor = Math.min(skor, 1); }
            var bar = w.querySelector('.kekuatan');
            [].forEach.call(bar.children, function (b, i) { b.className = i < skor ? 'isi-k' : ''; });
            bar.classList.toggle('lemah', skor < 2);
            var label = w.querySelector('.label-kekuatan');
            label.textContent = !v ? 'Belum diisi' : ['Terlalu pendek', 'Lemah', 'Cukup kuat', 'Kuat', 'Sangat kuat'][skor];
            label.className = 'label-kekuatan t12 b7 ' + (skor < 2 ? 'koral' : 'lm');
            $$('[data-syarat]', w).forEach(function (el) {
                var ok = syarat[el.getAttribute('data-syarat')];
                el.classList.toggle('ok', !!ok);
                el.querySelector('.ik-s').innerHTML = ok ? CEK : SILANG;
            });
        }
        inp.addEventListener('input', cek);
        cek();
    });

    /* ---------- getar pendek ---------- */
    document.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-getar]')) { getar(); } });

    /* ---------- kerangka memuat saat mencari / pindah kategori ---------- */
    $$('form[data-memuat]').forEach(function (f) {
        f.addEventListener('submit', function () {
            var t = $(f.getAttribute('data-memuat'));
            var k = $('#kerangkaMuat');
            if (t && k) { t.innerHTML = k.innerHTML; }
        });
    });

    /* ---------- kembali ke atas ---------- */
    (function () {
        var hp = $('#atasHp'), lp = $('#atasLp');
        if (!hp && !lp) { return; }
        var terakhir = window.scrollY, diam = null, ujungTerlihat = false;
        var layar = function () { return window.innerHeight; };
        function sembunyi(ya) { [hp, lp].forEach(function (t) { if (t) { t.classList.toggle('sembunyi', ya); t.setAttribute('aria-hidden', ya ? 'true' : 'false'); t.tabIndex = ya ? -1 : 0; } }); }
        sembunyi(true);
        var ujung = $('[data-ujung]');
        if (ujung && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (en) { ujungTerlihat = en[0].isIntersecting; if (ujungTerlihat) { sembunyi(true); } }).observe(ujung);
        }
        window.addEventListener('scroll', function () {
            var y = window.scrollY;
            var panjang = document.documentElement.scrollHeight > layar() * 2.5;
            var naik = y < terakhir - 4, turun = y > terakhir + 4;
            if (!panjang || y < layar() * 1.5 || ujungTerlihat || turun) {
                sembunyi(true);
            } else if (naik) {
                sembunyi(false);
                clearTimeout(diam);
                diam = setTimeout(function () { sembunyi(true); }, 3000);
            }
            terakhir = y;
        }, { passive: true });
        $$('[data-ke-atas]').forEach(function (t) {
            t.addEventListener('click', function (e) {
                e.preventDefault();
                var kurang = akar.getAttribute('data-gerak') === 'kurang';
                window.scrollTo({ top: 0, behavior: kurang ? 'auto' : 'smooth' });
                sembunyi(true);
                var isi = $('#isi');
                if (isi) { isi.setAttribute('tabindex', '-1'); isi.focus({ preventScroll: true }); }
            });
        });
    })();

    /* ---------- internet terputus ---------- */
    (function () {
        var banner = $('#bannerOffline');
        function cek() {
            var putus = navigator.onLine === false;
            akar.classList.toggle('terputus', putus);
            if (banner) { banner.hidden = !putus; }
            $$('.butuh-internet button, button.butuh-internet').forEach(function (b) { if (putus) { b.dataset.matiOffline = '1'; b.disabled = true; } else if (b.dataset.matiOffline) { b.disabled = false; delete b.dataset.matiOffline; } });
        }
        window.addEventListener('offline', cek);
        window.addEventListener('online', function () { cek(); toast('Internet tersambung lagi.', { ikon: 'check' }); });
        $$('[data-coba-lagi]').forEach(function (b) { b.addEventListener('click', function () { window.location.reload(); }); });
        cek();
    })();

    /* ---------- halaman Pengaturan ---------- */
    (function () {
        var hal = $('#halamanAtur');
        if (!hal || !window.JayaTema) { return; }
        var ios = /iPhone|iPad|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        var chromium = !!window.chrome && /Chrome\//.test(navigator.userAgent) && !ios;
        function gambar() {
            var a = window.JayaTema.baca();
            $$('[data-atur-tema]', hal).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-atur-tema') === a.tema ? 'true' : 'false'); });
            $$('[data-atur-huruf]', hal).forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-atur-huruf') === a.huruf ? 'true' : 'false'); });
            $$('[data-atur-saklar]', hal).forEach(function (s) { s.setAttribute('aria-checked', a[s.getAttribute('data-atur-saklar')] ? 'true' : 'false'); });
            var lensa = $('[data-atur-saklar="lensa"]', hal);
            if (lensa) {
                lensa.disabled = !a.kaca || !chromium;
                if (!a.kaca) { lensa.setAttribute('aria-checked', 'false'); }
            }
        }
        hal.addEventListener('click', function (e) {
            var t = e.target.closest('[data-atur-tema]');
            if (t) { window.JayaTema.simpan({ tema: t.getAttribute('data-atur-tema') }); gambar(); return; }
            var h = e.target.closest('[data-atur-huruf]');
            if (h) { window.JayaTema.simpan({ huruf: h.getAttribute('data-atur-huruf') }); gambar(); }
        });
        hal.addEventListener('ubah', function (e) {
            var k = e.target.getAttribute('data-atur-saklar');
            if (!k) { return; }
            var ubah = {}; ubah[k] = e.detail;
            if (k === 'kaca' && !e.detail) { ubah.lensa = false; }
            window.JayaTema.simpan(ubah);
            gambar();
            if (k === 'getar' && e.detail) { getar(30); }
        });
        // saran sesuai kemampuan perangkat
        var info = $('[data-info-hp]', hal);
        if (info) {
            var mem = navigator.deviceMemory;
            var alat = window.matchMedia('(max-width: 991.98px)').matches ? 'HP ini' : info.getAttribute('data-info-hp');
            var teks;
            if (ios) {
                teks = '<b>' + alat + ': iPhone/iPad.</b> Efek lensa tidak tersedia. Kaca bening biasa tetap ringan kalau ingin dinyalakan.';
            } else if (mem && mem >= 6) {
                teks = '<b>' + alat + ': memori sekitar ' + mem + ' GB.</b> Cukup kuat. Kaca bening boleh dinyalakan kalau suka.';
            } else if (mem) {
                teks = '<b>' + alat + ': memori sekitar ' + mem + ' GB.</b> Tampilan solid sudah paling pas. Kalau kaca bening dinyalakan, scroll bisa tersendat dan baterai lebih cepat habis.';
            } else {
                teks = '<b>' + alat + ':</b> memori tidak terbaca di browser ini. Kalau scroll terasa berat setelah kaca bening dinyalakan, matikan lagi.';
            }
            info.innerHTML = teks;
        }
        gambar();
    })();

    /* ---------- izin pemberitahuan (halaman Akun) ---------- */
    $$('[data-minta-notif]').forEach(function (s) {
        s.addEventListener('ubah', function (e) {
            if (e.detail && 'Notification' in window && Notification.permission === 'default') { Notification.requestPermission(); }
        });
    });

    /* ---------- pembaruan otomatis ----------
     * Browser menanyakan data kecil (JSON) ke server secara berkala. Halaman hanya dimuat ulang kalau datanya
     * benar-benar berubah, dan ditunda selama tab tidak dibuka, pengguna sedang mengisi form, ada kotak
     * konfirmasi terbuka, atau internet putus. Atribut pemicunya dipasang di <body> oleh layouts/main.php.
     */
    var berhenti = false, menunggu = false, GULIR = 'jaya-gulir', TOLAK = 'jaya-cek-tolak';

    // Kembalikan posisi gulir setelah halaman dimuat ulang otomatis
    try {
        var gulir = JSON.parse(sessionStorage.getItem(GULIR) || 'null');
        sessionStorage.removeItem(GULIR);
        if (gulir && gulir.u === location.pathname + location.search) {
            window.addEventListener('load', function () { window.scrollTo(0, gulir.y); });
        }
    } catch (e) {}

    /** Pengguna sedang mengetik, memilih, atau ada isian yang sudah diubah tapi belum dikirim. */
    function sibukMengisi() {
        var a = document.activeElement;
        if (a && (a.isContentEditable || /^(TEXTAREA|SELECT)$/.test(a.tagName) ||
            (a.tagName === 'INPUT' && !/^(button|submit|reset|checkbox|radio|range|color|file|image)$/.test(a.type)))) { return true; }
        if (document.querySelector('dialog[open], details[open]')) { return true; }
        return $$('form input, form textarea, form select').some(function (el) {
            if (el.type === 'hidden' || el.disabled) { return false; }
            if (el.type === 'checkbox' || el.type === 'radio') { return el.checked !== el.defaultChecked; }
            if (el.tagName === 'SELECT') { return [].some.call(el.options, function (o) { return o.selected !== o.defaultSelected; }); }
            return el.value !== el.defaultValue;
        });
    }

    function muatUlang(tunda) {
        if (menunggu) { return; }
        menunggu = true;
        setTimeout(function coba() {
            if (document.hidden || navigator.onLine === false || sibukMengisi()) { setTimeout(coba, 4000); return; }
            try { sessionStorage.setItem(GULIR, JSON.stringify({ u: location.pathname + location.search, y: window.scrollY })); } catch (e) {}
            location.reload();
        }, tunda || 0);
    }

    /* Jawaban bukan data: sesi masuk habis, atau sistem keamanan hosting (misalnya aes.js di InfinityFree)
       meminta cek ulang browser. Muat ulang sekali supaya lolos cek; kalau dalam 3 menit tertolak lagi, berhenti
       dan beri tahu pengguna, supaya tidak berputar terus. */
    function tertolak() {
        var kini = Date.now(), lalu = 0;
        try { lalu = Number(sessionStorage.getItem(TOLAK)) || 0; } catch (e) {}
        if (kini - lalu < 180000) {
            if (!berhenti) {
                berhenti = true;
                toast('Pembaruan otomatis berhenti. Muat ulang halaman untuk melihat data terbaru.', { ikon: 'warn', tautan: location.href, label: 'Muat ulang', lama: 30000 });
            }
            return;
        }
        try { sessionStorage.setItem(TOLAK, String(kini)); } catch (e) {}
        muatUlang();
    }

    function ambilJson(url) {
        if (berhenti || !window.fetch) { return Promise.resolve(null); }
        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) {
                if (r.ok && (r.headers.get('content-type') || '').indexOf('json') !== -1) { return r.json(); }
                if (r.ok || r.status === 401) { tertolak(); }
                return null;
            })
            .catch(function () { return null; });
    }

    /** Jalankan cek() setiap `detik`, dan langsung sekali saat tab dibuka lagi. */
    function jadwal(cek, detik, walauTersembunyi) {
        function putar() { if (!berhenti && navigator.onLine !== false && (walauTersembunyi || !document.hidden)) { cek(); } }
        setInterval(putar, detik * 1000);
        document.addEventListener('visibilitychange', function () { if (!document.hidden) { putar(); } });
    }

    /* Pelanggan: status pesanan (tiap 20 detik di halaman pesanan, 60 detik di halaman lain) */
    (function () {
        var url = document.body.getAttribute('data-pantau-pesanan');
        if (!url) { return; }
        var detik = Number(document.body.getAttribute('data-pantau-detik')) || 60;
        var muat = document.body.hasAttribute('data-muat-ulang');
        var kunci = 'jaya-status-' + (document.body.getAttribute('data-user') || '');
        var awal = null;   // status saat halaman ini dibuka
        function lama() { try { return JSON.parse(localStorage.getItem(kunci)) || null; } catch (e) { return null; } }
        function cek() {
            ambilJson(url).then(function (d) {
                if (!d || !d.pesanan) { return; }
                var sebelum = lama(), sekarang = {}, berubah = false;
                d.pesanan.forEach(function (p) {
                    sekarang[p.id] = p.status;
                    if (awal && awal[p.id] !== p.status) { berubah = true; }
                    if (sebelum && sebelum[p.id] && sebelum[p.id] !== p.status) {
                        toast(p.kode + ': ' + p.label, { tautan: p.url, label: 'Lihat', ikon: 'bell', lama: 9000 });
                        if (d.notifikasi && 'Notification' in window && Notification.permission === 'granted') {
                            try { new Notification('Pesanan ' + p.label.toLowerCase(), { body: p.kode + ' · ' + p.pesan, icon: d.ikon, tag: 'jaya-' + p.id }); } catch (e) {}
                        }
                    }
                });
                try { localStorage.setItem(kunci, JSON.stringify(sekarang)); } catch (e) {}
                if (!awal) { awal = sekarang; return; }
                if (berubah && muat) { muatUlang(2500); }
            });
        }
        cek();
        jadwal(cek, detik);
    })();

    /* Kasir dan admin: pesanan baru (tiap 20 detik, tetap jalan walau tab tidak dibuka supaya bunyinya terdengar).
       Daftar Pesanan Masuk dimuat ulang saat ada perubahan apa pun, detail pesanan saat status pesanan itu berubah. */
    (function () {
        var url = document.body.getAttribute('data-pantau-kasir');
        if (!url) { return; }
        var suara = null;
        document.addEventListener('click', function () {
            if (!suara && (window.AudioContext || window.webkitAudioContext)) { suara = new (window.AudioContext || window.webkitAudioContext)(); }
        }, { once: true });
        function bunyi() {
            if (!suara) { return; }
            [0, 0.18].forEach(function (t) {
                var o = suara.createOscillator(), g = suara.createGain();
                o.frequency.value = 880; o.connect(g); g.connect(suara.destination);
                g.gain.setValueAtTime(0.0001, suara.currentTime + t);
                g.gain.exponentialRampToValueAtTime(0.25, suara.currentTime + t + 0.02);
                g.gain.exponentialRampToValueAtTime(0.0001, suara.currentTime + t + 0.15);
                o.start(suara.currentTime + t); o.stop(suara.currentTime + t + 0.16);
            });
        }
        var b = document.body;
        var terbaru = Number(b.getAttribute('data-terbaru') || 0);
        var muat = b.hasAttribute('data-muat-ulang'), versi = b.getAttribute('data-versi');
        var idPantau = b.getAttribute('data-pantau-id'), statusAwal = b.getAttribute('data-pantau-status');
        if (idPantau) { url += (url.indexOf('?') === -1 ? '?' : '&') + 'id=' + encodeURIComponent(idPantau); }
        function cek() {
            ambilJson(url).then(function (d) {
                if (!d) { return; }
                $$('[data-jam-pantau]').forEach(function (el) { el.textContent = d.jam; });
                var baru = d.terbaru > terbaru;
                if (baru) {
                    terbaru = d.terbaru;
                    bunyi(); getar(200);
                    toast('Pesanan baru masuk: ' + d.kode, { tautan: muat ? location.href : d.url, label: muat ? 'Muat' : 'Buka', ikon: 'bell', lama: 15000 });
                    if ('Notification' in window && Notification.permission === 'granted' && document.hidden) {
                        try { new Notification('Pesanan baru masuk', { body: d.kode + ' · ' + d.nama, tag: 'jaya-kasir' }); } catch (e) {}
                    }
                }
                if ((muat && versi && d.versi && d.versi !== versi) || (idPantau && d.status && d.status !== statusAwal)) {
                    muatUlang(baru ? 2500 : 0);
                }
            });
        }
        jadwal(cek, 20, true);
        if ('Notification' in window && Notification.permission === 'default') {
            document.addEventListener('click', function () { Notification.requestPermission(); }, { once: true });
        }
    })();

    /* Dashboard, Stok Barang (tiap 2 menit) dan Laporan (tiap 5 menit) */
    (function () {
        var url = document.body.getAttribute('data-segar');
        if (!url) { return; }
        var versi = document.body.getAttribute('data-segar-versi');
        jadwal(function () {
            ambilJson(url).then(function (d) { if (d && d.versi && d.versi !== versi) { muatUlang(); } });
        }, Number(document.body.getAttribute('data-segar-detik')) || 120);
    })();

    /* ---------- efek lensa di tepi kaca (opsional, khusus Chrome) ---------- */
    (function () {
        var ios = /iPhone|iPad|iPod/.test(navigator.userAgent);
        var chromium = !!window.chrome && /Chrome\//.test(navigator.userAgent) && !ios;
        if (!chromium) { return; }
        var NS = 'http://www.w3.org/2000/svg';
        var defs = null, n = 0;
        function peta(w, h) {
            var c = document.createElement('canvas'); c.width = w; c.height = h;
            var x = c.getContext('2d'), img = x.createImageData(w, h), d = img.data;
            var r = h / 2, tepi = Math.min(h * 0.42, 26);
            for (var yy = 0; yy < h; yy++) {
                for (var xx = 0; xx < w; xx++) {
                    var px = xx + 0.5, py = yy + 0.5;
                    var cx = Math.min(Math.max(px, r), w - r), dx = px - cx, dy = py - r;
                    var j = Math.sqrt(dx * dx + dy * dy) + 1e-6, dalam = r - j;
                    var s = Math.pow(Math.min(Math.max(1 - dalam / tepi, 0), 1), 2.2);
                    var i = (yy * w + xx) * 4;
                    d[i] = Math.min(Math.max(0.5 + 0.5 * (-dx / j) * s, 0), 1) * 255;
                    d[i + 1] = Math.min(Math.max(0.5 + 0.5 * (-dy / j) * s, 0), 1) * 255;
                    d[i + 2] = 128; d[i + 3] = 255;
                }
            }
            x.putImageData(img, 0, 0);
            return c.toDataURL();
        }
        function buat(el) {
            var w = Math.round(el.offsetWidth), h = Math.round(el.offsetHeight);
            if (w < 20 || h < 20) { return; }
            if (!defs) {
                var s = document.createElementNS(NS, 'svg');
                s.setAttribute('width', '0'); s.setAttribute('height', '0'); s.setAttribute('aria-hidden', 'true');
                s.style.position = 'absolute';
                defs = document.createElementNS(NS, 'defs'); s.appendChild(defs); document.body.appendChild(s);
            }
            var id = el.dataset.lensa || ('lensa' + (++n));
            el.dataset.lensa = id;
            var lama = document.getElementById(id); if (lama) { lama.remove(); }
            var kuat = 14, abr = 0.8;
            var m = function (a, b, c) { return a + ' 0 0 0 0  0 ' + b + ' 0 0 0  0 0 ' + c + ' 0 0  0 0 0 1 0'; };
            var dm = function (sc, hasil) { return '<feDisplacementMap in="SourceGraphic" in2="peta" scale="' + sc + '" xChannelSelector="R" yChannelSelector="G" result="' + hasil + '"/>'; };
            var wadah = document.createElementNS(NS, 'svg');
            wadah.innerHTML = '<filter id="' + id + '" x="0" y="0" width="1" height="1" primitiveUnits="userSpaceOnUse" color-interpolation-filters="sRGB">' +
                '<feImage href="' + peta(w, h) + '" x="0" y="0" width="' + w + '" height="' + h + '" preserveAspectRatio="none" result="peta"/>' +
                dm(2 * (kuat + abr), 'dr') + '<feColorMatrix in="dr" type="matrix" values="' + m(1, 0, 0) + '" result="r"/>' +
                dm(2 * kuat, 'dg') + '<feColorMatrix in="dg" type="matrix" values="' + m(0, 1, 0) + '" result="g"/>' +
                dm(2 * (kuat - abr), 'db') + '<feColorMatrix in="db" type="matrix" values="' + m(0, 0, 1) + '" result="b"/>' +
                '<feBlend in="r" in2="g" mode="screen" result="rg"/><feBlend in="rg" in2="b" mode="screen" result="rgb"/><feGaussianBlur in="rgb" stdDeviation="0.8"/></filter>';
            defs.appendChild(wadah.firstChild);
            var f = 'url(#' + id + ') saturate(170%) brightness(1.05)';
            el.style.backdropFilter = f; el.style.webkitBackdropFilter = f;
        }
        function lepas(el) { el.style.backdropFilter = ''; el.style.webkitBackdropFilter = ''; }
        function semua() {
            var nyala = akar.getAttribute('data-lensa') === '1';
            $$('.kc').forEach(function (el) { if (nyala && getComputedStyle(el).display !== 'none') { buat(el); } else { lepas(el); } });
        }
        var tunda = null;
        window.addEventListener('resize', function () { clearTimeout(tunda); tunda = setTimeout(semua, 250); });
        document.addEventListener('jaya:atur', function () { setTimeout(semua, 50); });
        semua();
    })();

    /* ---------- simpan halaman untuk dibuka saat internet putus ---------- */
    if ('serviceWorker' in navigator && document.body.getAttribute('data-sw')) {
        window.addEventListener('load', function () { navigator.serviceWorker.register(document.body.getAttribute('data-sw')).catch(function () {}); });
    }
})();