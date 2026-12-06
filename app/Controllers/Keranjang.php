<?php
namespace App\Controllers;

use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;

class Keranjang extends BaseController
{
    private function isiKeranjang(): array
    {
        $keranjang = session()->get('keranjang') ?? [];
        if (! $keranjang) {
            return [[], 0];
        }
        $produk = model(ProdukModel::class)->whereIn('id', array_keys($keranjang))->findAll();
        $items  = [];
        $total  = 0;
        foreach ($produk as $p) {
            $jumlah   = (int) $keranjang[$p['id']];
            $subtotal = $jumlah * (float) $p['harga'];
            $items[]  = ['produk' => $p, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
            $total   += $subtotal;
        }
        return [$items, $total];
    }

    public function index()
    {
        [$items, $total] = $this->isiKeranjang();
        return view('keranjang', ['judul' => 'Keranjang', 'items' => $items, 'total' => $total]);
    }

    public function tambah(int $id)
    {
        $produk = model(ProdukModel::class)->find($id);
        if (! $produk || $produk['stok'] < 1) {
            return redirect()->to('/')->with('errors', ['Produk tidak tersedia.']);
        }
        $keranjang = session()->get('keranjang') ?? [];
        $jumlah    = ($keranjang[$id] ?? 0) + 1;
        if ($jumlah > $produk['stok']) {
            return redirect()->to('/')->with('errors', ['Jumlah melebihi stok yang tersedia.']);
        }
        $keranjang[$id] = $jumlah;
        session()->set('keranjang', $keranjang);

        return redirect()->to('/')->with('success', $produk['nama'] . ' ditambahkan ke keranjang.');
    }

    public function ubah(int $id)
    {
        $jumlah    = (int) $this->request->getPost('jumlah');
        $produk    = model(ProdukModel::class)->find($id);
        $keranjang = session()->get('keranjang') ?? [];

        if (! $produk || ! isset($keranjang[$id])) {
            return redirect()->to('/keranjang');
        }
        if ($jumlah < 1) {
            unset($keranjang[$id]);
        } elseif ($jumlah > $produk['stok']) {
            return redirect()->to('/keranjang')->with('errors', ['Jumlah melebihi stok ' . $produk['nama'] . '.']);
        } else {
            $keranjang[$id] = $jumlah;
        }
        session()->set('keranjang', $keranjang);

        return redirect()->to('/keranjang');
    }

    public function hapus(int $id)
    {
        $keranjang = session()->get('keranjang') ?? [];
        unset($keranjang[$id]);
        session()->set('keranjang', $keranjang);

        return redirect()->to('/keranjang')->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout()
    {
        [$items, $total] = $this->isiKeranjang();
        if (! $items) {
            return redirect()->to('/keranjang')->with('errors', ['Keranjang masih kosong.']);
        }
        foreach ($items as $it) {
            if ($it['jumlah'] > $it['produk']['stok']) {
                return redirect()->to('/keranjang')->with('errors', ['Stok ' . $it['produk']['nama'] . ' tidak mencukupi.']);
            }
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $trx = model(TransaksiModel::class);
        $trx->insert([
            'kode_transaksi' => 'TRX-' . date('ymdHis') . random_int(10, 99),
            'pelanggan_id'   => session()->get('user_id'),
            'tanggal'        => date('Y-m-d H:i:s'),
            'total'          => $total,
            'status'         => 'dipesan',
        ]);
        $idTrx = $trx->getInsertID();

        $detail = model(DetailTransaksiModel::class);
        foreach ($items as $it) {
            $detail->insert([
                'transaksi_id' => $idTrx,
                'produk_id'    => $it['produk']['id'],
                'jumlah'       => $it['jumlah'],
                'harga_satuan' => $it['produk']['harga'],
                'subtotal'     => $it['subtotal'],
            ]);
        }

        $db->transComplete();
        if (! $db->transStatus()) {
            return redirect()->to('/keranjang')->with('errors', ['Pesanan gagal disimpan, coba lagi.']);
        }

        session()->remove('keranjang');
        return redirect()->to('/pesanan/' . $idTrx)->with('success', 'Pesanan berhasil dibuat. Menunggu diproses kasir.');
    }
}