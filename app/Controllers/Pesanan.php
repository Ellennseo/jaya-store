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
        $uid   = (int) session()->get('user_id');
        $model = model(TransaksiModel::class)->where('pelanggan_id', $uid);
        if (self::TAB[$tab][1]) {
            $model->whereIn('status', self::TAB[$tab][1]);
        }

        return view('pesanan/index', [
            'judul'       => 'Pesanan Saya',
            'pesanan'     => $model->orderBy('id', 'DESC')->findAll(),
            'tab'         => $tab,
            'daftarTab'   => array_map(static fn ($t) => $t[0], self::TAB),
            'jumlahSemua' => model(TransaksiModel::class, false)->where('pelanggan_id', $uid)->countAllResults(),
        ]);
    }

    /** Ambil satu pesanan milik pelanggan yang sedang masuk, beserta nama kasir dan daftar barangnya. */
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
            ->select('detail_transaksi.*, produk.nama, produk.satuan, produk.gambar')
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
            'judul'   => $data['trx']['kode_transaksi'],
            'kembali' => site_url('pesanan'),
            'nota'    => site_url('pesanan/nota/' . $id),
        ]);
    }

    /** Halaman "Pesanan berhasil dibuat" sesudah checkout. */
    public function berhasil(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/pesanan');
        }

        return view('pesanan/berhasil', $data + ['judul' => 'Pesanan berhasil dibuat']);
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

    /** Pelanggan membatalkan sendiri, hanya selama pesanan belum diproses kasir. */
    public function batal(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/pesanan');
        }
        if ($data['trx']['status'] !== 'dipesan') {
            return $this->balik('pesanan')->with('errors', ['Pesanan sudah diproses toko, jadi tidak bisa dibatalkan sendiri. Hubungi toko lewat WhatsApp.']);
        }
        model(TransaksiModel::class)->update($id, ['status' => 'batal']);

        return $this->balik('pesanan')->with('success', 'Pesanan ' . $data['trx']['kode_transaksi'] . ' dibatalkan.');
    }

    /** JSON untuk pemberitahuan: status pesanan yang masih berjalan atau baru berubah (2 hari terakhir). */
    public function status()
    {
        $daftar = model(TransaksiModel::class)
            ->select('id, kode_transaksi, status, metode, kode_pengambilan')
            ->where('pelanggan_id', session()->get('user_id'))
            ->groupStart()->whereIn('status', status_aktif())->orWhere('tanggal >=', date('Y-m-d H:i:s', strtotime('-2 days')))->groupEnd()
            ->orderBy('id', 'DESC')->limit(20)->findAll();
        $user = db_connect()->table('users')->select('notifikasi')->where('id', session()->get('user_id'))->get()->getRow();

        return $this->response->setJSON([
            'notifikasi' => (int) ($user->notifikasi ?? 1) === 1,
            'ikon'       => base_url('ikon/ikon-192.png'),
            'pesanan'    => array_map(static fn ($p) => [
                'id'     => (int) $p['id'],
                'kode'   => $p['kode_transaksi'],
                'status' => $p['status'],
                'label'  => status_label($p['status'], $p['metode']),
                'pesan'  => status_pesan($p['status'], $p['metode'], $p['kode_pengambilan']),
                'url'    => site_url('pesanan/' . $p['id']),
            ], $daftar),
        ]);
    }
}