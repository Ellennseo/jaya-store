<?php
/**
 * Kelola kategori (admin). Kategori yang masih dipakai produk tidak bisa dihapus.
 * @var array $kategori
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Kelola Kategori', 'sub' => count($kategori) . ' kategori', 'kiri' => 'back', 'kembali' => site_url('admin/produk'), 'tab' => 'Produk', 'menu' => 'Kategori']);
?>
<?= $this->section('content') ?>
<div class="judul-l lp">
    <div><h1>Kelola Kategori</h1><p class="mu">Kategori yang masih dipakai produk tidak bisa dihapus.</p></div>
    <a class="bt o" href="<?= site_url('admin/produk') ?>"><?= ikon('back', 16) ?> Kembali ke produk</a>
</div>
<form method="post" action="<?= site_url('admin/kategori/tambah') ?>" class="cd p18" style="margin-bottom:16px;max-width:620px">
    <?= csrf_field() ?>
    <label class="lb" for="katBaru">Kategori baru</label>
    <div class="baris g10"><input id="katBaru" name="nama" class="in bulat" placeholder="Misalnya Beras, Minyak, Minuman" value="<?= esc(old('nama') ?? '', 'attr') ?>" maxlength="50" required>
        <button class="bt" type="submit" style="height:48px"><?= ikon('plus', 16, 2.4) ?> Tambah</button></div>
</form>

<?php if (! $kategori): ?>
    <div class="kosong"><span class="lingkar"><?= ikon('tag', 42, 1.8) ?></span><h2>Belum ada kategori</h2><p>Kategori membantu pelanggan mencari produk lebih cepat.</p></div>
<?php else: ?>
    <div class="cd" style="overflow:hidden">
        <?php foreach ($kategori as $i => $k): $dipakai = (int) $k['jumlah']; ?>
            <div class="baris-kat" style="<?= $i ? 'border-top:1px solid var(--sf2)' : '' ?>">
                <div class="isi1"><b><?= esc($k['nama']) ?></b><div class="mu t12"><?= $dipakai ?> produk</div></div>
                <details class="ubah-kat">
                    <summary class="bt xs o"><?= ikon('edit', 13) ?> Ubah nama</summary>
                    <form method="post" action="<?= site_url('admin/kategori/ubah/' . $k['id']) ?>" class="baris g8">
                        <?= csrf_field() ?><input name="nama" class="in bulat" value="<?= esc($k['nama'], 'attr') ?>" aria-label="Nama baru kategori <?= esc($k['nama'], 'attr') ?>" maxlength="50" required style="height:38px">
                        <button class="bt s" type="submit">Simpan</button>
                    </form>
                </details>
                <?php if ($dipakai): ?>
                    <button class="bt xs d" type="button" disabled title="Masih dipakai <?= $dipakai ?> produk" style="opacity:.5"><?= ikon('trash', 13) ?> Hapus</button>
                <?php else: ?>
                    <form method="post" action="<?= site_url('admin/kategori/hapus/' . $k['id']) ?>" data-konfirm="Hapus kategori <?= esc($k['nama'], 'attr') ?>?" data-konfirm-teks="Kategori ini belum dipakai produk apa pun." data-konfirm-ya="Ya, hapus" data-konfirm-ikon="trash">
                        <?= csrf_field() ?><button class="bt xs d" type="submit"><?= ikon('trash', 13) ?> Hapus</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<style>
    .baris-kat { display: flex; align-items: center; gap: 8px; padding: 13px 16px; flex-wrap: wrap; }
    .ubah-kat > summary { list-style: none; }
    .ubah-kat > summary::-webkit-details-marker { display: none; }
    .ubah-kat[open] { flex-basis: 100%; order: 3; }
    .ubah-kat[open] > summary { margin-bottom: 8px; }
</style>
<?= $this->endSection() ?>