<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .foto-mini {
        width: 52px; height: 52px; border-radius: .5rem;
        object-fit: cover; background: var(--jaya-green-soft);
    }
    .foto-kosong {
        width: 52px; height: 52px; border-radius: .5rem;
        display: grid; place-items: center;
        background: var(--jaya-green-soft); color: #86B997; font-size: 1.4rem;
    }
    .form-stok { width: 150px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Kelola Produk</h1>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-success" href="<?= site_url('admin/kategori') ?>"><i class="bi bi-tags me-1"></i>Kelola kategori</a>
        <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>"><i class="bi bi-plus-lg me-1"></i>Tambah produk</a>
    </div>
</div>

<?php if (empty($produk)): ?>
    <div class="text-center py-5">
        <i class="bi bi-box-seam fs-1 text-muted"></i>
        <h2 class="h5 mt-3">Belum ada produk</h2>
        <p class="text-muted mb-3">Tambahkan produk pertama supaya tampil di katalog.</p>
        <a class="btn btn-success" href="<?= site_url('admin/produk/tambah') ?>">Tambah produk</a>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Foto</th>
                        <th scope="col">Produk</th>
                        <th scope="col">Kategori</th>
                        <th scope="col" class="text-end">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Tambah stok</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($produk as $p): ?>
                    <?php
                    $stok = (int) $p['stok'];
                    if ($stok < 1) {
                        $kelasStok = 'text-bg-secondary';
                    } elseif ($stok <= 5) {
                        $kelasStok = 'text-bg-warning';
                    } else {
                        $kelasStok = 'text-bg-success';
                    }
                    ?>
                    <tr>
                        <td>
                            <?php if (! empty($p['gambar'])): ?>
                                <img class="foto-mini" src="<?= base_url('uploads/produk/' . $p['gambar']) ?>" alt="<?= esc($p['nama']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="foto-kosong" aria-hidden="true"><i class="bi bi-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($p['nama']) ?></div>
                            <div class="small text-muted"><?= esc($p['kode']) ?></div>
                        </td>
                        <td><?= ! empty($p['kategori']) ? esc($p['kategori']) : '<span class="text-muted">Tanpa kategori</span>' ?></td>
                        <td class="text-end text-nowrap">
                            Rp <?= number_format((float) $p['harga'], 0, ',', '.') ?>
                            <div class="small text-muted">/ <?= esc($p['satuan']) ?></div>
                        </td>
                        <td><span class="badge <?= $kelasStok ?>"><?= $stok ?></span></td>
                        <td>
                            <form method="post" action="<?= site_url('admin/produk/stok/' . $p['id']) ?>" class="d-flex gap-1 form-stok">
                                <?= csrf_field() ?>
                                <input type="number" name="jumlah" min="1" max="100000" class="form-control form-control-sm"
                                       placeholder="Jumlah" required aria-label="Jumlah stok yang ditambahkan untuk <?= esc($p['nama']) ?>">
                                <button class="btn btn-sm btn-outline-success" type="submit" title="Tambah stok" aria-label="Tambah stok <?= esc($p['nama']) ?>">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/produk/edit/' . $p['id']) ?>">
                                <i class="bi bi-pencil me-1"></i>Ubah
                            </a>
                            <form method="post" action="<?= site_url('admin/produk/hapus/' . $p['id']) ?>" class="d-inline"
                                  onsubmit="return confirm('Hapus produk <?= esc($p['nama'], 'js') ?>? Tindakan ini tidak bisa dibatalkan.')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>