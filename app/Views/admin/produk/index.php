<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
/**
 * Kelola Produk untuk admin (Admin\Produk::index).
 * Data: $produk (dengan nama kategori).
 * Laptop: tabel. HP: kartu per produk. Filter "Perlu restok" dan pencarian berjalan di browser.
 */
helper('produk');
$rp    = static fn ($n): string => 'Rp ' . number_format((float) $n, 0, ',', '.');
$batas = (int) config('Toko')->batasStokMenipis;
$perluRestok = count(array_filter($produk, static fn ($p) => (int) $p['stok'] <= $batas));

// Label stok: [kelas pil, tulisan untuk tabel, tulisan untuk HP]
$labelStok = static function (int $stok, string $satuan) use ($batas): array {
    if ($stok < 1) {
        return ['pil-habis', 'Habis', 'Habis'];
    }
    if ($stok <= $batas) {
        return ['pil-sisa', $stok . ' · menipis', 'Sisa ' . $stok];
    }
    return ['', '', ''];
};
?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div>
        <h1 class="judul-hal">Kelola Produk</h1>
        <p class="sub-hal"><?= count($produk) ?> produk · <?= $perluRestok ?> perlu restok</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary d-none d-md-inline-block" href="<?= site_url('admin/kategori') ?>"><i class="bi bi-tag me-1"></i>Kelola kategori</a>
        <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>"><i class="bi bi-plus-lg me-1"></i>Tambah<span class="d-none d-md-inline"> produk</span></a>
    </div>
</div>

