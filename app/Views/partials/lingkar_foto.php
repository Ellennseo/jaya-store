<?php
/**
 * Tiga foto produk bulat di sisi kanan banner katalog (hiasan).
 * @var array $produk
 */
$pilih = [];
foreach (['kopi', 'minyak', 'telur'] as $jenis) {
    foreach ($produk as $p) {
        if (jenis_produk($p['nama']) === $jenis) { $pilih[] = $p; break; }
    }
}
foreach ($produk as $p) {
    if (count($pilih) >= 3) { break; }
    if (! in_array($p, $pilih, true)) { $pilih[] = $p; }
}
$posisi = [['right:-12px;top:-6px', 84], ['right:62px;top:40px', 64], ['right:-4px;bottom:-18px', 70]];
foreach (array_slice($pilih, 0, 3) as $i => $p): [$pos, $s] = $posisi[$i]; ?>
    <span class="lingkar-foto" aria-hidden="true" style="<?= $pos ?>;width:<?= $s ?>px;height:<?= $s ?>px"><?= foto_produk($p, $s - 8, 999) ?></span>
<?php endforeach; ?>