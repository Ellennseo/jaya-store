<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Data toko yang dipakai di banyak halaman (footer, katalog, dashboard).
 * Ubah di sini, atau timpa lewat file .env tanpa mengubah kode, contoh:
 *   toko.alamat  = 'Jl. Merdeka No. 10, Padang'
 *   toko.waNomor = '6281234567890'
 */
class Toko extends BaseConfig
{
    /** Alamat toko yang tampil di footer. */
    public string $alamat = 'Jl. Mulawarman Teritip, Kec Balikpapan Timur., Kota Balikpapan, Kalimantan Timur 76118';

    /** Nomor WhatsApp format internasional, tanpa +, spasi, atau tanda hubung. */
    public string $waNomor = '0831-2568-3539';

    /** Jam buka yang tampil di footer. */
    public string $jamBuka = 'Setiap hari, 07.00 - 21.00';

    /**
     * Stok sama dengan atau di bawah angka ini dianggap menipis:
     * katalog menampilkan badge "Sisa N", dashboard menghitungnya di kartu "Perlu restok".
     */
    public int $batasStokMenipis = 5;
}