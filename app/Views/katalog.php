<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Kotak pencarian */
    .cari-bar .input-group-text { background: #fff; color: #6B7280; }

    /* Chip filter */
    .chip {
        border: 1px solid #CFE0CF;
        background: #fff;
        color: var(--jaya-ink);
        font-weight: 600;
        font-size: .9rem;
        padding: .35rem .9rem;
        border-radius: 999px;
    }
    .chip:hover { background: var(--jaya-green-soft); }
    .chip.active { background: var(--jaya-green); border-color: var(--jaya-green); color: #fff; }
    .chip:focus-visible { outline: 3px solid rgba(21, 128, 61, .35); outline-offset: 2px; }

    /* Kartu produk */
    .produk-card { border-radius: .8rem; }
    .produk-foto {
        position: relative;
        aspect-ratio: 4 / 3;
        display: grid;
        place-items: center;
        background: var(--jaya-green-soft);
        color: #86B997;
        font-size: 3.5rem;
    }
    .produk-foto img { width: 100%; height: 100%; object-fit: cover; }
    .produk-foto.is-habis { filter: grayscale(1); opacity: .6; }

    .badge-stok {
        position: absolute; top: .6rem; left: .6rem;
        font-size: .75rem; font-weight: 700;
        padding: .3rem .6rem; border-radius: 999px;
    }
    .badge-stok.ok  { background: #DCFCE7; color: #166534; }
    .badge-stok.low { background: #FEF3C7; color: #92400E; }
    .badge-stok.out { background: #E5E7EB; color: #4B5563; }

    .produk-nama {
        min-height: 2.6em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .produk-harga { font-size: 1.2rem; font-weight: 800; color: var(--jaya-green-dark); }
    .produk-harga small { font-size: .8rem; font-weight: 500; color: #6B7280; }
    .produk-stok { font-size: .85rem; color: #6B7280; }
    .produk-stok.low { color: #B45309; font-weight: 600; }
    .produk-stok.out { color: #9CA3AF; }

    /* Pilihan jumlah sebelum masuk keranjang */
    .qty .form-control { text-align: center; font-weight: 700; -moz-appearance: textfield; }
    .qty .form-control::-webkit-outer-spin-button,
    .qty .form-control::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .qty .btn { width: 2.4rem; font-weight: 800; }
    .di-keranjang { font-size: .8rem; color: #6B7280; }

    /* Bar ringkasan keranjang di bawah layar */
    .bar-keranjang { position: fixed; left: 0; right: 0; bottom: 16px; z-index: 1030; padding: 0 16px; pointer-events: none; }
    .bar-keranjang .btn { pointer-events: auto; max-width: 720px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
    .bar-keranjang .baru { display: block; font-size: .8rem; font-weight: 600; }
    .ruang-bar { height: 90px; }
    .produk-item { scroll-margin-top: 90px; }   /* kartu tidak tertutup navbar saat kembali ke #produk-ID */
    @media (max-width: 575.98px) {
        .bar-keranjang .btn { font-size: 1rem; padding: .55rem .9rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/**
 * @var array  $produk
 * @var string $cari
 * @var array  $keranjang  isi keranjang di session: [produk_id => jumlah]
 * @var array  $ringkas    ['jumlah' => total barang, 'total' => total harga]
 */
$keranjang = $keranjang ?? [];
$ringkas   = $ringkas ?? ['jumlah' => 0, 'total' => 0];
$boleh = ! session()->get('logged_in') || session()->get('role') === 'pelanggan';
$staf  = session()->get('role') === 'admin'; // tombol kelola produk hanya untuk admin
$cari  = $cari ?? '';

// Stok dianggap "menipis" jika sisa sebanyak ini atau kurang
$batasMenipis = config('Toko')->batasStokMenipis;

// Ikon placeholder berdasarkan kata di nama produk (dipakai bila belum ada foto)
$ikon = static function (string $nama): string {
    $peta = [
        'beras'  => 'bi-basket2-fill',
        'tepung' => 'bi-basket2-fill',
        'minyak' => 'bi-droplet-fill',
        'telur'  => 'bi-egg-fill',
        'kopi'   => 'bi-cup-hot-fill',
        'susu'   => 'bi-cup-straw',
        'mie'    => 'bi-cup-hot-fill',
        'gula'   => 'bi-cookie',
    ];
    $n = strtolower($nama);
    foreach ($peta as $kata => $kelas) {
        if (str_contains($n, $kata)) {
            return $kelas;
        }
    }
    return 'bi-box-seam-fill';
};

// Chip kategori muncul otomatis jika produk punya kategori
$daftarKategori = [];
if (! empty($produk) && array_key_exists('kategori', $produk[0])) {
    $daftarKategori = array_values(array_unique(array_filter(array_column($produk, 'kategori'))));
    sort($daftarKategori);
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Daftar Produk Sembako</h1>
    <?php if ($staf): ?>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-success" href="<?= site_url('admin/kategori') ?>"><i class="bi bi-tags me-1"></i>Kelola kategori</a>
            <a class="btn btn-outline-success" href="<?= site_url('admin/produk') ?>"><i class="bi bi-box-seam me-1"></i>Kelola produk</a>
            <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>"><i class="bi bi-plus-lg me-1"></i>Tambah produk</a>
        </div>
    <?php endif; ?>
</div>

<form method="get" class="cari-bar mb-3">
    <div class="input-group input-group-lg">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="cari" value="<?= esc($cari) ?>" class="form-control" placeholder="Cari produk, misalnya beras atau minyak" aria-label="Cari produk">
        <button class="btn btn-success px-4" type="submit">Cari</button>
    </div>
</form>

<?php if ($cari !== ''): ?>
    <p class="text-muted mb-3">
        Hasil untuk <strong>“<?= esc($cari) ?>”</strong>: <?= count($produk) ?> produk.
        <a href="<?= site_url('/') ?>">Hapus pencarian</a>
    </p>
<?php endif; ?>

<?php if (! empty($produk)): ?>
    <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter produk">
        <?php if ($daftarKategori): ?>
            <button type="button" class="chip active" data-kategori-chip="all" aria-pressed="true">Semua</button>
            <?php foreach ($daftarKategori as $k): ?>
                <button type="button" class="chip" data-kategori-chip="<?= esc($k) ?>" aria-pressed="false"><?= esc($k) ?></button>
            <?php endforeach; ?>
        <?php endif; ?>
        <button type="button" class="chip" id="chipTersedia" aria-pressed="false">
            <i class="bi bi-check2-circle me-1"></i>Tersedia saja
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
                <a class="btn btn-outline-success" href="<?= site_url('/') ?>">Lihat semua produk</a>
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($produk as $p): ?>
        <?php
        $stok  = (int) $p['stok'];
        $habis = $stok < 1;
        if ($habis) {
            $badgeKelas = 'out';
            $badgeTeks  = 'Habis';
        } elseif ($stok <= $batasMenipis) {
            $badgeKelas = 'low';
            $badgeTeks  = 'Sisa ' . $stok;
        } else {
            $badgeKelas = 'ok';
            $badgeTeks  = 'Tersedia';
        }
        ?>
        <div class="col-6 col-md-4 col-lg-3 produk-item" id="produk-<?= (int) $p['id'] ?>"
             data-stok="<?= $stok ?>"
             data-kategori="<?= esc($p['kategori'] ?? '') ?>">
            <article class="card produk-card h-100 border-0 shadow-sm overflow-hidden">
                <div class="produk-foto <?= $habis ? 'is-habis' : '' ?>">
                    <?php if (! empty($p['gambar'])): ?>
                        <img src="<?= base_url('uploads/produk/' . $p['gambar']) ?>" alt="<?= esc($p['nama']) ?>" loading="lazy">
                    <?php else: ?>
                        <i class="bi <?= $ikon($p['nama']) ?>" aria-hidden="true"></i>
                    <?php endif; ?>
                    <span class="badge-stok <?= $badgeKelas ?>"><?= $badgeTeks ?></span>
                </div>

                <div class="card-body d-flex flex-column">
                    <h2 class="h6 produk-nama"><?= esc($p['nama']) ?></h2>
                    <p class="produk-harga mb-1">
                        Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?>
                        <small>/ <?= esc($p['satuan']) ?></small>
                    </p>
                    <p class="produk-stok <?= $badgeKelas ?> mb-3">
                        <i class="bi bi-box-seam me-1" aria-hidden="true"></i>Stok: <?= $stok ?> <?= esc($p['satuan']) ?>
                    </p>

                    <?php if ($staf): ?>
                        <a href="<?= site_url('admin/produk/edit/' . $p['id']) ?>" class="btn btn-outline-success btn-sm mt-auto">
                            <i class="bi bi-pencil me-1"></i>Ubah produk
                        </a>
                    <?php elseif ($habis): ?>
                        <button class="btn btn-secondary btn-sm mt-auto" disabled>Stok habis</button>
                    <?php elseif ($boleh):
                        $diKeranjang = (int) ($keranjang[$p['id']] ?? 0);
                        $sisa        = max(0, $stok - $diKeranjang); ?>
                        <?php if ($sisa < 1): ?>
                            <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-secondary btn-sm mt-auto">
                                Semua stok sudah di keranjang
                            </a>
                        <?php else: ?>
                            <form method="post" action="<?= site_url('keranjang/tambah/' . $p['id']) ?>" class="mt-auto">
                                <?= csrf_field() ?>
                                <div class="input-group input-group-sm qty mb-2">
                                    <button type="button" class="btn btn-outline-secondary" data-qty="-1"
                                            aria-label="Kurangi jumlah <?= esc($p['nama'], 'attr') ?>">&minus;</button>
                                    <input type="number" name="jumlah" class="form-control" value="1" min="1" max="<?= $sisa ?>"
                                           inputmode="numeric" aria-label="Jumlah <?= esc($p['nama'], 'attr') ?>">
                                    <button type="button" class="btn btn-outline-secondary" data-qty="1"
                                            aria-label="Tambah jumlah <?= esc($p['nama'], 'attr') ?>">+</button>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-cart-plus me-1"></i><span class="d-none d-sm-inline">Tambah ke keranjang</span><span class="d-sm-none">Tambah</span>
                                </button>
                                <?php if ($diKeranjang > 0): ?>
                                    <p class="di-keranjang text-center mt-1 mb-0">Di keranjang: <?= $diKeranjang ?> <?= esc($p['satuan']) ?></p>
                                <?php endif; ?>
                            </form>
                        <?php endif; ?>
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

<?php if ($ringkas['jumlah'] > 0 && session()->get('role') === 'pelanggan'): ?>
    <div class="ruang-bar" aria-hidden="true"></div>
    <div class="bar-keranjang">
        <a href="<?= site_url('keranjang') ?>" class="btn btn-success btn-lg" role="status">
            <span>
                <?php if (session()->getFlashdata('ditambah')): ?>
                    <span class="baru"><i class="bi bi-check-circle-fill me-1"></i><?= esc(session()->getFlashdata('ditambah')) ?></span>
                <?php endif; ?>
                <span class="text-nowrap"><?= (int) $ringkas['jumlah'] ?> barang · Rp <?= number_format((float) $ringkas['total'], 0, ',', '.') ?></span>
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

    // Tombol - dan + untuk memilih jumlah, dijaga antara 1 dan sisa stok
    (function () {
        function batasi(input) {
            var min = Number(input.min) || 1;
            var max = Number(input.max) || min;
            var n   = Math.round(Number(input.value) || min);
            input.value = Math.min(max, Math.max(min, n));
        }
        document.querySelectorAll('.qty').forEach(function (grup) {
            var input = grup.querySelector('input');
            grup.querySelectorAll('[data-qty]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    input.value = (Number(input.value) || 0) + Number(btn.dataset.qty);
                    batasi(input);
                });
            });
            input.addEventListener('change', function () { batasi(input); });
        });
    })();
</script>
<?= $this->endSection() ?>