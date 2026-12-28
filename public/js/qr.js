/*
 * Menggambar kode QR untuk setiap elemen <div data-qr="TRX-...">.
 * Butuh pustaka qrcode-generator (global "qrcode") yang dimuat sebelum file ini.
 * Kalau pustaka gagal dimuat (misalnya tanpa internet), kode tetap terbaca dari tulisan di bawah QR.
 */
(function () {
    function gambar(el) {
        if (typeof window.qrcode !== 'function') { return; }
        var isi = el.getAttribute('data-qr');
        if (!isi) { return; }

        var qr = window.qrcode(0, 'M');   // ukuran otomatis, koreksi kesalahan sedang
        qr.addData(isi);
        qr.make();

        var n = qr.getModuleCount();
        var tepi = 4;                       // ruang putih wajib di sekeliling QR
        var sisi = n + tepi * 2;
        var jalur = '';
        for (var r = 0; r < n; r++) {
            for (var c = 0; c < n; c++) {
                if (qr.isDark(r, c)) { jalur += 'M' + (c + tepi) + ' ' + (r + tepi) + 'h1v1h-1z'; }
            }
        }

        el.innerHTML =
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + sisi + ' ' + sisi + '" ' +
            'shape-rendering="crispEdges" role="img" aria-label="Kode QR ' + isi.replace(/[<>&"]/g, '') + '">' +
            '<rect width="' + sisi + '" height="' + sisi + '" fill="#fff"/>' +
            '<path d="' + jalur + '" fill="#000"/></svg>';
        el.classList.add('qr-siap');
    }

    function semua() {
        document.querySelectorAll('[data-qr]').forEach(gambar);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', semua);
    } else {
        semua();
    }
})();