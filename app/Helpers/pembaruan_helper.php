<?php
/**
 * Pembaruan otomatis: supaya browser selalu memakai file tampilan terbaru dan tahu kapan data berubah.
 * Dimuat otomatis lewat $helpers di app/Config/Autoload.php.
 */

if (! function_exists('aset')) {
    /**
     * Alamat file di folder public dengan penanda versi (?v=waktu file terakhir diubah).
     * Begitu file diganti di hosting, alamatnya ikut berubah, jadi pengunjung langsung memakai versi baru
     * tanpa Ctrl+F5, sedangkan file yang belum berubah tetap diambil dari simpanan HP pengunjung.
     */
    function aset(string $path): string
    {
        $file = FCPATH . ltrim($path, '/');

        return base_url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('versi_data')) {
    /**
     * Sidik jari singkat data sebuah halaman. Nilainya berubah setiap ada pesanan baru, status pesanan berubah,
     * atau stok, harga, dan data produk berubah. Browser membandingkannya untuk memutuskan perlu memuat ulang atau tidak.
     *
     * @param string $halaman pesanan | laporan | stok | dashboard
     *
     * @return string kosong kalau halamannya tidak dikenal
     */
    function versi_data(string $halaman): string
    {
        $pakaiPesanan = in_array($halaman, ['pesanan', 'laporan', 'dashboard'], true);
        $pakaiProduk  = in_array($halaman, ['stok', 'dashboard'], true);
        if (! $pakaiPesanan && ! $pakaiProduk) {
            return '';
        }

        $db     = db_connect();
        $bagian = [];
        if ($pakaiPesanan) {
            $t        = $db->prefixTable('transaksi');
            $bagian[] = implode('.', $db->query("SELECT COUNT(*) AS n, COALESCE(MAX(id), 0) AS m, COALESCE(SUM(CRC32(CONCAT(id, ':', status))), 0) AS c FROM {$t}")->getRowArray());
        }
        if ($pakaiProduk) {
            $p        = $db->prefixTable('produk');
            $bagian[] = implode('.', $db->query("SELECT COUNT(*) AS n, COALESCE(SUM(stok), 0) AS s, COALESCE(SUM(CRC32(CONCAT_WS(':', id, stok, harga, aktif, nama, IFNULL(gambar, ''), IFNULL(kategori_id, 0)))), 0) AS c FROM {$p}")->getRowArray());
        }

        return substr(md5(implode('|', $bagian)), 0, 12);
    }
}
