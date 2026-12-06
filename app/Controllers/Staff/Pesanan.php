<?php
namespace App\Controllers\Staff;

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\TransaksiModel;

class Pesanan extends BaseController
{
    public function index()
    {
        $data = model(TransaksiModel::class)
            ->select('transaksi.*, users.nama AS pelanggan')
            ->join('users', 'users.id = transaksi.pelanggan_id', 'left')
            ->orderBy("FIELD(transaksi.status, 'dipesan', 'selesai', 'batal')", '', false)
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();

        return view('staff/pesanan', ['judul' => 'Pesanan Masuk', 'pesanan' => $data]);
    }

    public function detail(int $id)
    {
        $trx = model(TransaksiModel::class)->find($id);
        if (! $trx) {
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        $detail = model(DetailTransaksiModel::class)
            ->select('detail_transaksi.*, produk.nama, produk.satuan')
            ->join('produk', 'produk.id = detail_transaksi.produk_id')
            ->where('transaksi_id', $id)
            ->findAll();

        return view('pesanan/detail', [
            'judul'   => 'Detail Pesanan',
            'trx'     => $trx,
            'detail'  => $detail,
            'kembali' => site_url('staff/pesanan'),
        ]);
    }

    public function selesai(int $id)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || $trx['status'] !== 'dipesan') {
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak dapat diproses.']);
        }

        $db     = \Config\Database::connect();
        $detail = model(DetailTransaksiModel::class)->where('transaksi_id', $id)->findAll();

        // Cek stok semua item dulu sebelum ada yang diubah
        foreach ($detail as $d) {
            $p = $db->table('produk')->where('id', $d['produk_id'])->get()->getRowArray();
            if (! $p || $p['stok'] < $d['jumlah']) {
                return redirect()->to('/staff/pesanan')
                    ->with('errors', ['Stok ' . ($p['nama'] ?? 'produk') . ' tidak mencukupi untuk pesanan ini.']);
            }
        }

        // Kurangi stok dan ubah status dalam satu transaksi database
        $db->transStart();
        foreach ($detail as $d) {
            $db->table('produk')
                ->set('stok', 'stok - ' . (int) $d['jumlah'], false)
                ->where('id', $d['produk_id'])
                ->update();
        }
        $trxModel->update($id, ['status' => 'selesai', 'kasir_id' => session()->get('user_id')]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('/staff/pesanan')->with('errors', ['Gagal memproses pesanan.']);
        }
        return redirect()->to('/staff/pesanan')
            ->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ' selesai, stok diperbarui.');
    }

    public function batal(int $id)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || $trx['status'] !== 'dipesan') {
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak dapat dibatalkan.']);
        }
        $trxModel->update($id, ['status' => 'batal', 'kasir_id' => session()->get('user_id')]);
        return redirect()->to('/staff/pesanan')->with('success', 'Pesanan dibatalkan.');
    }
}