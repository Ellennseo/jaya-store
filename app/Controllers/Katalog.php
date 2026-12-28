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

        // Ringkasan keranjang untuk bar "Lihat keranjang" di bawah layar
        $keranjang = session()->get('keranjang') ?? [];
        $ringkas   = ['jumlah' => 0, 'total' => 0.0];
        if ($keranjang) {
            // model(..., false) = objek baru, supaya tidak tercampur dengan query katalog di atas
            foreach (model(ProdukModel::class, false)->whereIn('id', array_keys($keranjang))->findAll() as $p) {
                $ringkas['jumlah'] += (int) $keranjang[$p['id']];
                $ringkas['total']  += (int) $keranjang[$p['id']] * (float) $p['harga'];
            }
        }

        return view('katalog', [
            'judul'     => 'Katalog',
            'produk'    => $model->orderBy('produk.nama')->findAll(),
            'cari'      => $cari,
            'keranjang' => $keranjang,
            'ringkas'   => $ringkas,
        ]);
    }
}