<?php
namespace App\Controllers;

use App\Models\ProdukModel;

class Katalog extends BaseController
{
    public function index()
    {
        $cari  = trim((string) $this->request->getGet('cari'));
        $model = model(ProdukModel::class)
            ->select('produk.*, kategori.nama AS kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left');

        if ($cari !== '') {
            $model->like('produk.nama', $cari);
        }

        return view('katalog', [
            'judul'  => 'Katalog',
            'produk' => $model->orderBy('produk.nama')->findAll(),
            'cari'   => $cari,
        ]);
    }
}