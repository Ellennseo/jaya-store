/*
 * Service worker Jaya Store: supaya katalog terakhir tetap bisa dibuka saat internet putus.
 * - Halaman: ambil dari internet dulu; kalau gagal, pakai salinan terakhir (khusus katalog) atau halaman offline.
 * - CSS, JS, ikon: pakai salinan, lalu diperbarui diam-diam.
 * Naikkan VERSI setiap kali isi file ini diubah.
 */
var VERSI = 'jaya-v1';
var DASAR = self.registration.scope;
var INTI = ['', 'css/jaya.css', 'js/tema.js', 'js/jaya.js', 'offline.html', 'favicon.svg', 'ikon/ikon-192.png'].map(function (p) { return new URL(p, DASAR).href; });

self.addEventListener('install', function (e) {
    e.waitUntil(caches.open(VERSI).then(function (c) { return c.addAll(INTI); }).then(function () { return self.skipWaiting(); }));
});

self.addEventListener('activate', function (e) {
    e.waitUntil(caches.keys().then(function (k) {
        return Promise.all(k.filter(function (n) { return n !== VERSI; }).map(function (n) { return caches.delete(n); }));
    }).then(function () { return self.clients.claim(); }));
});

self.addEventListener('fetch', function (e) {
    var r = e.request;
    if (r.method !== 'GET' || new URL(r.url).origin !== self.location.origin) { return; }
    var url = new URL(r.url);

    if (r.mode === 'navigate') {
        var katalog = url.href.split('#')[0] === DASAR || url.href.split('?')[0] === DASAR;
        e.respondWith(fetch(r).then(function (res) {
            if (katalog && res.ok) {
                var salin = res.clone();
                caches.open(VERSI).then(function (c) { c.put(DASAR, salin); });
            }
            return res;
        }).catch(function () {
            return caches.match(katalog ? DASAR : r).then(function (ada) {
                return ada || caches.match(new URL('offline.html', DASAR).href);
            });
        }));
        return;
    }

    if (/\.(css|js|svg|png|jpg|jpeg|webp|woff2)$/.test(url.pathname)) {
        e.respondWith(caches.open(VERSI).then(function (c) {
            return c.match(r).then(function (ada) {
                var baru = fetch(r).then(function (res) { if (res.ok) { c.put(r, res.clone()); } return res; }).catch(function () { return ada; });
                return ada || baru;
            });
        }));
    }
});