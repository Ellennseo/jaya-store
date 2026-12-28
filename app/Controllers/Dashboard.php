<?php
namespace App\Controllers;

/** Dashboard petugas (admin, kasir, pemilik): ringkasan hari ini dan menu. */
class Dashboard extends BaseController
{
    public function index()
    {
        $db    = \Config\Database::connect();
        $hari  = date('Y-m-d');
        $batas = config('Toko')->batasStokMenipis;

        $omzet = $db->table('transaksi')
            ->select('COALESCE(SUM(total), 0) AS jumlah, COUNT(*) AS pesanan')
            ->where('status', 'selesai')
            ->where('tanggal >=', $hari . ' 00:00:00')
            ->where('tanggal <=', $hari . ' 23:59:59')
            ->get()->getRow();

        return view('dashboard', [
            'judul'            => 'Dashboard',
            'jumlahProduk'     => $db->table('produk')->where('aktif', 1)->countAllResults(),
            'stokTipis'        => $db->table('produk')->where('aktif', 1)->where('stok <=', $batas)->countAllResults(),
            'pesananBaru'      => $db->table('transaksi')->where('status', 'dipesan')->countAllResults(),
            'berjalan'         => $db->table('transaksi')->whereIn('status', status_aktif())->countAllResults(),
            'jumlahKategori'   => $db->table('kategori')->countAllResults(),
            'penjualanHariIni' => (float) $omzet->jumlah,
            'selesaiHariIni'   => (int) $omzet->pesanan,
            'batas'            => $batas,
        ]);
    }
}