<?php
/**
 * Akun saya: profil, alamat tersimpan (pelanggan), ganti password, pengaturan, pemberitahuan, keluar.
 * @var array $user
 * @var array $alamat
 */
$pelanggan = $user['role'] === 'pelanggan';
$buka      = session()->getFlashdata('buka');
$errors    = flash_errors();
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Akun saya', 'kiri' => 'kosong', 'tab' => 'Akun', 'menu' => '', 'errorSendiri' => true]);

$baris = static fn (string $href, string $ikon, string $judul, string $sub = '', ?string $kanan = null, string $attr = ''): string =>
    '<a href="' . $href . '" class="baris-menu"' . $attr . '><span class="lingkar" style="width:40px;height:40px;background:var(--sf2)">' . ikon($ikon, 18, 2.2) . '</span>'
    . '<span class="isi1"><b class="t14" style="display:block">' . $judul . '</b>' . ($sub ? '<span class="mu t12">' . $sub . '</span>' : '') . '</span>'
    . '<span class="mu">' . ($kanan ?? ikon('chev', 18)) . '</span></a>';
?>
<?= $this->section('content') ?>
<h1 class="t32 lp" style="margin-bottom:18px">Akun saya</h1>
<?php if ($errors): ?>
    <div class="kotak-peringatan" role="alert" style="margin-bottom:12px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($errors as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?></div></div>
