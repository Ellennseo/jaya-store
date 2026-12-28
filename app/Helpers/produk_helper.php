<?php
/**
 * Tampilan produk yang dipakai di beberapa halaman (katalog, keranjang, kelola produk, scan nota):
 * ikon pengganti foto dan warna kotak gambarnya.
 * Dimuat dengan helper('produk') di view yang membutuhkan.
 */

if (! function_exists('produk_ikon')) {
    /** Ikon Bootstrap Icons berdasarkan kata di nama produk, dipakai kalau produk belum punya foto. */
    function produk_ikon(string $nama): string
    {
        $peta = [
            'beras'  => 'bi-basket2',
            'tepung' => 'bi-box2',
            'minyak' => 'bi-droplet',
            'telur'  => 'bi-egg',
            'kopi'   => 'bi-cup-hot',
            'susu'   => 'bi-cup-straw',
            'mie'    => 'bi-cup-hot',
            'gula'   => 'bi-cookie',
        ];
        $n = strtolower($nama);
        foreach ($peta as $kata => $kelas) {
            if (str_contains($n, $kata)) {
                return $kelas;
            }
        }

        return 'bi-box-seam';
    }
}

if (! function_exists('produk_warna')) {
    /** Kelas warna kotak gambar (tile-0 sampai tile-5). Sama untuk produk yang sama di semua halaman. */
    function produk_warna(int $id): string
    {
        return 'tile-' . (max(0, $id - 1) % 6);
    }
}

if (! function_exists('produk_gambar')) {
    /** Isi kotak gambar: foto produk kalau ada, kalau belum ada pakai ikon. */
    function produk_gambar(array $p): string
    {
        if (! empty($p['gambar'])) {
            return '<img src="' . esc(base_url('uploads/produk/' . $p['gambar']), 'attr') . '" alt="" loading="lazy">';
        }

        return '<i class="bi ' . produk_ikon((string) $p['nama']) . '" aria-hidden="true"></i>';
    }
}