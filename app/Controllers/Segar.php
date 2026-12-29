<?php
namespace App\Controllers;

/**
 * Pembaruan otomatis halaman Dashboard, Stok Barang, dan Laporan.
 * Browser menanyakan sidik jari data secara berkala (lihat "pembaruan otomatis" di public/js/jaya.js)
 * dan memuat ulang halaman hanya kalau nilainya berbeda dengan saat halaman dibuka.
 */
class Segar extends BaseController
{
    /** GET segar/{halaman}: dashboard | stok | laporan */
    public function cek(string $halaman)
    {
        $versi = in_array($halaman, ['dashboard', 'stok', 'laporan'], true) ? versi_data($halaman) : '';
        if ($versi === '') {
            return $this->response->setStatusCode(404)->setJSON(['versi' => null]);
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON(['versi' => $versi]);
    }
}
