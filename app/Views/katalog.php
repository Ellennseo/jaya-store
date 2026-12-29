<?php
/**
 * Katalog: kepala toko, kategori, daftar produk.
 * Pilih produk dan jumlahnya dulu (tombol Tambah), lalu masukkan ke keranjang sekaligus lewat bar di bawah.
 * @var array  $produk
 * @var array  $kategori
 * @var array  $keranjang  [produk_id => jumlah]
 * @var string $cari
 * @var array  $saran
 * @var int    $semua
 */
$role   = session()->get('logged_in') ? session()->get('role') : 'tamu';
$boleh  = in_array($role, ['pelanggan', 'tamu'], true);   // petugas hanya melihat
$status = toko_status();
$batas  = config('Toko')->batasStokMenipis;
$this->extend('layouts/main');
$this->setVar('kepala', ['mode' => 'kapsul', 'tab' => 'Katalog', 'menu' => 'Katalog', 'cari' => true, 'atas' => true, 'kelasBody' => 'hal-katalog']);
$alamatPendek = trim(explode(',', (string) toko('alamat'))[0]);
?>
<?= $this->section('content') ?>

<?php if ($cari === ''): ?>
    <!-- ===== Kepala toko (HP) ===== -->
    <section class="toko-hp hp" style="margin:0 -18px">
        <div class="bidang" style="height:176px"></div>
        <div class="logo-wadah"><span class="logo-bulat" style="width:92px;height:92px"><?= logo_tanda(54) ?></span></div>
        <div class="tengah" style="padding:8px 18px 0">
            <h1 class="t21"><?= nama_toko_html() ?></h1>
            <div class="mu t12" style="margin-top:3px">Toko sembako · <b class="lm"><?= esc($status['teks']) ?></b> · <?= esc($alamatPendek) ?></div>
        </div>
        <div class="cd toko-info" style="margin:14px 18px 0">
            <div>
                <?php if (toko_antar()): ?>
                    <div class="t13 b8 lm">Diantar <?= rupiah(toko('ongkir')) ?></div><div class="mu t11">Ambil di toko tanpa ongkir</div>
                <?php else: ?>
                    <div class="t13 b8 lm">Ambil di toko</div><div class="mu t11">Pengantaran sedang libur</div>
                <?php endif; ?>
            </div>
            <span class="garis"></span>
            <div class="tengah"><div class="t13 b8"><?= esc(toko_jam()) ?></div><div class="mu t11"><?= esc(toko_hari()) ?></div></div>
        </div>
    </section>

    <!-- ===== Kepala toko (laptop) ===== -->
    <section class="toko-l lp">
        <div class="bidang besar" style="height:190px;border-radius:28px"></div>
        <div class="kepala">
            <span class="logo-bulat" style="width:124px;height:124px;border-width:6px"><?= logo_tanda(74) ?></span>
            <div><h1 class="t30"><?= nama_toko_html() ?></h1><div class="mu" style="margin-top:3px">Toko sembako · <b class="lm"><?= esc($status['teks']) ?></b> · <?= esc(toko('alamat')) ?></div></div>
        </div>
        <div class="cd info-l">
            <?php
            $info = [
                ['truck', toko_antar() ? 'Diantar ' . rupiah(toko('ongkir')) : 'Pengantaran libur', toko_antar() ? 'Ongkir ke alamat Anda' . ((int) toko('gratis_ongkir') > 0 ? ', gratis mulai ' . rupiah(toko('gratis_ongkir')) : '') : 'Sementara hanya ambil di toko'],
                ['store', 'Ambil di toko', 'Tanpa ongkir'],
                ['receipt', 'Bayar di tempat', 'COD, tanpa transfer'],
                ['clock', toko_jam(), toko_hari()],
            ];
            foreach ($info as $i => [$ik, $a, $b]): ?>
                <div class="sel">
                    <span class="lingkar bul-lime" style="width:42px;height:42px"><?= ikon($ik, 19) ?></span>
                    <div><b class="t14 <?= $i === 0 ? 'lm' : '' ?>"><?= esc($a) ?></b><div class="mu t12"><?= esc($b) ?></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($status['bisa_pesan'] === false): ?>
        <div class="kotak-peringatan" style="margin-top:14px"><?= ikon('clock', 20, 2.2) ?><div><b class="judul">Toko tutup sementara</b>Katalog tetap bisa dilihat, tapi belum bisa memesan. Tanya kabar terbaru lewat WhatsApp.</div></div>
    <?php elseif ($role === 'pelanggan'): ?>
        <div class="banner hp" style="margin-top:14px">
            <div class="t17 b8" style="line-height:1.2">Bayar di tempat (COD)</div>
            <div class="t12 b6" style="margin-top:4px">Bayar saat barang diterima atau saat diambil di toko.</div>
            <a class="bt xs ink" href="#daftarProduk">Mulai belanja</a>
            <?= view('partials/lingkar_foto', ['produk' => $produk]) ?>
        </div>
    <?php elseif ($role === 'tamu'): ?>
        <div class="banner hp" style="margin-top:14px">
            <div class="t17 b8" style="line-height:1.2">Masuk dulu untuk memesan</div>
            <div class="t12 b6" style="margin-top:4px">Harga dan stok tetap bisa dilihat tanpa akun.</div>
            <a class="bt xs ink" href="<?= site_url('login') ?>">Masuk atau daftar <?= ikon('right', 14, 2.4) ?></a>
            <?= view('partials/lingkar_foto', ['produk' => $produk]) ?>
        </div>
    <?php endif; ?>

    <?php if ($kategori): ?>
        <div class="rw" id="kategori" style="padding:18px 0 10px"><h2 class="t17 hp">Kategori</h2><h2 class="t18 lp" style="margin-top:6px">Kategori</h2></div>
        <div class="baris-chip" role="group" aria-label="Pilih kategori">
            <button type="button" class="ch chk on" aria-pressed="true" data-kat="semua"><span class="bul"><?= ikon('box', 16, 1.9) ?></span>Semua</button>
            <?php foreach ($kategori as $kt): ?>
                <button type="button" class="ch chk" aria-pressed="false" data-kat="<?= (int) $kt['id'] ?>"><span class="bul"><?= ikon(ikon_kategori($kt['nama']), 16, 1.9) ?></span><?= esc($kt['nama']) ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="jarak-kepala hp"></div>
