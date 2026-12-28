<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array  $produk
 * @var string $cari
 * @var array  $keranjang  isi keranjang di session: [produk_id => jumlah]
 * @var array  $ringkas    ['jumlah' => total barang, 'total' => total harga]
 */
helper('produk');
$keranjang = $keranjang ?? [];
$ringkas   = $ringkas ?? ['jumlah' => 0, 'total' => 0];
$login = (bool) session()->get('logged_in');
$boleh = ! $login || session()->get('role') === 'pelanggan';
$staf  = session()->get('role') === 'admin'; // tombol kelola produk hanya untuk admin
$cari  = $cari ?? '';
$rp    = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');

// Stok dianggap "menipis" jika sisa sebanyak ini atau kurang
$batasMenipis = config('Toko')->batasStokMenipis;

// Chip kategori muncul otomatis jika produk punya kategori
$daftarKategori = [];
if (! empty($produk) && array_key_exists('kategori', $produk[0])) {
    $daftarKategori = array_values(array_unique(array_filter(array_column($produk, 'kategori'))));
    sort($daftarKategori);
}
?>

<?php if (! $login): ?>
    <div class="banner-tamu mb-3">
        <h1 class="judul-hal mb-1">Daftar Produk Sembako</h1>
        <p class="mb-3">Masuk dulu untuk memesan. Lihat harga dan stok tetap bisa.</p>
        <a class="btn btn-gelap btn-sm" href="<?= site_url('login') ?>">Masuk atau daftar</a>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="judul-hal">Daftar Produk Sembako</h1>
        <?php if ($staf): ?>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="<?= site_url('admin/produk') ?>"><i class="bi bi-box-seam me-1"></i>Kelola produk</a>
                <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>"><i class="bi bi-plus-lg me-1"></i>Tambah produk</a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<form method="get" class="cari mb-3" role="search">
    <div class="cari-isi">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" name="cari" value="<?= esc($cari) ?>" class="form-control" placeholder="Cari beras, minyak, kopi…" aria-label="Cari produk">
    </div>
    <button class="btn btn-success" type="submit">Cari</button>
</form>

<?php if ($cari !== ''): ?>
    <p class="text-muted mb-3">
        Hasil untuk <strong>“<?= esc($cari) ?>”</strong>: <?= count($produk) ?> produk.
        <a href="<?= site_url('/') ?>">Hapus pencarian</a>
    </p>
<?php endif; ?>

<?php if (! empty($produk)): ?>
    <div class="chip-baris mb-3" role="group" aria-label="Filter produk">
        <?php if ($daftarKategori): ?>
            <button type="button" class="chip active" data-kategori-chip="all" aria-pressed="true">Semua</button>
            <?php foreach ($daftarKategori as $k): ?>
                <button type="button" class="chip" data-kategori-chip="<?= esc($k) ?>" aria-pressed="false"><?= esc($k) ?></button>
            <?php endforeach; ?>
        <?php endif; ?>
        <button type="button" class="chip" id="chipTersedia" aria-pressed="false">
            <i class="bi bi-check2"></i><span>Tersedia<span class="d-none d-sm-inline"> saja</span></span>
        </button>
    </div>
<?php endif; ?>

