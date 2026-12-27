<?php
/**
 * @var array|null $produk
 * @var array      $kategori
 * @var string     $judul
 */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$edit   = $produk !== null;
$action = $edit ? site_url('admin/produk/edit/' . $produk['id']) : site_url('admin/produk/tambah');
// esc() supaya tanda kutip atau <script> di data produk tidak merusak halaman
$nilai  = static fn (string $k, $default = '') => esc(old($k, $produk[$k] ?? $default, false));
$kategoriDipilih = (string) old('kategori_id', $produk['kategori_id'] ?? '');
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= esc($judul) ?></h1>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/produk') ?>"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body p-4">
        <form method="post" action="<?= $action ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold" for="kode">Kode</label>
                    <input type="text" id="kode" name="kode" value="<?= $nilai('kode') ?>" class="form-control" maxlength="20" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold" for="nama">Nama produk</label>
                    <input type="text" id="nama" name="nama" value="<?= $nilai('nama') ?>" class="form-control" maxlength="100" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" class="form-select">
                        <option value="">Tanpa kategori</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $kategoriDipilih === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Belum ada yang cocok? <a href="<?= site_url('admin/kategori') ?>">Tambah kategori</a>.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="satuan">Satuan</label>
                    <input type="text" id="satuan" name="satuan" value="<?= $nilai('satuan') ?>" class="form-control" maxlength="20" placeholder="kg, pcs, bungkus" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="<?= $nilai('harga') ?>" class="form-control" min="1" step="any" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" value="<?= $nilai('stok', 0) ?>" class="form-control" min="0" step="1" required>
                    <?php if ($edit): ?>
                        <div class="form-text">Untuk menambah stok dengan cepat, pakai kolom “Tambah stok” di daftar produk.</div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold" for="gambar">Foto produk</label>
                    <?php if ($edit && ! empty($produk['gambar'])): ?>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="<?= base_url('uploads/produk/' . $produk['gambar']) ?>" alt="Foto <?= esc($produk['nama']) ?>"
                                 style="width:96px;height:96px;object-fit:cover;border-radius:.6rem">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus_gambar">
                                <label class="form-check-label" for="hapus_gambar">Hapus foto ini</label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">
                        <?= $edit && ! empty($produk['gambar']) ? 'Pilih file baru untuk mengganti foto. ' : '' ?>Format JPG, PNG, atau WebP, maksimal 2 MB. Foto persegi (1:1) paling rapi.
                    </div>
                    <img id="pratinjau" alt="Pratinjau foto baru" class="d-none mt-2"
                         style="width:96px;height:96px;object-fit:cover;border-radius:.6rem">
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-success px-4" type="submit"><?= $edit ? 'Simpan perubahan' : 'Simpan produk' ?></button>
                <a class="btn btn-outline-secondary" href="<?= site_url('admin/produk') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Pratinjau foto yang baru dipilih
    (function () {
        var input = document.getElementById('gambar');
        var img   = document.getElementById('pratinjau');
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) { img.classList.add('d-none'); return; }
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        });
    })();
</script>
<?= $this->endSection() ?>