<?php endif; ?>

<div class="rw" style="padding:18px 0 10px">
    <h2 class="t17"><?= $cari !== '' ? 'Hasil pencarian' : 'Daftar Produk' ?></h2>
    <span class="mu t12 b7"><span id="jumlahTampil"><?= count($produk) ?></span> produk</span>
</div>
<?php if ($cari !== '' && $produk): ?>
    <p class="mu" style="margin:-4px 0 12px">Untuk <b class="tx">"<?= esc($cari) ?>"</b> · <a href="<?= site_url('/') ?>">Hapus pencarian</a></p>
<?php endif; ?>

<div id="daftarProduk">
<?php if (! $produk && $cari !== ''): ?>
    <div class="kosong">
        <span class="lingkar"><?= ikon('search', 42, 1.8) ?></span>
        <h2>Barangnya belum ada</h2>
        <p>Tidak ada produk untuk <b class="tx">"<?= esc($cari) ?>"</b>. Coba kata lain atau tanyakan langsung ke toko.</p>
    </div>
    <?php if ($saran): ?>
        <div style="padding:4px 0 0"><div class="lb">Mungkin maksudnya</div>
            <div class="baris g8 bungkus"><?php foreach ($saran as $s): ?><a class="ch h40 t13" href="<?= site_url('/') . '?cari=' . rawurlencode($s) ?>"><?= ikon('search', 14) ?> <?= esc($s) ?></a><?php endforeach; ?></div>
        </div>
    <?php endif; ?>
    <div style="padding:18px 0;max-width:460px"><a class="bt o w" href="<?= esc(wa_toko('Halo Jaya Store, apakah ada ' . $cari . '?'), 'attr') ?>" target="_blank" rel="noopener"><?= ikon('wa', 16) ?> Tanya toko lewat WhatsApp</a></div>