<div class="row g-3">
    <?php if (empty($produk)): ?>
        <div class="col-12">
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h2 class="h5 mt-3">Produk tidak ditemukan</h2>
                <p class="text-muted mb-3">Coba kata kunci lain, misalnya nama yang lebih singkat.</p>
                <a class="btn btn-outline-secondary" href="<?= site_url('/') ?>">Lihat semua produk</a>
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($produk as $p): ?>
        <?php
        $id    = (int) $p['id'];
        $stok  = (int) $p['stok'];
        $habis = $stok < 1;
        $sisa  = ! $habis && $stok <= $batasMenipis;
        $pil   = $habis ? ['pil-habis', 'Habis'] : ($sisa ? ['pil-sisa', 'Sisa ' . $stok] : ['pil-ada', 'Tersedia']);
        $diKeranjang = (int) ($keranjang[$id] ?? 0);
        $bisaTambah  = max(0, $stok - $diKeranjang);
        $tandaKeranjang = $diKeranjang > 0
            ? '<span class="pil pil-ok"><i class="bi bi-check-lg"></i>' . $diKeranjang . ' di keranjang</span>'
            : '';
        ?>
        <div class="col-12 col-md-4 col-lg-3 produk-item" id="produk-<?= $id ?>"
             data-stok="<?= $stok ?>" data-kategori="<?= esc($p['kategori'] ?? '') ?>">
            <article class="card produk-card h-100 d-flex flex-column">
                <div class="produk-atas">
                    <div class="produk-foto tile <?= $habis ? 'habis' : produk_warna($id) ?>">
                        <?= produk_gambar($p) ?>
                        <span class="pil <?= $pil[0] ?> d-none d-md-inline-flex"><?= $pil[1] ?></span>
                    </div>
                    <div class="produk-info">
                        <h2 class="produk-nama"><?= esc($p['nama']) ?></h2>
                        <p class="produk-harga"><?= $rp($p['harga']) ?> <small>/ <?= esc($p['satuan']) ?></small></p>
                        <p class="produk-stok <?= $sisa ? 'sisa' : '' ?>">
                            <span class="pil <?= $pil[0] ?> d-md-none"><?= $pil[1] ?></span>
                            <span>Stok<span class="d-none d-md-inline">:</span> <?= $stok ?> <?= esc($p['satuan']) ?></span>
                        </p>
                    </div>
                </div>

                <div class="produk-aksi">
                    <?php if ($staf): ?>
                        <a href="<?= site_url('admin/produk/edit/' . $id) ?>" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-pencil me-1"></i>Ubah produk
                        </a>
                    <?php elseif ($habis): ?>
                        <button class="btn btn-sm w-100" disabled>Stok habis</button>
                    <?php elseif ($boleh && $bisaTambah < 1): ?>
                        <div class="baris-keranjang">
                            <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-secondary btn-sm btn-utama" data-penuh="<?= $id ?>">Stok sudah di keranjang</a>
                            <div class="mt-md-2"><?= $tandaKeranjang ?></div>
                        </div>
                    <?php elseif ($boleh): ?>
                        <div class="pilih" data-id="<?= $id ?>" data-max="<?= $bisaTambah ?>" data-harga="<?= (float) $p['harga'] ?>">
                            <div class="baris-keranjang js-mulai-wadah">
                                <button type="button" class="btn btn-sm btn-utama js-mulai <?= $diKeranjang > 0 ? 'btn-outline-secondary' : 'btn-success' ?>">
                                    <i class="bi bi-plus-lg me-1"></i><?= $diKeranjang > 0 ? 'Tambah lagi' : 'Tambah' ?>
                                </button>
                                <?php if ($tandaKeranjang): ?><div class="mt-md-2"><?= $tandaKeranjang ?></div><?php endif; ?>
                            </div>
                            <div class="js-atur d-none">
                                <div class="atur-baris">
                                    <div class="stepper">
                                        <button type="button" class="stepper-btn js-kurang" aria-label="Kurangi jumlah <?= esc($p['nama'], 'attr') ?>"><i class="bi bi-dash-lg"></i></button>
                                        <input type="number" class="stepper-input js-jumlah" value="1" min="0" max="<?= $bisaTambah ?>"
                                               inputmode="numeric" aria-label="Jumlah <?= esc($p['nama'], 'attr') ?>">
                                        <button type="button" class="stepper-btn js-tambah" aria-label="Tambah jumlah <?= esc($p['nama'], 'attr') ?>"><i class="bi bi-plus-lg"></i></button>
                                    </div>
                                    <div class="atur-info">
                                        <span class="atur-label d-md-none">Subtotal</span>
                                        <span class="subtotal js-subtotal"></span>
                                    </div>
                                    <button type="button" class="btn btn-batal js-batal text-nowrap" aria-label="Batal pilih <?= esc($p['nama'], 'attr') ?>">
                                        <i class="bi bi-x-lg me-1"></i>Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    <?php endforeach; ?>

    <div class="col-12 d-none" id="kosongFilter">
        <div class="text-center py-5">
            <i class="bi bi-funnel fs-1 text-muted"></i>
            <h2 class="h5 mt-3">Tidak ada produk untuk filter ini</h2>
            <p class="text-muted mb-0">Pilih “Semua” atau matikan filter “Tersedia saja”.</p>
        </div>
    </div>
