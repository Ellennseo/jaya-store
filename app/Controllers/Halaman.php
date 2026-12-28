<?php
namespace App\Controllers;

/** Halaman umum: Pengaturan tampilan dan halaman tidak ditemukan (404). */
class Halaman extends BaseController
{
    /** Pengaturan tampilan (tema, ukuran huruf, kaca bening). Disimpan di perangkat, jadi tamu pun bisa. */
    public function pengaturan()
    {
        return view('pengaturan', ['judul' => 'Pengaturan']);
    }

    /** Dipakai untuk semua alamat yang tidak ada (lihat set404Override di Routes.php). */
    public function tidakDitemukan()
    {
        $this->response->setStatusCode(404);

        return view('halaman/404', ['judul' => 'Halaman tidak ditemukan']);
    }
}