<?php elseif (! $produk): ?>
    <div class="kosong"><span class="lingkar"><?= ikon('box', 42, 1.8) ?></span><h2>Belum ada produk</h2><p>Produk akan tampil di sini setelah ditambahkan toko.</p></div>
<?php else: ?>
    <?php
    // Kelompokkan produk per kategori (urut nama kategori), produk tanpa kategori di paling bawah
    $grupProduk = [];
    foreach ($produk as $p) {
        $grupProduk[(int) $p['kategori_id']][] = $p;
    }
    $namaKat = [];
    foreach ($kategori as $kt) {
        $namaKat[(int) $kt['id']] = $kt['nama'];
    }
    $urutKat = array_merge(array_keys($namaKat), array_diff(array_keys($grupProduk), array_keys($namaKat)));
    ?>
    <?php foreach ($urutKat as $kid): if (empty($grupProduk[$kid])) { continue; } $namaGrup = $namaKat[$kid] ?? 'Lainnya'; ?>
    <section class="grup-kat" data-grup="<?= $kid ?>" aria-labelledby="judulKat<?= $kid ?>">
        <div class="judul-grup">
            <span class="bul"><?= ikon(ikon_kategori($namaGrup), 16, 1.9) ?></span>
            <h3 id="judulKat<?= $kid ?>"><?= esc($namaGrup) ?></h3>
            <span class="garis" aria-hidden="true"></span>
            <span class="mu t12 b7"><?= count($grupProduk[$kid]) ?> produk</span>
        </div>
    <div class="daftar-produk">
        <?php foreach ($grupProduk[$kid] as $p):
            $id      = (int) $p['id'];
            $stok    = (int) $p['stok'];
            $diKrj   = (int) ($keranjang[$id] ?? 0);
            $maks    = max(0, $stok - $diKrj);
            $habis   = $stok < 1;
            $pill    = $habis ? ['habis', 'Habis'] : ($stok <= $batas ? ['sisa', 'Sisa ' . $stok] : ['stok', 'Stok ' . $stok]);
            ?>
            <article class="kartu cd <?= $habis ? 'habis' : '' ?>" id="produk-<?= $id ?>" data-id="<?= $id ?>" data-harga="<?= (float) $p['harga'] ?>" data-maks="<?= $maks ?>" data-kat="<?= (int) $p['kategori_id'] ?>" data-nama="<?= esc($p['nama'], 'attr') ?>">
                <?= foto_produk($p, 104, 18, $habis) ?>
                <div class="badan">
                    <div class="rw atas" style="gap:6px"><h3><a href="<?= site_url('produk/' . $id) ?>"><?= esc($p['nama']) ?></a></h3><span class="pl <?= $pill[0] ?>"><?= $pill[1] ?></span></div>
                    <?php if ($diKrj > 0): ?>
                        <div class="meta hijau js-biasa"><?= ikon('check', 13, 2.6) ?><?= $diKrj ?> di keranjang</div>
                    <?php else: ?>
                        <div class="meta js-biasa"><?= ikon('box', 13) ?>per <?= esc($p['satuan']) ?></div>
                    <?php endif; ?>
                    <div class="meta js-pilih-teks" hidden></div>
                    <div class="bawah js-biasa">
                        <b class="harga <?= $habis ? 'mu' : '' ?>"><?= rupiah($p['harga']) ?></b>
                        <?php if (! $boleh): ?>
                            <span class="mu t12">per <?= esc($p['satuan']) ?></span>
                        <?php elseif ($habis): ?>
                            <button class="bt xs x" type="button" disabled>Stok habis</button>
                        <?php elseif ($maks < 1): ?>
                            <button class="bt xs x" type="button" disabled title="Semua stok sudah di keranjang">Sudah semua</button>
                        <?php elseif ($diKrj > 0): ?>
                            <button class="bt xs o js-mulai" type="button" data-getar><?= ikon('plus', 13, 2.4) ?> Tambah lagi</button>
                        <?php else: ?>
                            <button class="bt xs tambah js-mulai" type="button" data-getar><?= ikon('plus', 13, 2.6) ?> Tambah</button>
                        <?php endif; ?>
                    </div>
                    <?php if ($boleh && $maks > 0): ?>
                        <div class="bawah js-pilih" hidden>
                            <button type="button" class="bt xs d js-batal" aria-label="Batal pilih <?= esc($p['nama'], 'attr') ?>"><?= ikon('x', 13, 2.4) ?> Batal</button>
                            <div class="spk">
                                <button type="button" class="js-kurang" aria-label="Kurangi <?= esc($p['nama'], 'attr') ?>"></button>
                                <input class="js-n" type="number" inputmode="numeric" min="1" max="<?= $maks ?>" value="1" aria-label="Jumlah <?= esc($p['nama'], 'attr') ?>, bisa diketik">
                                <button type="button" class="ad js-tambah" aria-label="Tambah <?= esc($p['nama'], 'attr') ?>" data-getar><?= ikon('plus', 16, 2.4) ?></button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    </section>
    <?php endforeach; ?>

    <div class="ujung" data-ujung>
        <div class="garis"><span></span><b>Sudah sampai bawah</b><span></span></div>
        <div class="mu t13"><span id="jumlahUjung"><?= count($produk) ?></span> dari <?= $cari !== '' ? count($produk) : (int) $semua ?> produk ditampilkan</div>
        <div class="baris g8 bungkus" style="justify-content:center">
            <a class="bt o h44" href="#isi" data-ke-atas><?= ikon('atas', 16, 2.6) ?> Kembali ke atas</a>
            <?php if ($cari !== ''): ?>
                <a class="bt teks h44" href="<?= site_url('/') ?>">Lihat semua produk</a>
            <?php elseif ($kategori): ?>
                <a class="bt teks h44" href="#kategori">Lihat kategori lain</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
