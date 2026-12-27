<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db   = \Config\Database::connect();
        $hari = date('Y-m-d');

        $omzet = $db->table('transaksi')
            ->selectSum('total', 'jumlah')
            ->where('status', 'selesai')
            ->where('tanggal >=', $hari . ' 00:00:00')
            ->where('tanggal <=', $hari . ' 23:59:59')
            ->get()->getRow();

        return view('dashboard', [
            'judul'            => 'Dashboard',
            'jumlahProduk'     => $db->table('produk')->countAllResults(),
            'stokTipis'        => $db->table('produk')->where('stok <=', config('Toko')->batasStokMenipis)->countAllResults(),
            'pesananBaru'      => $db->table('transaksi')->where('status', 'dipesan')->countAllResults(),
            'penjualanHariIni' => (float) ($omzet->jumlah ?? 0),
        ]);
    }
}