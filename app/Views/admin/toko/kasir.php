<?php
/**
 * Akun kasir dan petugas lain.
 * @var array  $akun
 * @var string $saran  password sementara yang disarankan
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pengaturan Toko', 'sub' => 'Akun kasir', 'tab' => 'Dashboard', 'menu' => 'Toko', 'errorSendiri' => true]);
$sandiBaru = session()->getFlashdata('sandi_baru');
$errors = flash_errors();
$saya = (int) session()->get('user_id');
$role = old('role') ?? 'kasir';
?>
<?= $this->section('content') ?>
<?= view('admin/toko/_kepala', ['aktif' => 'kasir', 'sub' => 'Atur siapa saja yang bisa membuka halaman kasir dan admin.']) ?>
<?php if ($errors): ?><div class="kotak-peringatan" role="alert" style="margin-bottom:14px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div><?php endif; ?>
<?php if (is_array($sandiBaru)): ?>
    <div class="info-lime t14" style="margin-bottom:14px;border-radius:18px;padding:14px 16px" role="status">
        <?= ikon('lock', 18) ?>
        <span>Password sementara untuk <b><?= esc($sandiBaru['nama']) ?></b> (<?= esc($sandiBaru['email']) ?>): <b style="font-family:monospace;font-size:1.15em;letter-spacing:.04em"><?= esc($sandiBaru['sandi']) ?></b><br>Berikan langsung ke orangnya. Password ini hanya tampil sekali, dan wajib diganti saat ia masuk.</span>
    </div>
<?php endif; ?>

<div class="dua-kolom k340">
    <div class="kol g12">
        <div class="cd" style="overflow:hidden">
            <?php foreach ($akun as $i => $a):
                $aktif = (int) $a['aktif'] === 1;
                $bisaUbahPeran = $a['role'] !== 'pemilik' && (int) $a['id'] !== $saya;
                ?>
                <div class="baris-akun" style="<?= $i ? 'border-top:1px solid var(--sf2)' : '' ?>;<?= $aktif ? '' : 'opacity:.7' ?>">
                    <span class="inisial t13" style="width:36px;height:36px;background:var(--sf2);color:var(--aksen)"><?= esc(inisial($a['nama'])) ?></span>
                    <div class="isi1" style="min-width:160px"><b><?= esc($a['nama']) ?><?= (int) $a['id'] === $saya ? ' <span class="mu t12">(Anda)</span>' : '' ?></b><div class="mu t12" style="overflow-wrap:anywhere"><?= esc($a['email']) ?></div></div>
                    <span class="peran" style="text-transform:capitalize"><?= esc($a['role']) ?></span>
                    <span><?= $aktif ? '<span class="pl stok">Aktif</span>' : '<span class="pl habis">Nonaktif</span>' ?></span>
                    <span class="mu t13 nowrap waktu"><?= esc(kapan($a['terakhir_masuk'])) ?></span>
                    <div class="baris g6 aksi">
                        <details class="ubah-akun">
                            <summary class="ik s34" aria-label="Ubah akun <?= esc($a['nama'], 'attr') ?>" title="Ubah akun"><?= ikon('edit', 15) ?></summary>
                            <form method="post" action="<?= site_url('admin/toko/kasir/ubah/' . $a['id']) ?>" class="cd p16 kol g10 lipatan">
                                <?= csrf_field() ?>
                                <?= isian(['nama' => 'nama', 'id' => 'nm' . $a['id'], 'label' => 'Nama', 'nilai' => $a['nama']]) ?>
                                <?= isian(['nama' => 'email', 'id' => 'em' . $a['id'], 'label' => 'Email', 'tipe' => 'email', 'nilai' => $a['email']]) ?>
                                <?php if ($bisaUbahPeran): ?>
                                    <div><label class="lb" for="pr<?= $a['id'] ?>">Peran</label><select id="pr<?= $a['id'] ?>" name="role" class="in"><option value="kasir" <?= $a['role'] === 'kasir' ? 'selected' : '' ?>>Kasir</option><option value="admin" <?= $a['role'] === 'admin' ? 'selected' : '' ?>>Admin</option></select></div>
                                <?php endif; ?>
                                <button type="submit" class="bt s">Simpan</button>
                            </form>
                        </details>
                        <?php if ($a['role'] !== 'pemilik'): ?>
                            <form method="post" action="<?= site_url('admin/toko/kasir/reset/' . $a['id']) ?>" data-konfirm="Buat password sementara baru?" data-konfirm-teks="Password lama {b} tidak berlaku lagi. Password baru tampil sekali di layar untuk diberikan langsung." data-konfirm-b="<?= esc($a['nama'], 'attr') ?>" data-konfirm-ya="Ya, buat baru" data-konfirm-ikon="lock" data-konfirm-aman="1">
                                <?= csrf_field() ?><button type="submit" class="ik s34" aria-label="Reset password <?= esc($a['nama'], 'attr') ?>" title="Buat password sementara baru"><?= ikon('lock', 15) ?></button>
                            </form>
                        <?php endif; ?>
                        <?php if ($a['role'] !== 'pemilik' && (int) $a['id'] !== $saya): ?>
                            <form method="post" action="<?= site_url('admin/toko/kasir/aktif/' . $a['id']) ?>" <?= $aktif ? 'data-konfirm="Nonaktifkan akun ' . esc($a['nama'], 'attr') . '?" data-konfirm-teks="' . esc(explode(' ', $a['nama'])[0], 'attr') . ' tidak bisa masuk sampai diaktifkan lagi. Riwayat pesanan yang pernah diprosesnya tetap tersimpan." data-konfirm-ya="Ya, nonaktifkan" data-konfirm-ikon="lock"' : '' ?>>
                                <?= csrf_field() ?><button type="submit" class="bt xs <?= $aktif ? 'd' : '' ?>"><?= $aktif ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Ikon pensil untuk mengubah data, ikon gembok untuk membuat password sementara baru. Akun nonaktif tidak bisa masuk, tapi riwayat pesanan yang pernah diprosesnya tetap tersimpan. Akun pemilik toko tidak bisa dinonaktifkan.</span></div>
    </div>

    <form method="post" action="<?= site_url('admin/toko/kasir/tambah') ?>" class="cd p20 kol g12 ringkasan-l" novalidate>
        <?= csrf_field() ?>
        <h2 class="t15">Tambah akun kasir</h2>
        <?= isian(['nama' => 'nama', 'label' => 'Nama', 'ph' => 'Nama lengkap', 'wajib' => true]) ?>
        <?= isian(['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'ph' => 'nama@email.com', 'wajib' => true]) ?>
        <?= isian(['nama' => 'password', 'label' => 'Password sementara', 'nilai' => old('password') ?? $saran, 'wajib' => true, 'petunjuk' => 'Kasir diminta mengganti password saat pertama kali masuk.', 'attr' => ' autocomplete="off"']) ?>
        <div>
            <div class="lb">Peran</div>
            <div class="kol g8">
                <label class="pilih-peran"><input type="radio" name="role" value="kasir" <?= $role === 'kasir' ? 'checked' : '' ?>><span class="bulat"></span><span><b style="display:block">Kasir</b><span class="mu t12">Pesanan masuk, scan nota, cetak nota, tambah stok barang.</span></span></label>
                <label class="pilih-peran"><input type="radio" name="role" value="admin" <?= $role === 'admin' ? 'checked' : '' ?>><span class="bulat"></span><span><b style="display:block">Admin</b><span class="mu t12">Pesanan masuk, produk dan stok, kategori, akun kasir, dan data toko. Scan nota khusus kasir, laporan khusus pemilik.</span></span></label>
            </div>
        </div>
        <button class="bt w" type="submit"><?= ikon('plus', 15, 2.6) ?> Buat akun</button>
    </form>
</div>
<style>
    .baris-akun { display: flex; align-items: center; gap: 12px; padding: 12px 16px; flex-wrap: wrap; }
    .baris-akun .aksi { margin-left: auto; }
    @media (min-width: 992px) {
        .baris-akun { display: grid; grid-template-columns: 36px minmax(0, 1fr) 70px 86px 120px 190px; }
        .baris-akun .aksi { justify-content: flex-end; }
    }
    .ubah-akun { position: relative; }
    .ubah-akun > summary { list-style: none; cursor: pointer; }
    .ubah-akun > summary::-webkit-details-marker { display: none; }
    .ubah-akun .lipatan { position: absolute; right: 0; top: calc(100% + 8px); z-index: 20; width: 300px; box-shadow: var(--bayang); }
    @media (max-width: 991.98px) { .baris-akun .waktu { display: none; } .ubah-akun .lipatan { position: fixed; left: 14px; right: 14px; top: auto; bottom: 20px; width: auto; } }
</style>
<?= $this->endSection() ?>