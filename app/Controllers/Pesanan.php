<?php
namespace App\Controllers;

use App\Models\DetailTransaksiModel;
use App\Models\TransaksiModel;

class Pesanan extends BaseController
{
    public function index()
    {
        $data = model(TransaksiModel::class)
            ->where('pelanggan_id', session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('pesanan/index', ['judul' => 'Pesanan Saya', 'pesanan' => $data]);
    }

    public function detail(int $id)
    {
        $trx = model(TransaksiModel::class)
            ->where('id', $id)
            ->where('pelanggan_id', session()->get('user_id'))
            ->first();
        if (! $trx) {
            return redirect()->to('/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        $detail = model(DetailTransaksiModel::class)
            ->select('detail_transaksi.*, produk.nama, produk.satuan')
            ->join('produk', 'produk.id = detail_transaksi.produk_id')
            ->where('transaksi_id', $id)
            ->findAll();

        return view('pesanan/detail', [
            'judul' => 'Detail Pesanan', 'trx' => $trx, 'detail' => $detail,
            'kembali' => site_url('pesanan'),
        ]);
    }
}