<?php
namespace App\Controllers;

use App\Models\DetailTransaksiModel;
use App\Models\TransaksiModel;

class Pesanan extends BaseController
{
    /** Pilihan tab di halaman Pesanan Saya: kunci => [tulisan, status yang ditampilkan] */
    private const TAB = [
        'semua'    => ['Semua', null],
        'berjalan' => ['Berjalan', ['dipesan', 'diproses', 'siap']],
        'selesai'  => ['Selesai', ['selesai']],
    ];

    public function index()
    {
        $tab = (string) $this->request->getGet('tab');
        if (! isset(self::TAB[$tab])) {
            $tab = 'semua';
        }

        $model = model(TransaksiModel::class)->where('pelanggan_id', session()->get('user_id'));
        if (self::TAB[$tab][1]) {
            $model->whereIn('status', self::TAB[$tab][1]);
        }

        return view('pesanan/index', [
            'judul'   => 'Pesanan Saya',
            'pesanan' => $model->orderBy('id', 'DESC')->findAll(),
            'tab'     => $tab,
            'daftarTab' => array_map(static fn ($t) => $t[0], self::TAB),
            'jumlahSemua' => model(TransaksiModel::class, false)->where('pelanggan_id', session()->get('user_id'))->countAllResults(),
        ]);
    }

    /** Ambil satu pesanan milik pelanggan yang sedang login, beserta nama kasir dan daftar barangnya. */
    private function ambilPesanan(int $id): ?array
    {
        $trx = model(TransaksiModel::class)
            ->select('transaksi.*, pelanggan.nama AS pelanggan, kasir.nama AS kasir')
            ->join('users pelanggan', 'pelanggan.id = transaksi.pelanggan_id', 'left')
            ->join('users kasir', 'kasir.id = transaksi.kasir_id', 'left')
            ->where('transaksi.id', $id)
            ->where('transaksi.pelanggan_id', session()->get('user_id'))
            ->first();
        if (! $trx) {
            return null;
        }

        $detail = model(DetailTransaksiModel::class)
            ->select('detail_transaksi.*, produk.nama, produk.satuan')
            ->join('produk', 'produk.id = detail_transaksi.produk_id')
            ->where('transaksi_id', $id)
            ->findAll();

        return ['trx' => $trx, 'detail' => $detail];
    }

    public function detail(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        return view('pesanan/detail', $data + [
            'judul'   => 'Detail Pesanan',
            'kembali' => site_url('pesanan'),
            'nota'    => site_url('pesanan/nota/' . $id),
        ]);
    }

    /** Nota pesanan untuk pelanggan: sama dengan nota kasir, tanpa tombol ke halaman scan. */
    public function nota(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        return view('staff/nota', $data + ['kembali' => site_url('pesanan/' . $id)]);
    }
}