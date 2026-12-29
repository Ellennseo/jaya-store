<?php
namespace App\Controllers;

use App\Models\ProdukModel;

/**
 * Stok Barang: kasir dan pemilik bisa melihat stok dan menambah stok barang yang baru datang.
 * Mengubah harga, nama, atau menghapus produk tetap khusus admin (menu Produk).
 */
class Stok extends BaseController
{
    public function index()
    {
        $saring = (string) $this->request->getGet('saring');
        $cari   = trim((string) $this->request->getGet('cari'));
        $batas  = config('Toko')->batasStokMenipis;

        $model = model(ProdukModel::class)
            ->select('produk.*, kategori.nama AS kategori')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->where('produk.aktif', 1);
        if ($saring === 'restok') {
            $model->where('produk.stok <=', $batas);
        } elseif ($saring === 'habis') {
            $model->where('produk.stok', 0);
        }
        if ($cari !== '') {
            $model->groupStart()->like('produk.nama', $cari)->orLike('produk.kode', $cari)->orLike('kategori.nama', $cari)->groupEnd();
        }

        $db = db_connect();

        return view('stok/index', [
            'judul'  => 'Stok Barang',
            'produk' => $model->orderBy('produk.stok')->orderBy('produk.nama')->findAll(),
            'saring' => in_array($saring, ['restok', 'habis'], true) ? $saring : 'semua',
            'cari'   => $cari,
            'batas'  => $batas,
            'jumlah' => $db->table('produk')->where('aktif', 1)->countAllResults(),
            'restok' => $db->table('produk')->where('aktif', 1)->where('stok <=', $batas)->countAllResults(),
            'habis'  => $db->table('produk')->where('aktif', 1)->where('stok', 0)->countAllResults(),
        ]);
    }

    /** POST stok/tambah/{id}: tambah stok barang yang baru datang. */
    public function tambah(int $id)
    {
        if (! $this->validate(['jumlah' => 'required|is_natural_no_zero|less_than_equal_to[100000]'])) {
            return $this->balik('stok')->with('errors', ['Jumlah stok harus angka bulat lebih dari 0.']);
        }

        $produk = model(ProdukModel::class)->where('aktif', 1)->find($id);
        if (! $produk) {
            return $this->balik('stok')->with('errors', ['Produk tidak ditemukan.']);
        }

        $jumlah = (int) $this->request->getPost('jumlah');
        db_connect()->table('produk')
            ->where('id', $id)
            ->set('stok', 'stok + ' . $jumlah, false)
            ->update();
        log_message('info', 'Stok {produk} +{jumlah} oleh {nama} ({peran})', [
            'produk' => $produk['nama'], 'jumlah' => $jumlah, 'nama' => session()->get('nama'), 'peran' => session()->get('role'),
        ]);

        return $this->balik('stok')
            ->with('success', 'Stok ' . $produk['nama'] . ' bertambah ' . $jumlah . ', sekarang ' . ((int) $produk['stok'] + $jumlah) . ' ' . $produk['satuan'] . '.');
    }
}