</div>

<!-- Kerangka "Memuat produk…" yang tampil selama pencarian dikirim -->
<template id="kerangkaMuat">
    <div role="status" aria-live="polite" class="mu t13 b7 baris g8" style="padding:0 0 10px"><?= ikon('refresh', 15, 2.2) ?> Memuat produk…</div>
    <div class="daftar-produk">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="cd kartu"><span class="kilau foto" style="width:var(--ts);height:var(--ts);border-radius:18px"></span>
                <div class="badan" style="gap:9px;padding:4px 0"><span class="kilau" style="width:70%;height:16px;border-radius:10px"></span><span class="kilau" style="width:45%;height:12px;border-radius:10px"></span><span class="kilau" style="width:55%;height:12px;border-radius:10px"></span>
                    <div class="rw" style="margin-top:auto"><span class="kilau" style="width:38%;height:18px;border-radius:10px"></span><span class="kilau" style="width:34%;height:var(--ta);border-radius:999px"></span></div></div></div>
        <?php endfor; ?>
    </div>
</template>

<?php if ($boleh && $produk): ?>
    <!-- Bar pilihan: produk yang dipilih, belum masuk keranjang -->
    <form id="formPilihan" method="post" action="<?= site_url('keranjang/tambah-banyak') ?>" data-berhasil="<?= session()->getFlashdata('ditambah') ? '1' : '0' ?>">
        <?= csrf_field() ?>
        <div id="isiPilihan"></div>
        <div class="bar-pilihan kc" id="barPilihan" hidden>
            <div class="isi1" style="position:relative">
                <div class="label"><span class="hp"><span id="nProduk">0</span> produk dipilih</span><span class="lp">Dipilih, belum masuk keranjang</span></div>
                <b class="t14" id="ringkasPilihan"></b>
            </div>
            <button type="button" class="ik hp" id="batalSemua" aria-label="Batal semua pilihan"><?= ikon('x', 17, 2.4) ?></button>
            <button type="button" class="bt d lp kc-tombol" id="batalSemuaL"><?= ikon('x', 15, 2.4) ?> Batal semua</button>
            <button type="submit" class="bt s butuh-internet" id="kirimPilihan" style="height:44px" data-getar <?= $status['bisa_pesan'] ? '' : 'disabled' ?>>
                <?= ikon('bag', 16) ?> <span class="hp">Masukkan</span><span class="lp">Masukkan ke keranjang</span>
            </button>
        </div>
    </form>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