<?php if (empty($produk)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <h2 class="h5 mt-3">Belum ada produk</h2>
            <p class="text-muted mb-3">Tambahkan produk pertama supaya tampil di katalog.</p>
            <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>">Tambah produk</a>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <div class="cari cari-hal d-none d-md-flex">
            <div class="cari-isi">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" class="form-control" id="cariProduk" placeholder="Cari produk" aria-label="Cari produk">
            </div>
        </div>
        <div class="chip-baris" role="group" aria-label="Saring produk">
            <button type="button" class="chip active" data-saring="semua" aria-pressed="true">Semua</button>
            <button type="button" class="chip" data-saring="restok" aria-pressed="false">Perlu restok</button>
        </div>
    </div>

    <!-- Laptop: tabel -->
    <div class="table-responsive d-none d-md-block">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col">Foto</th>
                    <th scope="col">Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Tambah stok</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produk as $p): $stok = (int) $p['stok']; $label = $labelStok($stok, $p['satuan']); ?>
                <tr class="baris-produk" data-nama="<?= esc(strtolower($p['nama'] . ' ' . $p['kode']), 'attr') ?>" data-restok="<?= $stok <= $batas ? '1' : '0' ?>">
                    <td><span class="tile foto-mini <?= $stok < 1 ? 'habis' : produk_warna((int) $p['id']) ?>"><?= produk_gambar($p) ?></span></td>
                    <td>
                        <div class="fw-bold"><?= esc($p['nama']) ?></div>
                        <div class="small text-muted">per <?= esc($p['satuan']) ?> · <?= esc($p['kode']) ?></div>
                    </td>
                    <td><?= ! empty($p['kategori']) ? esc($p['kategori']) : '<span class="text-muted">Tanpa kategori</span>' ?></td>
                    <td class="text-nowrap"><?= $rp($p['harga']) ?></td>
                    <td class="text-nowrap">
                        <?php if ($label[0]): ?>
                            <span class="pil <?= $label[0] ?>"><?= esc($label[1]) ?></span>
                        <?php else: ?>
                            <strong><?= $stok ?></strong> <span class="text-muted small"><?= esc($p['satuan']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="post" action="<?= site_url('admin/produk/stok/' . $p['id']) ?>" class="form-stok">
                            <?= csrf_field() ?>
                            <input type="number" name="jumlah" min="1" max="100000" class="form-control"
                                   placeholder="0" required aria-label="Jumlah stok yang ditambahkan untuk <?= esc($p['nama'], 'attr') ?>">
                            <button class="btn btn-sm btn-outline-secondary text-nowrap" type="submit"><i class="bi bi-plus-lg me-1"></i>Stok</button>
                        </form>
                    </td>
                    <td class="text-nowrap">
                        <div class="tabel-aksi">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/produk/edit/' . $p['id']) ?>"><i class="bi bi-pencil me-1"></i>Ubah</a>
                            <form method="post" action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>"
                                  onsubmit="return confirm('Hapus produk <?= esc($p['nama'], 'js') ?>? Tindakan ini tidak bisa dibatalkan.')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-hapus" type="submit"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- HP: kartu -->
    <div class="d-flex flex-column gap-3 d-md-none">
        <?php foreach ($produk as $p): $stok = (int) $p['stok']; $label = $labelStok($stok, $p['satuan']); ?>
            <article class="card baris-produk" data-nama="<?= esc(strtolower($p['nama'] . ' ' . $p['kode']), 'attr') ?>" data-restok="<?= $stok <= $batas ? '1' : '0' ?>">
                <div class="card-body p-3">
                    <div class="d-flex gap-3 mb-3">
                        <span class="tile foto-mini besar <?= $stok < 1 ? 'habis' : produk_warna((int) $p['id']) ?>"><?= produk_gambar($p) ?></span>
                        <div class="min-w-0">
                            <div class="fw-bold"><?= esc($p['nama']) ?></div>
                            <div class="small text-muted"><?= esc($p['kategori'] ?? 'Tanpa kategori') ?> · <?= $rp($p['harga']) ?></div>
                            <div class="small mt-1">
                                <?php if ($label[0]): ?>
                                    <span class="pil <?= $label[0] ?>"><?= esc($label[2]) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Stok</span> <strong><?= $stok ?></strong> <span class="text-muted"><?= esc($p['satuan']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="<?= site_url('admin/produk/stok/' . $p['id']) ?>" class="d-flex gap-2 mb-2">
                        <?= csrf_field() ?>
                        <input type="number" name="jumlah" min="1" max="100000" class="form-control" style="border-radius: 999px"
                               placeholder="Jumlah stok masuk" required aria-label="Jumlah stok yang ditambahkan untuk <?= esc($p['nama'], 'attr') ?>">
                        <button class="btn btn-outline-secondary text-nowrap" type="submit"><i class="bi bi-plus-lg me-1"></i>Stok</button>
                    </form>
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-secondary flex-fill" href="<?= site_url('admin/produk/edit/' . $p['id']) ?>"><i class="bi bi-pencil me-1"></i>Ubah</a>
                        <form method="post" action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>" class="flex-fill d-grid"
                              onsubmit="return confirm('Hapus produk <?= esc($p['nama'], 'js') ?>? Tindakan ini tidak bisa dibatalkan.')">
                            <?= csrf_field() ?>
                            <button class="btn btn-hapus" type="submit"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="card d-none mt-3" id="kosongSaring">
        <div class="card-body text-center py-4">
            <p class="mb-0 text-muted">Tidak ada produk yang cocok.</p>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Saring "Perlu restok" dan cari nama produk, langsung di browser
    (function () {
        var baris  = [].slice.call(document.querySelectorAll('.baris-produk'));
        var chips  = [].slice.call(document.querySelectorAll('[data-saring]'));
        var cari   = document.getElementById('cariProduk');
        var kosong = document.getElementById('kosongSaring');
        var saring = 'semua';

        function terapkan() {
            var kata = cari ? cari.value.trim().toLowerCase() : '';
            var ada = 0;
            baris.forEach(function (el) {
                var ok = (saring === 'semua' || el.dataset.restok === '1') && (!kata || el.dataset.nama.indexOf(kata) >= 0);
                el.classList.toggle('d-none', !ok);
                if (ok) { ada++; }
            });
            if (kosong) { kosong.classList.toggle('d-none', ada > 0); }
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                saring = chip.dataset.saring;
                chips.forEach(function (c) {
                    c.classList.toggle('active', c === chip);
                    c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
                });
                terapkan();
            });
        });
        if (cari) { cari.addEventListener('input', terapkan); }
    })();
</script>
<?= $this->endSection() ?>