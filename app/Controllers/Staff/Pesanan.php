<?php
namespace App\Controllers\Staff;

use App\Controllers\BaseController;
use App\Models\DetailTransaksiModel;
use App\Models\TransaksiModel;

class Pesanan extends BaseController
{
    /** Tab di halaman Pesanan Masuk: kunci => [tulisan, status yang ditampilkan] */
    private const TAB = [
        'berjalan' => ['Berjalan', ['dipesan', 'diproses', 'siap']],
        'selesai'  => ['Selesai', ['selesai']],
        'batal'    => ['Dibatalkan', ['batal']],
        'semua'    => ['Semua', null],
    ];

    public function index()
    {
        $tab = (string) $this->request->getGet('tab');
        if (! isset(self::TAB[$tab])) {
            $tab = 'berjalan';
        }
        $cari = trim((string) $this->request->getGet('cari'));

        $model = model(TransaksiModel::class)
            ->select('transaksi.*, users.nama AS pelanggan')
            ->join('users', 'users.id = transaksi.pelanggan_id', 'left');
        if (self::TAB[$tab][1]) {
            $model->whereIn('transaksi.status', self::TAB[$tab][1]);
        }
        if ($cari !== '') {
            $model->groupStart()
                ->like('transaksi.kode_transaksi', $cari)
                ->orLike('transaksi.kode_pengambilan', $cari)
                ->orLike('users.nama', $cari)
                ->orLike('transaksi.nama_penerima', $cari)
                ->groupEnd();
        }
        $data = $model
            ->orderBy("FIELD(transaksi.status, 'dipesan', 'diproses', 'siap', 'selesai', 'batal')", '', false)
            ->orderBy('transaksi.id', 'DESC')
            ->findAll();

        // Ringkasan kecil untuk tampilan HP
        $db      = \Config\Database::connect();
        $hari    = date('Y-m-d');
        $omzet   = $db->table('transaksi')->selectSum('total', 'jumlah')->where('status', 'selesai')
            ->where('tanggal >=', $hari . ' 00:00:00')->where('tanggal <=', $hari . ' 23:59:59')->get()->getRow();

        return view('staff/pesanan', [
            'judul'     => 'Pesanan Masuk',
            'pesanan'   => $data,
            'tab'       => $tab,
            'cari'      => $cari,
            'daftarTab' => array_map(static fn ($t) => $t[0], self::TAB),
            'berjalan'  => $db->table('transaksi')->whereIn('status', status_aktif())->countAllResults(),
            'baru'      => $db->table('transaksi')->where('status', 'dipesan')->countAllResults(),
            'hariIni'   => (float) ($omzet->jumlah ?? 0),
        ]);
    }

    /**
     * JSON untuk pembaruan otomatis kasir dan admin (lihat "pembaruan otomatis" di public/js/jaya.js):
     * pesanan terbaru untuk bunyi pemberitahuan, sidik jari semua pesanan untuk memuat ulang daftar
     * Pesanan Masuk, dan status satu pesanan (?id=) untuk memuat ulang halaman detailnya.
     */
    public function cek()
    {
        $t = model(TransaksiModel::class)
            ->select('transaksi.id, transaksi.kode_transaksi, transaksi.nama_penerima, users.nama AS pelanggan')
            ->join('users', 'users.id = transaksi.pelanggan_id', 'left')
            ->orderBy('transaksi.id', 'DESC')->first();

        $data = [
            'terbaru' => (int) ($t['id'] ?? 0),
            'kode'    => $t['kode_transaksi'] ?? '',
            'nama'    => $t['pelanggan'] ?? $t['nama_penerima'] ?? '',
            'url'     => $t ? site_url('staff/pesanan/' . $t['id']) : site_url('staff/pesanan'),
            'baru'    => model(TransaksiModel::class, false)->where('status', 'dipesan')->countAllResults(),
            'jam'     => date('H.i'),
            'versi'   => versi_data('pesanan'),
        ];
        $id = (int) $this->request->getGet('id');
        if ($id > 0) {
            $satu           = model(TransaksiModel::class, false)->select('status')->find($id);
            $data['status'] = $satu['status'] ?? null;
        }

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON($data);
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
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        return view('pesanan/detail', $data + [
            'judul'    => $data['trx']['kode_transaksi'],
            'kembali'  => site_url('staff/pesanan'),
            'nota'     => site_url('staff/pesanan/nota/' . $id),
            'staf'     => true,
            'dariScan' => $this->request->getGet('scan') === '1' && session()->get('role') === 'kasir',
        ]);
    }

    /** Nota siap cetak, dibuka di tab baru lalu dicetak lewat browser. */
    public function nota(int $id)
    {
        $data = $this->ambilPesanan($id);
        if (! $data) {
            return redirect()->to('/staff/pesanan')->with('errors', ['Pesanan tidak ditemukan.']);
        }

        $nota = ['kembali' => site_url('staff/pesanan/' . $id)];
        if (session()->get('role') === 'kasir') {
            $nota['scan'] = site_url('staff/scan');   // scan nota khusus kasir
        }

        return view('staff/nota', $data + $nota);
    }

    /* ------------------------------------------------------------------
     * Scan nota: kode QR di nota dan di HP pelanggan berisi kode transaksi.
     * ------------------------------------------------------------------ */

    /** Cari pesanan dari kode transaksi (TRX-...) atau kode pengambilan (AMB-...). */
    private function cariKode(string $kode): ?array
    {
        $kode = strtoupper(trim($kode));
        if ($kode === '') {
            return null;
        }

        return model(TransaksiModel::class)
            ->groupStart()->where('kode_transaksi', $kode)->orWhere('kode_pengambilan', $kode)->groupEnd()
            ->first();
    }

