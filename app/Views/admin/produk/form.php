<?php
/**
 * Tambah / ubah produk (admin).
 * @var array|null $produk
 * @var array      $kategori
 */
$ubah = $produk !== null;
$p    = $produk ?? ['nama' => old('nama') ?? '', 'gambar' => null];
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => $ubah ? 'Ubah produk' : 'Tambah produk', 'kiri' => 'back', 'kembali' => site_url('admin/produk'), 'kanan' => 'kosong', 'tab' => 'Produk', 'menu' => 'Produk', 'tanpaTab' => true, 'errorSendiri' => true]);
$nilai = static fn (string $k) => old($k) ?? ($produk[$k] ?? '');
$umum  = array_filter((array) session()->getFlashdata('errors'), 'is_int', ARRAY_FILTER_USE_KEY);
$fotoGalat = galat('gambar');
?>
<?= $this->section('content') ?>
<a class="kembali-l lp" href="<?= site_url('admin/produk') ?>"><?= ikon('back', 14) ?> Kelola produk</a>
<h1 class="t32 lp" style="margin:8px 0 20px"><?= $ubah ? 'Ubah produk' : 'Tambah produk' ?></h1>
<?php if ($umum): ?><div class="kotak-peringatan" role="alert" style="margin-bottom:14px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($umum as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" action="<?= site_url($ubah ? 'admin/produk/edit/' . $produk['id'] : 'admin/produk/tambah') ?>" class="dua-kolom k320" novalidate>
    <?= csrf_field() ?>
    <div class="cd form-produk">
        <?= isian(['nama' => 'kode', 'label' => 'Kode', 'nilai' => $nilai('kode'), 'ph' => 'Misalnya BRS-5', 'wajib' => true, 'attr' => ' autocapitalize="characters"']) ?>
        <?= isian(['nama' => 'nama', 'label' => 'Nama produk', 'nilai' => $nilai('nama'), 'ph' => 'Misalnya Beras 5 kg', 'wajib' => true]) ?>
        <div>
            <label class="lb" for="f-kategori_id">Kategori</label>
            <select id="f-kategori_id" name="kategori_id" class="in">
                <option value="">Tanpa kategori</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= (string) $nilai('kategori_id') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="petunjuk">Belum ada yang cocok? <a href="<?= site_url('admin/kategori') ?>">Tambah kategori</a></div>
        </div>
        <?= isian(['nama' => 'satuan', 'label' => 'Satuan', 'nilai' => $nilai('satuan'), 'ph' => 'kg, pcs, karung', 'wajib' => true]) ?>
        <?= isian(['nama' => 'harga', 'label' => 'Harga (Rp)', 'tipe' => 'number', 'nilai' => $nilai('harga') !== '' ? (string) (int) $nilai('harga') : '', 'wajib' => true, 'attr' => ' min="1" inputmode="numeric"']) ?>
        <?= isian(['nama' => 'stok', 'label' => 'Stok', 'tipe' => 'number', 'nilai' => $nilai('stok'), 'wajib' => true, 'attr' => ' min="0" inputmode="numeric"', 'petunjuk' => $ubah ? 'Untuk menambah stok cepat, pakai kolom Tambah stok di daftar produk.' : 'Jumlah stok yang ada sekarang.']) ?>
        <?= isian(['nama' => 'deskripsi', 'label' => 'Tentang produk (boleh kosong)', 'tipe' => 'textarea', 'nilai' => $nilai('deskripsi'), 'ph' => 'Misalnya: beras pandan wangi, pulen dan harum.', 'kelas' => 'penuh', 'petunjuk' => 'Tampil di halaman detail produk.']) ?>
        <div class="penuh baris g10 lp" style="margin-top:6px"><button class="bt" type="submit"><?= $ubah ? 'Simpan perubahan' : 'Tambah produk' ?></button><a class="bt o" href="<?= site_url('admin/produk') ?>">Batal</a></div>
    </div>
    <div class="cd p22 kol g14 tengah" style="align-items:center;align-self:start">
        <b>Foto produk</b>
        <div id="pratinjau"><?= foto_produk($p, 150, 26) ?></div>
        <label class="bt s o"><input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="sr" id="pilihFoto"><?= ikon('upload', 15) ?> Pilih foto</label>
        <?php if ($fotoGalat): ?><div class="pesan-salah"><?= ikon('warn', 14, 2.4) ?><?= esc($fotoGalat) ?></div><?php endif; ?>
        <span class="mu t12">JPG, PNG, atau WebP, maksimal 2 MB.</span>
        <?php if ($ubah && ! empty($produk['gambar'])): ?>
            <input type="hidden" name="hapus_gambar" id="hapusGambar" value="0">
            <button class="bt xs d" type="button" id="tombolHapusFoto">Hapus foto ini</button>
        <?php endif; ?>
    </div>
    <div class="hp kol g10"><button class="bt w h50" type="submit"><?= $ubah ? 'Simpan perubahan' : 'Tambah produk' ?></button><a class="bt o w" href="<?= site_url('admin/produk') ?>">Batal</a></div>
</form>
<style>
    .form-produk { padding: 24px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; align-content: start; }
    .form-produk .penuh { grid-column: 1 / -1; }
    @media (max-width: 991.98px) { .form-produk { grid-template-columns: minmax(0, 1fr); padding: 16px; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var pilih = document.getElementById('pilihFoto'), wadah = document.getElementById('pratinjau');
    var awal = wadah.innerHTML;
    pilih.addEventListener('change', function () {
        var f = pilih.files && pilih.files[0];
        if (!f) { wadah.innerHTML = awal; return; }
        wadah.innerHTML = '<span class="foto" style="width:150px;height:150px;border-radius:26px"><img alt="Pratinjau foto" src="' + URL.createObjectURL(f) + '"></span>';
        var h = document.getElementById('hapusGambar'); if (h) { h.value = '0'; }
    });
    var hapus = document.getElementById('tombolHapusFoto');
    if (hapus) {
        hapus.addEventListener('click', function () {
            document.getElementById('hapusGambar').value = '1';
            pilih.value = '';
            wadah.innerHTML = '<span class="foto tile tl-lain" style="width:150px;height:150px;border-radius:26px"><span class="t12 b7">Foto dihapus saat disimpan</span></span>';
            hapus.hidden = true;
        });
    }
})();
</script>
<?= $this->endSection() ?>