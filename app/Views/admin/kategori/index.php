<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Kelola Kategori</h1>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/produk') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke produk</a>
</div>

<form method="post" action="<?= site_url('admin/kategori/tambah') ?>" class="mb-4">
    <?= csrf_field() ?>
    <label class="form-label fw-semibold" for="namaBaru">Kategori baru</label>
    <div class="input-group" style="max-width:480px">
        <input type="text" id="namaBaru" name="nama" value="<?= old('nama') ?>" class="form-control"
               maxlength="50" placeholder="Misalnya Beras, Minyak, Minuman" required>
        <button class="btn btn-success" type="submit"><i class="bi bi-plus-lg me-1"></i>Tambah kategori</button>
    </div>
</form>

<?php if (empty($kategori)): ?>
    <div class="text-center py-5">
        <i class="bi bi-tags fs-1 text-muted"></i>
        <h2 class="h5 mt-3">Belum ada kategori</h2>
        <p class="text-muted mb-0">Tambahkan kategori di atas. Setelah itu pelanggan bisa menyaring katalog berdasarkan kategori.</p>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Nama kategori</th>
                        <th scope="col" class="text-center">Jumlah produk</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($kategori as $k): ?>
                    <tr>
                        <td>
                            <form method="post" action="<?= site_url('admin/kategori/ubah/' . $k['id']) ?>" class="d-flex gap-2" style="max-width:360px">
                                <?= csrf_field() ?>
                                <input type="text" name="nama" value="<?= esc($k['nama']) ?>" class="form-control form-control-sm"
                                       maxlength="50" required aria-label="Nama kategori <?= esc($k['nama']) ?>">
                                <button class="btn btn-sm btn-outline-success" type="submit">Simpan</button>
                            </form>
                        </td>
                        <td class="text-center"><?= (int) $k['jumlah'] ?></td>
                        <td class="text-end">
                            <form method="post" action="<?= site_url('admin/kategori/hapus/' . $k['id']) ?>" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori <?= esc($k['nama'], 'js') ?>? Produk di dalamnya tidak ikut terhapus, hanya menjadi tanpa kategori.')">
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