<?php endif; ?>
<div class="akun-grid">
    <div class="kol g12">
        <!-- Profil -->
        <section class="cd p16 kol g12" id="profil" style="position:relative">
            <div class="baris g14">
                <span class="inisial t20" style="width:60px;height:60px;background:var(--sf2);color:var(--aksen)"><?= esc(inisial($user['nama'])) ?></span>
                <div class="isi1">
                    <b class="t17"><?= esc($user['nama']) ?></b>
                    <div class="mu t13" style="overflow-wrap:anywhere"><?= esc($user['email']) ?></div>
                    <div class="mu t13"><?= $user['no_hp'] ? esc(tampil_hp($user['no_hp'])) : 'Nomor HP belum diisi' ?></div>
                    <?php if (! $pelanggan): ?><span class="pl abu-lm" style="margin-top:4px;text-transform:capitalize"><?= esc($user['role']) ?></span><?php endif; ?>
                </div>
            </div>
            <details class="lipat lipat-profil" <?= $buka === 'profil' ? 'open' : '' ?>>
                <summary class="bt s o" aria-label="Ubah data akun"><?= ikon('edit', 14) ?> Ubah</summary>
                <form method="post" action="<?= site_url('akun/profil') ?>" class="kol g12" style="margin-top:12px">
                    <?= csrf_field() ?>
                    <?= isian(['nama' => 'nama', 'label' => 'Nama', 'nilai' => old('nama') ?? $user['nama'], 'wajib' => true, 'attr' => ' autocomplete="name"']) ?>
                    <?= isian(['nama' => 'email', 'label' => 'Email', 'tipe' => 'email', 'nilai' => old('email') ?? $user['email'], 'wajib' => true, 'attr' => ' autocomplete="email"']) ?>
                    <?= isian(['nama' => 'no_hp', 'label' => 'Nomor HP (boleh kosong)', 'tipe' => 'tel', 'ph' => '08xxxxxxxxxx', 'nilai' => old('no_hp') ?? tampil_hp($user['no_hp'] ?? ''), 'petunjuk' => 'Dipakai otomatis waktu checkout.', 'attr' => ' inputmode="tel" autocomplete="tel"']) ?>
                    <button type="submit" class="bt">Simpan</button>
                </form>
            </details>
        </section>

        <?php if ($pelanggan): ?>
            <!-- Alamat tersimpan -->
            <section class="cd p16 kol g10" id="alamat">
                <div class="rw"><h2 class="t15">Alamat tersimpan</h2></div>
                <?php foreach ($alamat as $a): $utama = (int) $a['utama'] === 1; ?>
                    <div class="kartu-alamat <?= $utama ? 'utama' : '' ?>">
                        <span class="lm" style="flex:none;margin-top:2px"><?= ikon('pin', 18, 2.2) ?></span>
                        <div class="isi1">
                            <div class="rw"><b><?= esc($a['label']) ?></b><?php if ($utama): ?><span class="pl abu-lm">Utama</span><?php endif; ?></div>
                            <div class="mu t13" style="margin-top:2px"><?= esc($a['isi']) ?></div>
                            <div class="baris g14 t13 b7 bungkus" style="margin-top:8px">
                                <details class="lipat"><summary class="tautan">Ubah</summary>
                                    <form method="post" action="<?= site_url('akun/alamat/' . $a['id']) ?>" class="kol g10" style="margin-top:10px">
                                        <?= csrf_field() ?>
                                        <?= isian(['nama' => 'label', 'id' => 'lab' . $a['id'], 'label' => 'Nama alamat', 'nilai' => $a['label']]) ?>
                                        <?= isian(['nama' => 'isi', 'id' => 'isi' . $a['id'], 'label' => 'Alamat lengkap', 'tipe' => 'textarea', 'nilai' => $a['isi']]) ?>
                                        <button type="submit" class="bt s">Simpan alamat</button>
                                    </form>
                                </details>
                                <?php if (! $utama): ?>
                                    <form method="post" action="<?= site_url('akun/alamat/utama/' . $a['id']) ?>"><?= csrf_field() ?><button type="submit" class="tautan">Jadikan utama</button></form>
                                <?php endif; ?>
                                <form method="post" action="<?= site_url('akun/alamat/hapus/' . $a['id']) ?>" data-konfirm="Hapus alamat <?= esc($a['label'], 'attr') ?>?" data-konfirm-teks="Alamat ini tidak muncul lagi waktu checkout." data-konfirm-ya="Ya, hapus" data-konfirm-ikon="trash">
                                    <?= csrf_field() ?><button type="submit" class="tautan koral">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <details class="lipat" <?= $buka === 'alamat-baru' || ! $alamat ? 'open' : '' ?>>
                    <summary class="tautan b7 t13"><?= ikon('plus', 13, 2.6) ?> Tambah alamat</summary>
                    <form method="post" action="<?= site_url('akun/alamat') ?>" class="kol g10" style="margin-top:10px">
                        <?= csrf_field() ?>
                        <?= isian(['nama' => 'label', 'id' => 'labBaru', 'label' => 'Nama alamat', 'ph' => 'Misalnya Rumah, Kantor, Rumah ibu']) ?>
                        <?= isian(['nama' => 'isi', 'id' => 'isiBaru', 'label' => 'Alamat lengkap', 'tipe' => 'textarea', 'ph' => 'Nama jalan, nomor rumah, RT/RW, patokan']) ?>
                        <button type="submit" class="bt s"><?= ikon('plus', 14, 2.6) ?> Simpan alamat</button>
                    </form>
                </details>
                <div class="mu t12">Alamat utama otomatis terisi waktu checkout.</div>
            </section>
        <?php endif; ?>
    </div>

    <div class="kol g12">
        <section class="cd" style="padding:4px 16px">
            <?= $baris(site_url('akun/password'), 'lock', 'Ganti password', $user['password_diganti'] ? 'Terakhir diganti ' . lama_lalu($user['password_diganti']) : 'Belum pernah diganti') ?>
            <?= $baris(site_url('pengaturan'), 'gear', 'Pengaturan', 'Tema, ukuran huruf, kaca bening') ?>
            <?php if ($pelanggan): ?>
                <form method="post" action="<?= site_url('akun/notifikasi') ?>" class="baris-menu">
                    <?= csrf_field() ?>
                    <input type="hidden" name="notifikasi" id="nilaiNotif" value="<?= (int) $user['notifikasi'] ?>">
                    <span class="lingkar" style="width:40px;height:40px;background:var(--sf2)"><?= ikon('bell', 18, 2.2) ?></span>
                    <span class="isi1"><b class="t14" style="display:block">Pemberitahuan pesanan</b><span class="mu t12">Muncul saat status pesanan berubah</span></span>
                    <button type="button" class="saklar" role="switch" aria-checked="<?= (int) $user['notifikasi'] === 1 ? 'true' : 'false' ?>" aria-label="Pemberitahuan pesanan" data-input="nilaiNotif" data-kirim data-minta-notif></button>
                </form>
                <?= $baris(esc(wa_toko(), 'attr'), 'wa', 'Tanya toko lewat WhatsApp', esc(tampil_hp((string) toko('wa'))), null, ' target="_blank" rel="noopener"') ?>
            <?php endif; ?>
        </section>
        <a class="bt d w h50" href="<?= site_url('logout') ?>" data-konfirm="Keluar dari akun?" data-konfirm-teks="<?= $pelanggan ? 'Keranjang tetap tersimpan di akun.' : 'Anda perlu masuk lagi untuk membuka halaman petugas.' ?>" data-konfirm-ya="Keluar" data-konfirm-ikon="logout" data-konfirm-aman="1"><?= ikon('logout', 16) ?> Keluar dari akun</a>
        <div class="mu t12 tengah"><?= esc(toko('nama')) ?> versi 1.0</div>
    </div>
</div>
<style>
    .akun-grid { display: grid; gap: 12px; padding-top: 4px; }
    @media (min-width: 992px) { .akun-grid { grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 20px; align-items: start; } }
    .baris-menu { display: flex; align-items: center; gap: 12px; padding: 12px 0; text-decoration: none; color: var(--tx); border-top: 1px solid var(--ln); }
    .baris-menu:first-child { border-top: 0; }
    .baris-menu:hover { color: var(--tx); }
    .kartu-alamat { border: 1px solid var(--ln2); border-radius: 16px; padding: 12px 14px; display: flex; gap: 10px; }
    .kartu-alamat.utama { border: 2px solid var(--tx); padding: 11px 13px; }
    .lipat > summary { list-style: none; cursor: pointer; display: inline-flex; }
    .lipat-profil > summary { position: absolute; top: 16px; right: 16px; }
    .lipat-profil:not([open]) { height: 0; }
    #profil .isi1 { padding-right: 76px; }
    .lipat > summary::-webkit-details-marker { display: none; }
    .tautan { background: none; border: 0; padding: 0; color: var(--aksen); font-weight: 700; text-decoration: none; align-items: center; gap: 4px; }
    .tautan.koral { color: var(--koral); }
</style>
<?= $this->endSection() ?>