<?php
/**
 * Data toko: identitas, jam buka, pengantaran. Tampil di katalog, nota, dan pesan WhatsApp.
 * @var array $toko
 */
$this->extend('layouts/main');
$this->setVar('kepala', ['judul' => 'Pengaturan Toko', 'sub' => 'Data toko', 'tab' => 'Dashboard', 'menu' => 'Toko', 'errorSendiri' => true]);
$v = static fn (string $k) => old($k) ?? $toko[$k];
$hari = old('hari') ?? explode(',', (string) $toko['hari_buka']);
$tutup = (old('tutup_sementara') ?? $toko['tutup_sementara']) === '1';
$antar = (old('terima_antar') ?? $toko['terima_antar']) !== '0';
$umum = array_filter((array) session()->getFlashdata('errors'), 'is_int', ARRAY_FILTER_USE_KEY);
$galatHari = galat('hari');
?>
<?= $this->section('content') ?>
<?= view('admin/toko/_kepala', ['aktif' => 'data', 'sub' => 'Data ini tampil di katalog, nota, dan pesan ke pelanggan.']) ?>
<?php if ($umum || $galatHari): ?><div class="kotak-peringatan" role="alert" style="margin-bottom:14px"><?= ikon('warn', 20, 2.2) ?><div><?php foreach ($umum as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?><?= $galatHari ? '<div>' . esc($galatHari) . '</div>' : '' ?></div></div><?php endif; ?>

<form method="post" action="<?= site_url('admin/toko') ?>" class="dua-kolom k340" novalidate>
    <?= csrf_field() ?>
    <div class="kol g16">
        <section class="cd p20 kol g14">
            <h2 class="t15">Identitas toko</h2>
            <div class="grid2-l">
                <?= isian(['nama' => 'nama', 'label' => 'Nama toko', 'nilai' => $v('nama'), 'wajib' => true]) ?>
                <?= isian(['nama' => 'wa', 'label' => 'Nomor WhatsApp', 'tipe' => 'tel', 'nilai' => old('wa') ?? tampil_hp($toko['wa']), 'ph' => '08xx', 'wajib' => true, 'petunjuk' => 'Dipakai tombol "Tanya toko" dan pesan status pesanan.', 'attr' => ' inputmode="tel"']) ?>
                <?= isian(['nama' => 'alamat', 'label' => 'Alamat toko', 'tipe' => 'textarea', 'nilai' => $v('alamat'), 'wajib' => true, 'kelas' => 'penuh']) ?>
            </div>
        </section>
        <section class="cd p20 kol g14">
            <h2 class="t15">Jam buka</h2>
            <div class="grid2">
                <?= isian(['nama' => 'jam_buka', 'label' => 'Buka', 'tipe' => 'time', 'nilai' => $v('jam_buka'), 'wajib' => true]) ?>
                <?= isian(['nama' => 'jam_tutup', 'label' => 'Tutup', 'tipe' => 'time', 'nilai' => $v('jam_tutup'), 'wajib' => true]) ?>
            </div>
            <div>
                <div class="lb" id="labelHari">Hari buka</div>
                <div class="hari-buka" role="group" aria-labelledby="labelHari">
                    <?php foreach ([1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $n => $h): ?>
                        <label><input type="checkbox" name="hari[]" value="<?= $n ?>" <?= in_array((string) $n, $hari, true) ? 'checked' : '' ?>><span title="<?= hari_id($n) ?>"><?= $h ?></span></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="baris-saklar">
                <div class="isi1"><div class="b8">Tutup sementara</div><div class="mu t12" style="margin-top:2px">Pelanggan masih bisa melihat katalog, tapi tidak bisa memesan. Cocok saat libur atau stok opname.</div></div>
                <input type="hidden" name="tutup_sementara" id="nilaiTutup" value="<?= $tutup ? '1' : '0' ?>">
                <button type="button" class="saklar" role="switch" aria-checked="<?= $tutup ? 'true' : 'false' ?>" aria-label="Tutup sementara" data-input="nilaiTutup"></button>
            </div>
        </section>
        <section class="cd p20 kol g14">
            <h2 class="t15">Pengantaran</h2>
            <div class="grid3" style="gap:14px">
                <?= isian(['nama' => 'ongkir', 'label' => 'Ongkir (Rp)', 'nilai' => $v('ongkir'), 'wajib' => true, 'attr' => ' inputmode="numeric"']) ?>
                <?= isian(['nama' => 'jarak_maks', 'label' => 'Jarak terjauh (km)', 'tipe' => 'number', 'nilai' => $v('jarak_maks'), 'wajib' => true, 'attr' => ' min="1" inputmode="numeric"']) ?>
                <?= isian(['nama' => 'gratis_ongkir', 'label' => 'Gratis ongkir mulai (Rp)', 'nilai' => (int) $v('gratis_ongkir') > 0 ? $v('gratis_ongkir') : '', 'ph' => 'Boleh kosong', 'attr' => ' inputmode="numeric"']) ?>
            </div>
            <div class="baris-saklar">
                <div class="isi1"><div class="b8">Terima pesanan diantar</div><div class="mu t12" style="margin-top:2px">Kalau dimatikan, pelanggan hanya bisa memilih Ambil di toko.</div></div>
                <input type="hidden" name="terima_antar" id="nilaiAntar" value="<?= $antar ? '1' : '0' ?>">
                <button type="button" class="saklar" role="switch" aria-checked="<?= $antar ? 'true' : 'false' ?>" aria-label="Terima pesanan diantar" data-input="nilaiAntar"></button>
            </div>
        </section>
    </div>
    <aside class="cd p18 kol g12 ringkasan-l">
        <b>Tampil di halaman pelanggan</b>
        <div style="border-radius:18px;overflow:hidden;border:1px solid var(--ln)">
            <div class="bidang" style="height:70px;background-size:240px 76px"></div>
            <div class="baris" style="justify-content:center;margin-top:-34px;position:relative"><span class="logo-bulat" style="width:68px;height:68px;border-width:4px"><?= logo_tanda(40) ?></span></div>
            <div class="tengah" style="padding:6px 12px 14px">
                <b class="t16"><?= nama_toko_html() ?></b>
                <div class="mu t12">Toko sembako · <b class="lm"><?= esc(toko_status()['teks']) ?></b></div>
                <div class="mu t12" style="margin-top:4px"><?= toko_antar() ? 'Diantar ' . rupiah(toko('ongkir')) . ' · maksimal ' . (int) toko('jarak_maks') . ' km' : 'Hanya ambil di toko' ?></div>
                <div class="mu t12"><?= esc(toko_hari()) ?>, <?= esc(toko_jam()) ?></div>
            </div>
        </div>
        <div class="kotak-info"><?= ikon('info', 18, 2.2) ?><span>Perubahan langsung tampil di katalog, nota, dan pesan WhatsApp.</span></div>
        <button class="bt w" type="submit">Simpan perubahan</button>
    </aside>
</form>
<?= $this->endSection() ?>