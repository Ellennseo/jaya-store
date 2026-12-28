/*
 * Mode terang / gelap Jaya Store.
 * Dimuat di <head> (tanpa defer) supaya warna sudah benar sebelum halaman tampil, jadi tidak berkedip.
 * Pilihan pengguna disimpan di localStorage "jaya-tema". Selama belum pernah memilih, ikut pengaturan HP/laptop.
 * Tombol ganti mode cukup diberi atribut data-tema-ganti.
 */
(function () {
    var KUNCI = 'jaya-tema';
    var akar  = document.documentElement;
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function tersimpan() {
        try { return localStorage.getItem(KUNCI); } catch (e) { return null; }
    }
    function sistem() {
        return media && media.matches ? 'dark' : 'light';
    }
    function rapikanTombol() {
        var gelap = akar.getAttribute('data-bs-theme') === 'dark';
        document.querySelectorAll('[data-tema-ganti]').forEach(function (b) {
            var teks = gelap ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
            b.setAttribute('aria-label', teks);
            b.setAttribute('title', teks);
        });
        var warna = document.querySelector('meta[name="theme-color"]');
        if (warna) { warna.setAttribute('content', gelap ? '#131A24' : '#FFFFFF'); }
    }
    function pasang(tema) {
        akar.setAttribute('data-bs-theme', tema === 'dark' ? 'dark' : 'light');
        rapikanTombol();
    }

    var awal = tersimpan();
    pasang(awal === 'dark' || awal === 'light' ? awal : sistem());

    // Ikut pengaturan sistem selama pengguna belum memilih sendiri
    if (media && media.addEventListener) {
        media.addEventListener('change', function () {
            if (!tersimpan()) { pasang(sistem()); }
        });
    }

    document.addEventListener('click', function (e) {
        var tombol = e.target.closest ? e.target.closest('[data-tema-ganti]') : null;
        if (!tombol) { return; }
        var baru = akar.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem(KUNCI, baru); } catch (err) {}
        pasang(baru);
    });

    document.addEventListener('DOMContentLoaded', rapikanTombol);
})();