    /** Catat pesanan yang baru di-scan, untuk daftar "Scan hari ini" (disimpan di session kasir). */
    private function catatScan(int $id): void
    {
        $hari    = date('Y-m-d');
        $riwayat = array_filter((array) session()->get('scan_hari_ini'), static fn ($r) => ($r['hari'] ?? '') === $hari && $r['id'] !== $id);
        array_unshift($riwayat, ['id' => $id, 'jam' => date('H.i'), 'hari' => $hari]);
        session()->set('scan_hari_ini', array_slice(array_values($riwayat), 0, 5));
    }

    /** Halaman Scan Nota: kamera, ketik kode, dan daftar scan hari ini. */
    public function scan()
    {
        $hari    = date('Y-m-d');
        $riwayat = array_values(array_filter((array) session()->get('scan_hari_ini'), static fn ($r) => ($r['hari'] ?? '') === $hari));
        $daftar  = [];
        if ($riwayat) {
            $baris = model(TransaksiModel::class)
                ->select('transaksi.id, transaksi.kode_transaksi, transaksi.status, transaksi.metode, users.nama AS pelanggan')
                ->join('users', 'users.id = transaksi.pelanggan_id', 'left')
                ->whereIn('transaksi.id', array_column($riwayat, 'id'))
                ->findAll();
            $perId = array_column($baris, null, 'id');
            foreach ($riwayat as $r) {
                if (isset($perId[$r['id']])) {
                    $daftar[] = $perId[$r['id']] + ['jam' => $r['jam']];
                }
            }
        }

        return view('staff/scan', ['judul' => 'Scan Nota', 'riwayat' => $daftar]);
    }

    /** Dipanggil halaman scan lewat fetch(): kembalikan ringkasan pesanan sebagai JSON. */
    public function cari()
    {
        $kode = (string) $this->request->getGet('kode');
        $trx  = $this->cariKode($kode);
        if (! $trx) {
            $milikToko = (bool) preg_match('/^(TRX|AMB)-[A-Z0-9]+$/i', trim($kode));

            return $this->response->setJSON([
                'ok'    => false,
                'asing' => ! $milikToko,
                'pesan' => $milikToko ? 'Kode ' . strtoupper(trim($kode)) . ' tidak ditemukan.' : 'Kode QR tidak dikenali.',
            ]);
        }

        $data = $this->ambilPesanan((int) $trx['id']);
        $this->catatScan((int) $trx['id']);
        $t = $data['trx'];

        return $this->response->setJSON([
            'ok'        => true,
            'kode'      => $t['kode_transaksi'],
            'status'    => $t['status'],
            'label'     => status_label($t['status'], $t['metode'] ?? null),
            'pelanggan' => $t['pelanggan'] ?? 'Pembeli langsung',
            'metode'    => ($t['metode'] ?? 'antar') === 'ambil' ? 'Ambil di toko' : 'Diantar',
            'kodeAmbil' => ($t['metode'] ?? 'antar') === 'ambil' ? (string) ($t['kode_pengambilan'] ?? '') : '',
            'barang'    => array_map(static fn ($d) => [
                'nama'     => $d['nama'],
                'jumlah'   => (int) $d['jumlah'],
                'subtotal' => (float) $d['subtotal'],
            ], $data['detail']),
            'total'     => (float) $t['total'],
            'url'       => site_url('staff/pesanan/' . $t['id']) . '?scan=1',
        ]);
    }

    /** Kode diketik manual: langsung buka detail pesanan. */
    public function buka()
    {
        $kode = (string) $this->request->getGet('kode');
        $trx  = $this->cariKode($kode);
        if (! $trx) {
            return redirect()->to('/staff/scan')->with('errors', ['Kode "' . trim($kode) . '" tidak ditemukan. Periksa lagi tulisannya.']);
        }
        $this->catatScan((int) $trx['id']);

        return redirect()->to(site_url('staff/pesanan/' . $trx['id']) . '?scan=1');
    }

    /** Ubah status satu langkah, hanya kalau status sekarang sama dengan $dari. */
    private function ubahStatus(int $id, string $dari, string $ke)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || $trx['status'] !== $dari) {
            return $this->balik('staff/pesanan')->with('errors', ['Status pesanan sudah berubah, muat ulang halaman.']);
        }
        $trxModel->update($id, ['status' => $ke, 'kasir_id' => session()->get('user_id')]);

        return $this->balik('staff/pesanan')->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ': ' . status_label($ke, $trx['metode'] ?? null) . '.');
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
            return $this->balik('staff/pesanan')->with('errors', ['Pesanan tidak dapat diproses.']);
        }

        $db     = \Config\Database::connect();
        $detail = model(DetailTransaksiModel::class)->where('transaksi_id', $id)->findAll();

        // Cek stok semua item dulu sebelum ada yang diubah
        foreach ($detail as $d) {
            $p = $db->table('produk')->where('id', $d['produk_id'])->get()->getRowArray();
            if (! $p || $p['stok'] < $d['jumlah']) {
                return $this->balik('staff/pesanan')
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
            return $this->balik('staff/pesanan')->with('errors', ['Gagal memproses pesanan.']);
        }
        return $this->balik('staff/pesanan')
            ->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ' selesai, stok diperbarui.');
    }

    public function batal(int $id)
    {
        $trxModel = model(TransaksiModel::class);
        $trx      = $trxModel->find($id);
        if (! $trx || ! in_array($trx['status'], status_aktif(), true)) {
            return $this->balik('staff/pesanan')->with('errors', ['Pesanan tidak dapat dibatalkan.']);
        }
        $trxModel->update($id, ['status' => 'batal', 'kasir_id' => session()->get('user_id')]);
        return $this->balik('staff/pesanan')->with('success', 'Pesanan ' . $trx['kode_transaksi'] . ' dibatalkan.');
    }
}