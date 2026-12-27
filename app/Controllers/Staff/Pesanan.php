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
            ->orderBy("FIELD(transaksi.status, 'dipesan', 'diproses', 'siap', 'selesai', 'batal')", '', false)
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();

        return view('staff/pesanan', ['judul' => 'Pesanan Masuk', 'pesanan' => $data]);
    }

    /** Ambil satu pesanan beserta nama pelanggan, kasir, dan daftar barangnya. */
    private function ambilPesanan(int $id): ?array
    {
        $trx = model(TransaksiModel::class)
            ->select('transaksi.*, pelanggan.nama AS pelanggan, kasir.nama AS kasir')
            ->join('users pelanggan', 'pelanggan.id = transaksi.pelanggan_id', 'left')
            ->join('users kasir', 'kasir.id = transaksi.kasir_id', 'left')
            ->where('transaksi.id', $id)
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
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        return view('pesanan/detail', $data + [
            'judul'   => 'Detail Pesanan',
            'kembali' => site_url('staff/pesanan'),
            'nota'    => site_url('staff/pesanan/nota/' . $id),
        ]);
    }

    /** Nota siap cetak, dibuka di tab baru lalu dicetak lewat browser. */
    public function nota(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        return view('staff/nota', $data);
    }

    /** Ubah status satu langkah, hanya kalau status sekarang sama dengan $dari. */
    private function ubahStatus(int $id, string $dari, string $ke)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || $trx['status'] !== $dari) {
            return redirect()->back()->with('errors', ['Status pesanan sudah berubah, muat ulang halaman.']);
        }
        $trxModel->update($id, ['status' => $ke, 'kasir_id' => session()->get('user_id')]);

        return redirect()->back()->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ': ' . status_label($ke, $trx['metode'] ?? null) . '.');
    }

    /** dipesan -> diproses: kasir mulai menyiapkan barang. */
    public function proses(int $id)
    {
        return $this->ubahStatus($id, 'dipesan', 'diproses');
    }

    /** diproses -> siap: barang siap diambil atau siap diantar. */
    public function siap(int $id)
    {
        return $this->ubahStatus($id, 'diproses', 'siap');
    }

    /** Pesanan selesai: stok dikurangi. Bisa dari status mana pun yang masih berjalan. */
    public function selesai(int $id)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || ! in_array($trx['status'], status_aktif(), true)) {
            return redirect()->back()->with('errors', ['Pesanan tidak dapat diproses.']);
        }

        $db     = \Config\Database::connect();
        $detail = model(DetailTransaksiModel::class)->where('transaksi_id', $id)->findAll();

        // Cek stok semua item dulu sebelum ada yang diubah
        foreach ($detail as $d) {
            $p = $db->table('produk')->where('id', $d['produk_id'])->get()->getRowArray();
            if (! $p || $p['stok'] < $d['jumlah']) {
                return redirect()->back()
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
            return redirect()->back()->with('errors', ['Gagal memproses pesanan.']);
        }
        return redirect()->back()
            ->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ' selesai, stok diperbarui.');
    }

    public function batal(int $id)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || ! in_array($trx['status'], status_aktif(), true)) {
            return redirect()->back()->with('errors', ['Pesanan tidak dapat dibatalkan.']);
        }
        $trxModel->update($id, ['status' => 'batal', 'kasir_id' => session()->get('user_id')]);
        return redirect()->back()->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ' dibatalkan.');
    }
}