</div>

<?php if ($boleh): ?>
    <!-- Form tersembunyi: isinya (jumlah[id_produk]) diisi oleh script saat tombol "Masukkan ke keranjang" ditekan -->
    <form id="formPilihan" method="post" action="<?= site_url('keranjang/tambah-banyak') ?>"
          data-berhasil="<?= session()->getFlashdata('ditambah') ? '1' : '0' ?>">
        <?= csrf_field() ?>
        <div id="isiPilihan"></div>
    </form>

    <div class="ruang-bar" id="ruangBar" aria-hidden="true" <?= $ringkas['jumlah'] > 0 ? '' : 'hidden' ?>></div>

    <div class="bar-keranjang" id="barPilihan" hidden>
        <div class="bar-pilihan" role="status">
            <div>
                <span class="label">Dipilih, belum masuk keranjang</span>
                <strong id="ringkasPilihan"></strong>
            </div>
            <div class="tombol d-flex gap-2">
                <button type="button" class="btn btn-outline-danger" id="batalSemua">
                    <i class="bi bi-x-lg me-1"></i>Batal<span class="d-none d-sm-inline"> semua</span>
                </button>
                <button type="submit" form="formPilihan" class="btn btn-success" id="kirimPilihan">
                    <i class="bi bi-bag me-1"></i><span class="d-none d-sm-inline">Masukkan ke keranjang</span><span class="d-sm-none">Masukkan</span>
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($ringkas['jumlah'] > 0 && session()->get('role') === 'pelanggan'): ?>
    <div class="bar-keranjang" id="barKeranjang">
        <a href="<?= site_url('keranjang') ?>" class="btn btn-success btn-lg" role="status">
            <span>
                <?php if (session()->getFlashdata('ditambah')): ?>
                    <span class="baru"><i class="bi bi-check-circle-fill me-1"></i><?= esc(session()->getFlashdata('ditambah')) ?></span>
                <?php endif; ?>
                <span class="text-nowrap"><?= (int) $ringkas['jumlah'] ?> barang · <?= $rp($ringkas['total']) ?></span>
            </span>
            <span class="text-nowrap"><span class="d-none d-sm-inline">Lihat </span>keranjang <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Filter kategori dan stok di sisi browser
    (function () {
        var items   = [].slice.call(document.querySelectorAll('.produk-item'));
        var chips   = [].slice.call(document.querySelectorAll('[data-kategori-chip]'));
        var tombolT = document.getElementById('chipTersedia');
        var kosong  = document.getElementById('kosongFilter');
        var kategori = 'all';
        var tersedia = false;

        function terapkan() {
            var tampil = 0;
            items.forEach(function (el) {
                var cocokKategori = kategori === 'all' || el.dataset.kategori === kategori;
                var cocokStok     = !tersedia || Number(el.dataset.stok) > 0;
                var ok = cocokKategori && cocokStok;
                el.classList.toggle('d-none', !ok);
                if (ok) { tampil++; }
            });
            if (kosong) { kosong.classList.toggle('d-none', tampil > 0 || items.length === 0); }
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                kategori = chip.dataset.kategoriChip;
                chips.forEach(function (c) {
                    var aktif = c === chip;
                    c.classList.toggle('active', aktif);
                    c.setAttribute('aria-pressed', aktif ? 'true' : 'false');
                });
                terapkan();
            });
        });

        if (tombolT) {
            tombolT.addEventListener('click', function () {
                tersedia = !tersedia;
                tombolT.classList.toggle('active', tersedia);
                tombolT.setAttribute('aria-pressed', tersedia ? 'true' : 'false');
                terapkan();
            });
        }
    })();

    // Pilih produk dan jumlahnya dulu, lalu masukkan ke keranjang sekaligus.
    // Pilihan disimpan di sessionStorage, jadi tidak hilang saat mencari produk lain atau harus login dulu.
    (function () {
        var form = document.getElementById('formPilihan');
        if (!form) { return; }

        var KUNCI = 'jaya-pilihan';
        var cadangan = {};
        function baca() {
            try { return JSON.parse(sessionStorage.getItem(KUNCI)) || {}; } catch (e) { return cadangan; }
        }
        function simpan() {
            cadangan = pilihan;
            try { sessionStorage.setItem(KUNCI, JSON.stringify(pilihan)); } catch (e) {}
        }

        var pilihan = baca();                     // { id_produk: { n: jumlah, harga: harga } }
        if (form.dataset.berhasil === '1') {      // baru saja berhasil masuk keranjang
            pilihan = {};
        }

        var kotak = {};
        document.querySelectorAll('.pilih').forEach(function (el) { kotak[el.dataset.id] = el; });
        // Produk yang sekarang tidak bisa ditambah lagi dibuang dari pilihan
        document.querySelectorAll('[data-penuh]').forEach(function (el) { delete pilihan[el.dataset.penuh]; });
        // Sesuaikan pilihan lama dengan stok dan harga terbaru di halaman ini
        Object.keys(pilihan).forEach(function (id) {
            if (kotak[id]) {
                pilihan[id].n = Math.min(pilihan[id].n, Number(kotak[id].dataset.max));
                pilihan[id].harga = Number(kotak[id].dataset.harga);
            }
        });
        simpan();

        function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

        function atur(id, n) {
            var el = kotak[id];
            n = Math.floor(Number(n) || 0);
            if (el) { n = Math.min(n, Number(el.dataset.max)); }
            if (n < 1) {
                delete pilihan[id];
            } else {
                pilihan[id] = { n: n, harga: el ? Number(el.dataset.harga) : pilihan[id].harga };
            }
            simpan();
            gambar();
        }

        function gambar() {
            Object.keys(kotak).forEach(function (id) {
                var el = kotak[id];
                var p  = pilihan[id];
                el.querySelector('.js-mulai-wadah').classList.toggle('d-none', !!p);
                el.querySelector('.js-atur').classList.toggle('d-none', !p);
                el.closest('.produk-card').classList.toggle('dipilih', !!p);
                if (p) {
                    el.querySelector('.js-jumlah').value = p.n;
                    var maks = p.n >= Number(el.dataset.max);
                    var sub  = el.querySelector('.js-subtotal');
                    el.querySelector('.js-tambah').disabled = maks;
                    sub.textContent = maks ? 'Maks. ' + el.dataset.max + ', sesuai stok' : rupiah(p.n * p.harga);
                    sub.classList.toggle('maks', maks);
                    el.classList.toggle('di-maks', maks);
                }
            });

            var ids    = Object.keys(pilihan);
            var barang = 0, total = 0;
            ids.forEach(function (id) { barang += pilihan[id].n; total += pilihan[id].n * pilihan[id].harga; });

            var barP = document.getElementById('barPilihan');
            var barK = document.getElementById('barKeranjang');
            barP.hidden = ids.length === 0;
            if (barK) { barK.hidden = ids.length > 0; }
            document.getElementById('ruangBar').hidden = ids.length === 0 && !barK;
            document.getElementById('ringkasPilihan').textContent =
                ids.length + ' produk · ' + barang + ' barang · ' + rupiah(total);
        }

        Object.keys(kotak).forEach(function (id) {
            var el    = kotak[id];
            var input = el.querySelector('.js-jumlah');
            el.querySelector('.js-mulai').addEventListener('click', function () { atur(id, 1); input.focus(); });
            el.querySelector('.js-kurang').addEventListener('click', function () { atur(id, (pilihan[id] ? pilihan[id].n : 1) - 1); });
            el.querySelector('.js-tambah').addEventListener('click', function () { atur(id, (pilihan[id] ? pilihan[id].n : 0) + 1); });
            el.querySelector('.js-batal').addEventListener('click', function () { atur(id, 0); });
            input.addEventListener('change', function () { atur(id, input.value); });
        });

        document.getElementById('batalSemua').addEventListener('click', function () {
            pilihan = {};
            simpan();
            gambar();
        });

        form.addEventListener('submit', function (e) {
            var isi = document.getElementById('isiPilihan');
            isi.innerHTML = '';
            Object.keys(pilihan).forEach(function (id) {
                var h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'jumlah[' + id + ']';
                h.value = pilihan[id].n;
                isi.appendChild(h);
            });
            if (!isi.children.length) { e.preventDefault(); return; }
            document.getElementById('kirimPilihan').disabled = true;   // cegah terkirim dua kali
        });

        gambar();
    })();
</script>
<?= $this->endSection() ?>