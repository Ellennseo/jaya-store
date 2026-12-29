<?php
namespace App\Controllers;

use App\Models\AlamatModel;
use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;

class Keranjang extends BaseController
{
    /** Simpan keranjang di session dan di akun, supaya tetap ada setelah keluar lalu masuk lagi. */
    private function simpan(array $keranjang): void
    {
        $keranjang = array_filter($keranjang, static fn ($n) => (int) $n > 0);
        session()->set('keranjang', $keranjang);
        model(UserModel::class)->update((int) session()->get('user_id'), ['keranjang' => $keranjang ? json_encode($keranjang) : null]);
    }

    /** Isi keranjang beserta data produk terbaru. Produk yang sudah tidak dijual dibuang. */
    private function isiKeranjang(): array
    {
        $keranjang = session()->get('keranjang') ?? [];
        if (! $keranjang) {
            return [[], 0];
        }
        $produk = model(ProdukModel::class)->whereIn('id', array_keys($keranjang))->where('aktif', 1)->findAll();
        $items  = [];
        $total  = 0;
        foreach ($produk as $p) {
            $jumlah   = (int) $keranjang[$p['id']];
            $subtotal = $jumlah * (float) $p['harga'];
            $items[]  = ['produk' => $p, 'jumlah' => $jumlah, 'subtotal' => $subtotal];
            $total   += $subtotal;
        }
        if (count($produk) < count($keranjang)) {
            $this->simpan(array_intersect_key($keranjang, array_column($produk, null, 'id')));
        }

        return [$items, $total];
    }

    public function index()
    {
        [$items, $total] = $this->isiKeranjang();

        // Untuk keranjang kosong: produk yang paling sering dibeli
        $sering = [];
        if (! $items) {
            $sering = model(ProdukModel::class)
                ->select('produk.*, kategori.nama AS kategori, COALESCE(SUM(detail_transaksi.jumlah), 0) AS terjual')
                ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
                ->join('detail_transaksi', 'detail_transaksi.produk_id = produk.id', 'left')
                ->where('produk.aktif', 1)->where('produk.stok >', 0)
                ->groupBy('produk.id, kategori.nama')
                ->orderBy('terjual', 'DESC')->orderBy('produk.nama')
                ->limit(3)->findAll();
        }

        return view('keranjang', ['judul' => 'Keranjang', 'items' => $items, 'total' => $total, 'sering' => $sering]);
    }

    /** Tolak pesanan baru kalau toko sedang tutup sementara. */
    private function tokoTutup()
    {
        return toko_status()['bisa_pesan'] ? null
            : $this->balik('keranjang')->with('errors', ['Toko sedang tutup sementara. Pesanan belum bisa dibuat.']);
    }

    /** Tambah satu produk ke keranjang (POST jumlah), dipakai halaman detail produk. */
    public function tambah(int $id)
    {
        $kembali = $this->alamatKatalog();
        if (! $this->request->is('post')) {
            return redirect()->to(site_url('produk/' . $id));
        }
        if ($tutup = $this->tokoTutup()) {
            return $tutup;
        }

        $produk = model(ProdukModel::class)->where('aktif', 1)->find($id);
        if (! $produk || $produk['stok'] < 1) {
            return redirect()->to($kembali)->with('errors', ['Produk tidak tersedia.']);
        }

        $jumlah    = max(1, (int) $this->request->getPost('jumlah'));
        $keranjang = session()->get('keranjang') ?? [];
        $sudah     = (int) ($keranjang[$id] ?? 0);
        $sisa      = (int) $produk['stok'] - $sudah;

        if ($jumlah > $sisa) {
            $pesan = $sudah > 0
                ? 'Stok ' . $produk['nama'] . ' tinggal ' . $produk['stok'] . ' dan ' . $sudah . ' sudah ada di keranjang. Paling banyak bisa ditambah ' . max(0, $sisa) . ' lagi.'
                : 'Stok ' . $produk['nama'] . ' tinggal ' . $produk['stok'] . '.';

            return redirect()->to($kembali)->with('errors', [$pesan]);
        }

        $keranjang[$id] = $sudah + $jumlah;
        $this->simpan($keranjang);

        return redirect()->to($kembali)->with('ditambah', $jumlah . '× ' . $produk['nama'] . ' masuk keranjang');
    }

