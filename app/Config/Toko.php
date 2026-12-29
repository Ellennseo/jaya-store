<?php
namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Nilai awal data toko.
 * Setelah admin menyimpan halaman Admin > Toko, nilai dari database (tabel pengaturan) yang dipakai.
 * Bisa juga ditimpa lewat .env tanpa mengubah kode, contoh:
 *   toko.alamat  = 'Jl. Merdeka No. 10, Padang'
 *   toko.waNomor = '6281234567890'
 */
class Toko extends BaseConfig
{
    public string $nama = 'Jaya Store';

    /** Alamat toko: tampil di katalog, nota, dan footer. */
    public string $alamat = 'Jl. Mulawarman Teritip, Kec Balikpapan Timur., Kota Balikpapan, Kalimantan Timur 76118';

    /** Nomor WhatsApp format internasional, tanpa +, spasi, atau tanda hubung. */
    public string $waNomor = '6283125683539';

    /** Jam buka dan tutup (format 24 jam). */
    public string $jamBuka  = '07:00';
    public string $jamTutup = '21:00';

    /** Hari buka: 1 = Senin ... 7 = Minggu. */
    public string $hariBuka = '1,2,3,4,5,6,7';

    /** Ongkir pesanan diantar (Rupiah) dan jarak terjauh (km). */
    public int $ongkir    = 5000;
    public int $jarakMaks = 3;

    /** Gratis ongkir mulai belanja sekian (0 = tidak ada gratis ongkir). */
    public int $gratisOngkirMulai = 0;

    /**
     * Stok sama dengan atau di bawah angka ini dianggap menipis:
     * katalog menampilkan "Sisa N", dashboard menghitungnya di kartu "Perlu restok".
     */
    public int $batasStokMenipis = 5;
}