/* Filter kategori langsung di browser */
(function () {
    var chips = [].slice.call(document.querySelectorAll('[data-kat]')).filter(function (c) { return c.tagName === 'BUTTON'; });
    var grup = [].slice.call(document.querySelectorAll('.grup-kat[data-grup]'));
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var k = chip.getAttribute('data-kat'), n = 0;
            chips.forEach(function (c) { var on = c === chip; c.classList.toggle('on', on); c.setAttribute('aria-pressed', on ? 'true' : 'false'); });
            grup.forEach(function (g) {
                var ok = k === 'semua' || g.getAttribute('data-grup') === k;
                g.hidden = !ok;
                if (ok) { n += g.querySelectorAll('.kartu[data-id]').length; }
            });
            ['jumlahTampil', 'jumlahUjung'].forEach(function (id) { var e = document.getElementById(id); if (e) { e.textContent = n; } });
        });
    });
})();

/* Pilih produk dan jumlahnya, lalu masukkan ke keranjang sekaligus.
   Pilihan disimpan di sessionStorage, jadi tidak hilang saat mencari produk lain atau harus masuk dulu. */
(function () {
    var form = document.getElementById('formPilihan');
    if (!form) { return; }
    var KUNCI = 'jaya-pilihan';
    var IK = {
        hapus: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>',
        kurang: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/></svg>',
        cek: '<svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>'
    };
    var cadangan = {};
    function baca() { try { return JSON.parse(sessionStorage.getItem(KUNCI)) || {}; } catch (e) { return cadangan; } }
    function simpan() { cadangan = pilihan; try { sessionStorage.setItem(KUNCI, JSON.stringify(pilihan)); } catch (e) {} }
    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

    var pilihan = form.dataset.berhasil === '1' ? {} : baca();
    var kotak = {};
    document.querySelectorAll('.kartu[data-id]').forEach(function (el) { if (el.querySelector('.js-pilih')) { kotak[el.dataset.id] = el; } });
    Object.keys(pilihan).forEach(function (id) {
        if (!kotak[id]) { delete pilihan[id]; return; }
        pilihan[id].n = Math.min(pilihan[id].n, Number(kotak[id].dataset.maks));
        pilihan[id].harga = Number(kotak[id].dataset.harga);
        if (pilihan[id].n < 1) { delete pilihan[id]; }
    });
    simpan();

    function atur(id, n) {
        var el = kotak[id];
        n = Math.min(Math.floor(Number(n) || 0), Number(el.dataset.maks));
        if (n < 1) { delete pilihan[id]; } else { pilihan[id] = { n: n, harga: Number(el.dataset.harga) }; }
        simpan();
        gambar();
    }

    function gambar() {
        Object.keys(kotak).forEach(function (id) {
            var el = kotak[id], p = pilihan[id];
            el.classList.toggle('dipilih', !!p);
            el.querySelectorAll('.js-biasa').forEach(function (x) { x.hidden = !!p; });
            el.querySelector('.js-pilih').hidden = !p;
            var teks = el.querySelector('.js-pilih-teks');
            teks.hidden = !p;
            if (!p) { return; }
            var maks = p.n >= Number(el.dataset.maks);
            var kotakN = el.querySelector('.js-n');
            if (document.activeElement !== kotakN) { kotakN.value = p.n; }
            el.querySelector('.js-tambah').disabled = maks;
            var kurang = el.querySelector('.js-kurang');
            kurang.className = 'js-kurang' + (p.n === 1 ? ' hapus' : '');
            kurang.innerHTML = p.n === 1 ? IK.hapus : IK.kurang;
            kurang.setAttribute('aria-label', (p.n === 1 ? 'Hapus ' : 'Kurangi ') + el.dataset.nama + (p.n === 1 ? ' dari pilihan' : ''));
            teks.className = 'meta js-pilih-teks ' + (maks ? 'merah' : 'hijau');
            teks.textContent = maks ? 'Maks. ' + p.n + ', sesuai stok · ' + rupiah(p.n * p.harga) : p.n + ' × ' + rupiah(p.harga) + ' = ' + rupiah(p.n * p.harga);
        });
        var ids = Object.keys(pilihan), barang = 0, total = 0;
        ids.forEach(function (id) { barang += pilihan[id].n; total += pilihan[id].n * pilihan[id].harga; });
        document.getElementById('barPilihan').hidden = ids.length === 0;
        document.body.classList.toggle('ada-pilihan', ids.length > 0);
        document.getElementById('nProduk').textContent = ids.length;
        var lebar = window.matchMedia('(min-width: 992px)').matches;
        document.getElementById('ringkasPilihan').textContent = (lebar ? ids.length + ' produk · ' : '') + barang + ' barang · ' + rupiah(total);
    }

    Object.keys(kotak).forEach(function (id) {
        var el = kotak[id];
        var mulai = el.querySelector('.js-mulai');
        if (mulai) { mulai.addEventListener('click', function () { atur(id, 1); el.querySelector('.js-tambah').focus(); }); }
        el.querySelector('.js-kurang').addEventListener('click', function () { atur(id, (pilihan[id] ? pilihan[id].n : 1) - 1); });
        el.querySelector('.js-tambah').addEventListener('click', function () { atur(id, (pilihan[id] ? pilihan[id].n : 0) + 1); });
        el.querySelector('.js-batal').addEventListener('click', function () { atur(id, 0); });
        // Jumlah bisa diketik langsung; lebih dari stok otomatis jadi jumlah maksimal
        var kotakN = el.querySelector('.js-n');
        kotakN.addEventListener('input', function () {
            var v = parseInt(kotakN.value, 10), maks = Number(el.dataset.maks);
            if (isNaN(v) || v < 1) { return; }
            if (v > maks) { v = maks; kotakN.value = maks; }
            atur(id, v);
        });
        kotakN.addEventListener('change', function () {
            var v = parseInt(kotakN.value, 10);
            if (kotakN.value.trim() === '' || isNaN(v)) { kotakN.value = pilihan[id] ? pilihan[id].n : 1; return; }
            atur(id, v);
            if (pilihan[id]) { kotakN.value = pilihan[id].n; }
        });
        kotakN.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); kotakN.blur(); } });
        kotakN.addEventListener('focus', function () { kotakN.select(); });
    });
    ['batalSemua', 'batalSemuaL'].forEach(function (b) {
        document.getElementById(b).addEventListener('click', function () { pilihan = {}; simpan(); gambar(); });
    });
    form.addEventListener('submit', function (e) {
        var isi = document.getElementById('isiPilihan');
        isi.innerHTML = '';
        Object.keys(pilihan).forEach(function (id) {
            var h = document.createElement('input');
            h.type = 'hidden'; h.name = 'jumlah[' + id + ']'; h.value = pilihan[id].n;
            isi.appendChild(h);
        });
        if (!isi.children.length) { e.preventDefault(); }
    });
    window.addEventListener('resize', gambar);
    gambar();
})();
</script>
<?= $this->endSection() ?>