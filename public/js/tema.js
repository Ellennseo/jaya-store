/*
 * Pengaturan tampilan Jaya Store (tema, ukuran huruf, kaca bening, gerakan, getar).
 * Dimuat di <head> tanpa defer supaya warna sudah benar sebelum halaman tampil (tidak berkedip).
 * Semua pilihan disimpan di perangkat ini (localStorage "jaya-atur"), berlaku untuk semua halaman.
 * Tombol ganti mode cukup diberi atribut data-tema-ganti.
 */
(function () {
    var KUNCI = 'jaya-atur';
    var akar = document.documentElement;
    var gelapHp = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    var gerakHp = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

    var bawaan = {
        tema: 'ikuti',            // terang | krem | gelap | ikuti
        kremMalam: false,         // 18.00 - 06.00 pindah ke krem
        huruf: 'normal',          // normal | besar | sangat
        kaca: false,              // kaca bening (hiasan, opsional)
        lensa: false,             // efek lensa di tepi kaca (khusus Chrome)
        gerak: !!(gerakHp && gerakHp.matches),   // kurangi gerakan
        getar: true               // getar pendek saat menekan tombol penting
    };

    function baca() {
        var a = {};
        try { a = JSON.parse(localStorage.getItem(KUNCI)) || {}; } catch (e) { a = {}; }
        // pilihan dari versi lama (jaya-tema: dark / light)
        if (!a.tema) {
            try {
                var lama = localStorage.getItem('jaya-tema');
                if (lama === 'dark') { a.tema = 'gelap'; }
                if (lama === 'light') { a.tema = 'terang'; }
            } catch (e) {}
        }
        var hasil = {};
        for (var k in bawaan) { hasil[k] = (k in a) ? a[k] : bawaan[k]; }
        return hasil;
    }

    function malam() {
        var j = new Date().getHours();
        return j >= 18 || j < 6;
    }

    function temaAktif(a) {
        if (a.kremMalam && malam()) { return 'krem'; }
        if (a.tema === 'ikuti') { return gelapHp && gelapHp.matches ? 'gelap' : 'terang'; }
        return a.tema === 'gelap' || a.tema === 'krem' ? a.tema : 'terang';
    }

    function terapkan() {
        var a = baca();
        var tema = temaAktif(a);
        akar.setAttribute('data-tema', tema);
        akar.setAttribute('data-huruf', a.huruf);
        akar.setAttribute('data-kaca', a.kaca ? '1' : '0');
        akar.setAttribute('data-lensa', a.kaca && a.lensa ? '1' : '0');
        akar.setAttribute('data-gerak', a.gerak ? 'kurang' : 'biasa');
        var warna = document.querySelector('meta[name="theme-color"]');
        if (warna) { warna.setAttribute('content', tema === 'gelap' ? '#0C0D0B' : (tema === 'krem' ? '#F4ECD8' : '#F2F3EE')); }
        var label = tema === 'gelap' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
        var tombol = document.querySelectorAll('[data-tema-ganti]');
        for (var i = 0; i < tombol.length; i++) {
            tombol[i].setAttribute('aria-label', label);
            tombol[i].setAttribute('title', label);
        }
        try { document.dispatchEvent(new CustomEvent('jaya:atur', { detail: a })); } catch (e) {}
        return a;
    }

    function simpan(ubah) {
        var a = baca();
        for (var k in ubah) { a[k] = ubah[k]; }
        try { localStorage.setItem(KUNCI, JSON.stringify(a)); } catch (e) {}
        return terapkan();
    }

    window.JayaTema = { baca: baca, simpan: simpan, terapkan: terapkan, aktif: function () { return temaAktif(baca()); } };

    terapkan();

    if (gelapHp && gelapHp.addEventListener) { gelapHp.addEventListener('change', terapkan); }
    setInterval(function () { if (baca().kremMalam) { terapkan(); } }, 60000);

    document.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target.closest('[data-tema-ganti]') : null;
        if (!t) { return; }
        simpan({ tema: akar.getAttribute('data-tema') === 'gelap' ? 'terang' : 'gelap', kremMalam: false });
    });
    document.addEventListener('DOMContentLoaded', terapkan);
})();