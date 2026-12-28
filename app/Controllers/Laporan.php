<?php
namespace App\Controllers;

/**
 * Laporan penjualan harian atau bulanan, untuk admin dan pemilik toko.
 * Hanya pesanan berstatus "selesai" yang dihitung, menurut tanggal pesanannya.
 *
 * GET laporan?periode=harian&tanggal=2026-12-23
 * GET laporan?periode=bulanan&bulan=2026-12
 */
class Laporan extends BaseController
{
    public function index()
    {
        $periode = $this->request->getGet('periode') === 'harian' ? 'harian' : 'bulanan';

        if ($periode === 'bulanan') {
            $bulan = (string) $this->request->getGet('bulan');
            if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
                $bulan = date('Y-m');
            }
            $mulai = $bulan . '-01';
            $akhir = date('Y-m-t', strtotime($mulai));
        } else {
            $tanggal = (string) $this->request->getGet('tanggal');
            $cek     = \DateTime::createFromFormat('Y-m-d', $tanggal);
            if (! $cek || $cek->format('Y-m-d') !== $tanggal) {
                $tanggal = date('Y-m-d');
            }
            $mulai = $akhir = $tanggal;
        }

        $dari   = $mulai . ' 00:00:00';
        $sampai = $akhir . ' 23:59:59';
        $db     = \Config\Database::connect();

        // Ringkasan pesanan selesai
        $ringkasan = $db->table('transaksi')
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS pendapatan, COALESCE(SUM(ongkir), 0) AS ongkir')
            ->where('status', 'selesai')
            ->where('tanggal >=', $dari)
            ->where('tanggal <=', $sampai)
            ->get()->getRowArray();

        $batal = $db->table('transaksi')
            ->where('status', 'batal')
            ->where('tanggal >=', $dari)
            ->where('tanggal <=', $sampai)
            ->countAllResults();

        // 5 produk terlaris menurut jumlah terjual
        $terlaris = $db->table('detail_transaksi')
            ->select('produk.id, produk.nama, produk.satuan, produk.gambar, SUM(detail_transaksi.jumlah) AS terjual, SUM(detail_transaksi.subtotal) AS omzet')
            ->join('transaksi', 'transaksi.id = detail_transaksi.transaksi_id')
            ->join('produk', 'produk.id = detail_transaksi.produk_id')
            ->where('transaksi.status', 'selesai')
            ->where('transaksi.tanggal >=', $dari)
            ->where('transaksi.tanggal <=', $sampai)
            ->groupBy('detail_transaksi.produk_id, produk.id, produk.nama, produk.satuan, produk.gambar')
            ->orderBy('terjual', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        $perHari   = [];
        $transaksi = [];

        if ($periode === 'bulanan') {
            // Pendapatan per hari untuk grafik; hari tanpa penjualan tetap ditampilkan (0)
            $baris = $db->table('transaksi')
                ->select('DATE(tanggal) AS hari, COUNT(*) AS jumlah, SUM(total) AS pendapatan')
                ->where('status', 'selesai')
                ->where('tanggal >=', $dari)
                ->where('tanggal <=', $sampai)
                ->groupBy('DATE(tanggal)')
                ->get()->getResultArray();
            $peta = array_column($baris, null, 'hari');

            for ($t = strtotime($mulai); $t <= strtotime($akhir); $t = strtotime('+1 day', $t)) {
                $h         = date('Y-m-d', $t);
                $perHari[] = [
                    'hari'       => $h,
                    'jumlah'     => (int) ($peta[$h]['jumlah'] ?? 0),
                    'pendapatan' => (float) ($peta[$h]['pendapatan'] ?? 0),
                ];
            }
        } else {
            // Daftar pesanan selesai hari itu
            $transaksi = $db->table('transaksi')
                ->select('transaksi.id, transaksi.kode_transaksi, transaksi.tanggal, transaksi.metode, transaksi.total, users.nama AS pelanggan')
                ->join('users', 'users.id = transaksi.pelanggan_id', 'left')
                ->where('transaksi.status', 'selesai')
                ->where('transaksi.tanggal >=', $dari)
                ->where('transaksi.tanggal <=', $sampai)
                ->orderBy('transaksi.tanggal')
                ->get()->getResultArray();
        }

        return view('laporan/index', [
            'judul'     => 'Laporan Penjualan',
            'periode'   => $periode,
            'mulai'     => $mulai,
            'akhir'     => $akhir,
            'ringkasan' => $ringkasan,
            'batal'     => $batal,
            'terlaris'  => $terlaris,
            'perHari'   => $perHari,
            'transaksi' => $transaksi,
        ]);
    }
}