    /**
     * Masukkan beberapa produk sekaligus dari katalog (POST jumlah[produk_id] = jumlah).
     * Kalau ada satu saja yang melebihi stok, tidak ada yang dimasukkan; pilihan di browser tetap tersimpan
     * supaya pembeli cukup membetulkan jumlahnya.
     */
    public function tambahBanyak()
    {
        $katalog = $this->alamatKatalog();
        if (! $this->request->is('post')) {
            return redirect()->to($katalog);   // misalnya kembali dari halaman masuk
        }
        if ($tutup = $this->tokoTutup()) {
            return $tutup;
        }

        $pilihan = [];
        foreach ((array) $this->request->getPost('jumlah') as $id => $n) {
            if (ctype_digit((string) $id) && (int) $n > 0) {
                $pilihan[(int) $id] = (int) $n;
            }
        }
        if (! $pilihan) {
            return redirect()->to($katalog)->with('errors', ['Belum ada produk yang dipilih.']);
        }

        $produk    = model(ProdukModel::class)->whereIn('id', array_keys($pilihan))->where('aktif', 1)->findAll();
        $keranjang = session()->get('keranjang') ?? [];
        $masuk     = [];
        $salah     = [];

        foreach ($produk as $p) {
            $id    = (int) $p['id'];
            $sudah = (int) ($keranjang[$id] ?? 0);
            $sisa  = (int) $p['stok'] - $sudah;
            if ($pilihan[$id] > $sisa) {
                $salah[] = $sisa > 0
                    ? $p['nama'] . ': paling banyak ' . $sisa . ' lagi (stok ' . $p['stok'] . ', di keranjang ' . $sudah . ').'
                    : $p['nama'] . ': stok habis atau semuanya sudah di keranjang.';
            } else {
                $masuk[$id] = $pilihan[$id];
            }
        }
        if (count($produk) < count($pilihan)) {
            $salah[] = 'Ada produk yang sudah tidak dijual lagi. Muat ulang halaman.';
        }
        if ($salah) {
            return redirect()->to($katalog)->with('errors', $salah);
        }

        foreach ($masuk as $id => $n) {
            $keranjang[$id] = (int) ($keranjang[$id] ?? 0) + $n;
        }
        $this->simpan($keranjang);

        return redirect()->to($katalog)
            ->with('ditambah', count($masuk) . ' produk (' . array_sum($masuk) . ' barang) masuk keranjang');
    }

    /** Alamat halaman sebelumnya (katalog dengan kata pencarian, atau detail produk), atau beranda. */
    private function alamatKatalog(): string
    {
        $sebelum = $this->asal('/');

        return (str_contains($sebelum, '/keranjang') || str_contains($sebelum, '/login')) ? site_url('/') : $sebelum;
    }

    /**
     * Ubah jumlah dari halaman keranjang. Tombol - dan + mengirim ubah=-1 / ubah=1,
     * mengetik angka lalu Enter (atau pindah kolom) mengirim ubah=0.
     */
    public function ubah(int $id)
    {
        $produk    = model(ProdukModel::class)->find($id);
        $keranjang = session()->get('keranjang') ?? [];

        if (! $produk || ! isset($keranjang[$id])) {
            return redirect()->to('/keranjang');
        }

        $geser  = max(-1, min(1, (int) $this->request->getPost('ubah')));
        $jumlah = (int) $this->request->getPost('jumlah') + $geser;

        if ($jumlah < 1) {
            return $this->buang($keranjang, $id, $produk['nama']);
        }
        if ($jumlah > $produk['stok']) {
            // Jumlah yang diketik melebihi stok: isi dengan jumlah terbanyak yang tersedia
            $keranjang[$id] = (int) $produk['stok'];
            $this->simpan($keranjang);

            return redirect()->to('/keranjang#item-' . $id)
                ->with('errors', ['Stok ' . $produk['nama'] . ' tinggal ' . $produk['stok'] . ', jadi jumlahnya diisi ' . $produk['stok'] . '.']);
        }

        $keranjang[$id] = $jumlah;
        $this->simpan($keranjang);

        return redirect()->to('/keranjang#item-' . $id);
    }

