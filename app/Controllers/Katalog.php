<?php
namespace App\Controllers;

use App\Models\ProdukModel;

class Katalog extends BaseController
{
    public function index()
    {
        $cari  = trim((string) $this->request->getGet('cari'));
        $model = model(ProdukModel::class);
        if ($cari !== '') {
            $model->like('nama', $cari);
        }

        return view('katalog', [
            'judul'  => 'Katalog',
            'produk' => $model->orderBy('nama')->findAll(),
            'cari'   => $cari,
        ]);
    }
}