    public function hapus(int $id)
    {
        $keranjang = session()->get('keranjang') ?? [];
        if (! isset($keranjang[$id])) {
            return redirect()->to('/keranjang');
        }
        $produk = model(ProdukModel::class)->find($id);

        return $this->buang($keranjang, $id, $produk['nama'] ?? 'Produk');
    }

    /** Keluarkan satu produk, lalu simpan datanya sebentar supaya bisa diurungkan. */
    private function buang(array $keranjang, int $id, string $nama)
    {
        $jumlah = (int) $keranjang[$id];
        unset($keranjang[$id]);
        $this->simpan($keranjang);

        return redirect()->to('/keranjang')
            ->with('terhapus', ['id' => $id, 'jumlah' => $jumlah, 'nama' => $nama]);
    }

    /** POST keranjang/urungkan: kembalikan produk yang baru saja dihapus. */
    public function urungkan()
    {
        $id     = (int) $this->request->getPost('produk_id');
        $jumlah = max(1, (int) $this->request->getPost('jumlah'));
        $produk = model(ProdukModel::class)->where('aktif', 1)->find($id);
        if (! $produk) {
            return redirect()->to('/keranjang');
        }

        $keranjang = session()->get('keranjang') ?? [];
        $baru      = min((int) $produk['stok'], (int) ($keranjang[$id] ?? 0) + $jumlah);
        if ($baru < 1) {
            return redirect()->to('/keranjang')->with('errors', ['Stok ' . $produk['nama'] . ' sudah habis.']);
        }

        $keranjang[$id] = $baru;
        $this->simpan($keranjang);

        return redirect()->to('/keranjang#item-' . $id)->with('success', $produk['nama'] . ' dikembalikan ke keranjang.');
    }

    /** POST keranjang/kosongkan: hapus semua isi keranjang. */
    public function kosongkan()
    {
        $this->simpan([]);

        return redirect()->to('/keranjang')->with('success', 'Keranjang sudah dikosongkan.');
    }

    /** GET keranjang/checkout: form cara terima, data penerima, dan ringkasan. */
    public function form()
    {
        [$items, $total] = $this->isiKeranjang();
        if (! $items) {
            return redirect()->to('/keranjang')->with('errors', ['Keranjang masih kosong.']);
        }

        $uid  = (int) session()->get('user_id');
        $user = model(UserModel::class)->find($uid);

        return view('checkout', [
            'judul'   => 'Checkout',
            'items'   => $items,
            'total'   => $total,
            'ongkir'  => toko_ongkir($total),
            'antar'   => toko_antar(),
            'user'    => $user,
            'alamat'  => model(AlamatModel::class)->where('user_id', $uid)->orderBy('utama', 'DESC')->orderBy('id')->findAll(),
        ]);
    }

    /** POST keranjang/checkout: periksa lalu simpan pesanan. */
    public function checkout()
    {
        [$items, $total] = $this->isiKeranjang();
        if (! $items) {
            return redirect()->to('/keranjang')->with('errors', ['Keranjang masih kosong.']);
        }
        if (! toko_status()['bisa_pesan']) {
            return redirect()->to('/keranjang')->with('errors', ['Toko sedang tutup sementara. Pesanan belum bisa dibuat.']);
        }

        $metode = (string) $this->request->getPost('metode');
        if ($metode === 'antar' && ! toko_antar()) {
            return $this->balik('keranjang')->withInput()->with('errors', ['Pengantaran sedang libur. Pilih Ambil di toko.']);
        }

        $rules = [
            'metode'         => 'required|in_list[antar,ambil]',
            'nama_penerima'  => 'required|max_length[100]',
            'no_hp'          => 'required|min_length[9]|max_length[16]',
            'catatan'        => 'permit_empty|max_length[255]',
            'uang_disiapkan' => 'permit_empty|numeric|greater_than[0]',
        ];
        if ($metode === 'antar') {
            $rules['alamat'] = 'required|min_length[10]|max_length[500]';
        }
        $pesan = [
            'metode'         => ['required' => 'Pilih cara menerima pesanan.', 'in_list' => 'Cara menerima tidak valid.'],
            'nama_penerima'  => ['required' => 'Nama penerima wajib diisi.'],
            'no_hp'          => ['required' => 'Nomor HP wajib diisi.', 'min_length' => 'Nomor HP minimal 9 digit.'],
            'alamat'         => ['required' => 'Alamat wajib diisi kalau pesanan diantar.', 'min_length' => 'Alamat terlalu singkat, tulis lebih lengkap.'],
            'uang_disiapkan' => ['numeric' => 'Uang yang disiapkan harus berupa angka.'],
        ];
        $uang = preg_replace('/\D+/', '', (string) $this->request->getPost('uang_disiapkan'));
        $this->request->setGlobal('post', array_merge($this->request->getPost(), ['uang_disiapkan' => $uang]));
        if (! $this->validate($rules, $pesan)) {
            return $this->balik('keranjang')->withInput()->with('errors', $this->validator->getErrors());
        }

        $noHp = trim((string) $this->request->getPost('no_hp'));
        if (! preg_match('/^[0-9+ \-]{9,16}$/', $noHp)) {
            return $this->balik('keranjang')->withInput()->with('errors', ['no_hp' => 'Format nomor HP tidak valid.']);
        }

        $ongkir     = $metode === 'antar' ? toko_ongkir($total) : 0;
        $totalBayar = $total + $ongkir;
        $uang       = $uang === '' ? null : (float) $uang;
        if ($uang !== null && $uang < $totalBayar) {
            return $this->balik('keranjang')->withInput()->with('errors', ['uang_disiapkan' => 'Uang yang disiapkan kurang dari total bayar ' . rupiah($totalBayar) . '.']);
        }

        // Cek stok sekali lagi sebelum menyimpan
        foreach ($items as $it) {
            if ($it['jumlah'] > $it['produk']['stok']) {
                return redirect()->to('/keranjang')->with('errors', ['Stok ' . $it['produk']['nama'] . ' tinggal ' . $it['produk']['stok'] . '. Kurangi jumlahnya dulu.']);
            }
        }

        $alamat = $metode === 'antar' ? trim((string) $this->request->getPost('alamat')) : null;
        $db     = \Config\Database::connect();
        $db->transStart();

        $trx = model(TransaksiModel::class);
        $trx->insert([
            'kode_transaksi'   => 'TRX-' . date('ymdHis') . random_int(10, 99),
            'pelanggan_id'     => session()->get('user_id'),
            'tanggal'          => date('Y-m-d H:i:s'),
            'metode'           => $metode,
            'nama_penerima'    => trim((string) $this->request->getPost('nama_penerima')),
            'no_hp'            => $noHp,
            'alamat'           => $alamat,
            'catatan'          => trim((string) $this->request->getPost('catatan')) ?: null,
            'ongkir'           => $ongkir,
            'uang_disiapkan'   => $uang,
            'kode_pengambilan' => $metode === 'ambil' ? $this->buatKodePengambilan() : null,
            'metode_bayar'     => 'COD',
            'total'            => $totalBayar,
            'status'           => 'dipesan',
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

        // Simpan nomor HP dan alamat baru ke akun supaya checkout berikutnya terisi otomatis
        $uid  = (int) session()->get('user_id');
        $user = model(UserModel::class)->find($uid);
        if (empty($user['no_hp'])) {
            model(UserModel::class)->update($uid, ['no_hp' => $noHp]);
        }
        if ($alamat && $this->request->getPost('simpan_alamat')) {
            $am  = model(AlamatModel::class);
            $ada = $am->where('user_id', $uid)->where('isi', $alamat)->countAllResults();
            if (! $ada) {
                $pertama = $am->where('user_id', $uid)->countAllResults() === 0;
                $am->insert(['user_id' => $uid, 'label' => $pertama ? 'Rumah' : 'Alamat ' . date('d/m'), 'isi' => $alamat, 'utama' => $pertama ? 1 : 0]);
            }
        }

        $this->simpan([]);

        return redirect()->to('/pesanan/berhasil/' . $idTrx);
    }

    private function buatKodePengambilan(): string
    {
        // Tanpa huruf/angka yang mirip (0, O, 1, I) supaya mudah dibaca kasir
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $kode = 'AMB-';
            for ($i = 0; $i < 4; $i++) {
                $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
            $ada = model(TransaksiModel::class)->where('kode_pengambilan', $kode)->countAllResults();
        } while ($ada > 0);

        return $kode;
    }
}