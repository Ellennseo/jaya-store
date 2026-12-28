<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\IngatSaya;
use App\Models\UserModel;

/** Pengaturan Toko (admin): data toko dan akun kasir. */
class Toko extends BaseController
{
    public function index()
    {
        return view('admin/toko/data', ['judul' => 'Pengaturan Toko', 'toko' => toko()]);
    }

    /** POST admin/toko: simpan data toko. */
    public function simpan()
    {
        $rules = [
            'nama'          => 'required|max_length[60]',
            'wa'            => 'required|regex_match[/^[0-9+ \-]{9,18}$/]',
            'alamat'        => 'required|min_length[10]|max_length[300]',
            'jam_buka'      => 'required|regex_match[/^\d{2}:\d{2}$/]',
            'jam_tutup'     => 'required|regex_match[/^\d{2}:\d{2}$/]',
            'ongkir'        => 'required|is_natural|less_than_equal_to[1000000]',
            'jarak_maks'    => 'required|is_natural_no_zero|less_than_equal_to[100]',
            'gratis_ongkir' => 'permit_empty|is_natural',
        ];
        $pesan = [
            'nama'       => ['required' => 'Nama toko wajib diisi.'],
            'wa'         => ['required' => 'Nomor WhatsApp wajib diisi.', 'regex_match' => 'Nomor WhatsApp hanya boleh angka, 9 sampai 18 digit.'],
            'alamat'     => ['required' => 'Alamat toko wajib diisi.', 'min_length' => 'Alamat terlalu singkat.'],
            'jam_buka'   => ['required' => 'Isi jam buka.', 'regex_match' => 'Format jam buka 07:00.'],
            'jam_tutup'  => ['required' => 'Isi jam tutup.', 'regex_match' => 'Format jam tutup 21:00.'],
            'ongkir'     => ['required' => 'Isi ongkir (boleh 0).', 'is_natural' => 'Ongkir harus angka.'],
            'jarak_maks' => ['required' => 'Isi jarak terjauh.', 'is_natural_no_zero' => 'Jarak terjauh minimal 1 km.'],
            'gratis_ongkir' => ['is_natural' => 'Batas gratis ongkir harus angka.'],
        ];
        $post = $this->request->getPost();
        foreach (['ongkir', 'gratis_ongkir'] as $k) {
            $post[$k] = preg_replace('/\D+/', '', (string) ($post[$k] ?? ''));
        }
        $this->request->setGlobal('post', $post);
        if (! $this->validate($rules, $pesan)) {
            return $this->balik('admin/toko')->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($post['jam_tutup'] <= $post['jam_buka']) {
            return $this->balik('admin/toko')->withInput()->with('errors', ['jam_tutup' => 'Jam tutup harus lebih akhir dari jam buka.']);
        }
        $hari = array_values(array_intersect(['1', '2', '3', '4', '5', '6', '7'], (array) ($post['hari'] ?? [])));
        if (! $hari) {
            return $this->balik('admin/toko')->withInput()->with('errors', ['hari' => 'Pilih minimal satu hari buka.']);
        }

        toko_simpan([
            'nama'            => trim($post['nama']),
            'wa'              => nomor_wa($post['wa']),
            'alamat'          => trim($post['alamat']),
            'jam_buka'        => $post['jam_buka'],
            'jam_tutup'       => $post['jam_tutup'],
            'hari_buka'       => implode(',', $hari),
            'tutup_sementara' => ($post['tutup_sementara'] ?? '0') === '1' ? '1' : '0',
            'ongkir'          => (string) (int) $post['ongkir'],
            'jarak_maks'      => (string) (int) $post['jarak_maks'],
            'gratis_ongkir'   => (string) (int) ($post['gratis_ongkir'] ?: 0),
            'terima_antar'    => ($post['terima_antar'] ?? '1') === '1' ? '1' : '0',
        ]);

        return redirect()->to('/admin/toko')->with('success', 'Data toko disimpan. Katalog, nota, dan pesan WhatsApp ikut berubah.');
    }

    /* ---------------- akun kasir ---------------- */

    public function kasir()
    {
        $akun = model(UserModel::class)->whereIn('role', ['kasir', 'admin', 'pemilik'])
            ->orderBy("FIELD(role, 'pemilik', 'admin', 'kasir')", '', false)->orderBy('aktif', 'DESC')->orderBy('nama')->findAll();

        return view('admin/toko/kasir', ['judul' => 'Akun kasir', 'akun' => $akun, 'saran' => $this->sandiSementara()]);
    }

    /** Password sementara yang mudah dibaca, misalnya JayaKasir47. */
    private function sandiSementara(): string
    {
        return 'Jaya' . ['Kasir', 'Toko', 'Sembako', 'Beras', 'Minyak'][random_int(0, 4)] . random_int(10, 99);
    }

    public function kasirTambah()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[kasir,admin]',
        ];
        $pesan = [
            'nama'     => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 huruf.'],
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email belum benar.', 'is_unique' => 'Email ini sudah dipakai akun lain.'],
            'password' => ['required' => 'Isi password sementara.', 'min_length' => 'Password sementara minimal 8 karakter.'],
            'role'     => ['required' => 'Pilih peran.', 'in_list' => 'Peran tidak valid.'],
        ];
        if (! $this->validate($rules, $pesan)) {
            return $this->balik('admin/toko')->withInput()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->insert([
            'nama'                 => trim((string) $this->request->getPost('nama')),
            'email'                => strtolower(trim((string) $this->request->getPost('email'))),
            'password'             => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'                 => $this->request->getPost('role'),
            'wajib_ganti_password' => 1,
            'aktif'                => 1,
        ]);

        return redirect()->to('/admin/toko/kasir')->with('success', 'Akun ' . $this->request->getPost('nama') . ' dibuat. Ia wajib mengganti password saat pertama kali masuk.');
    }

    /** Akun petugas yang boleh diubah dari halaman ini (bukan pelanggan). */
    private function akunPetugas(int $id): ?array
    {
        $u = model(UserModel::class)->find($id);

        return $u && in_array($u['role'], ['kasir', 'admin', 'pemilik'], true) ? $u : null;
    }

    public function kasirUbah(int $id)
    {
        $u = $this->akunPetugas($id);
        if (! $u) {
            return redirect()->to('/admin/toko/kasir')->with('errors', ['Akun tidak ditemukan.']);
        }
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[users.email,id,$id]",
        ];
        $data = ['nama' => trim((string) $this->request->getPost('nama')), 'email' => strtolower(trim((string) $this->request->getPost('email')))];
        // Peran pemilik tidak bisa diubah dari sini; admin tidak bisa menurunkan perannya sendiri
        if ($u['role'] !== 'pemilik' && $id !== (int) session()->get('user_id')) {
            $rules['role'] = 'required|in_list[kasir,admin]';
            $data['role']  = $this->request->getPost('role');
        }
        if (! $this->validate($rules, ['email' => ['is_unique' => 'Email ini sudah dipakai akun lain.', 'valid_email' => 'Format email belum benar.']])) {
            return redirect()->to('/admin/toko/kasir')->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->update($id, $data);

        return redirect()->to('/admin/toko/kasir')->with('success', 'Akun ' . $data['nama'] . ' diperbarui.');
    }

    /** Buat password sementara baru, tampilkan sekali ke admin untuk diberikan langsung. */
    public function kasirReset(int $id)
    {
        $u = $this->akunPetugas($id);
        if (! $u || $u['role'] === 'pemilik') {
            return redirect()->to('/admin/toko/kasir')->with('errors', ['Password akun ini tidak bisa direset dari sini.']);
        }
        $sandi = $this->sandiSementara();
        model(UserModel::class)->update($id, ['password' => password_hash($sandi, PASSWORD_DEFAULT), 'wajib_ganti_password' => 1]);
        (new IngatSaya())->lupakanSemua($id);

        return redirect()->to('/admin/toko/kasir')->with('sandi_baru', ['nama' => $u['nama'], 'email' => $u['email'], 'sandi' => $sandi]);
    }

    public function kasirAktif(int $id)
    {
        $u = $this->akunPetugas($id);
        if (! $u) {
            return redirect()->to('/admin/toko/kasir')->with('errors', ['Akun tidak ditemukan.']);
        }
        if ($u['role'] === 'pemilik' || $id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/toko/kasir')->with('errors', ['Akun pemilik toko dan akun Anda sendiri tidak bisa dinonaktifkan.']);
        }
        $aktif = (int) $u['aktif'] === 1 ? 0 : 1;
        model(UserModel::class)->update($id, ['aktif' => $aktif]);
        if (! $aktif) {
            (new IngatSaya())->lupakanSemua($id);
        }

        return redirect()->to('/admin/toko/kasir')->with('success', 'Akun ' . $u['nama'] . ($aktif ? ' diaktifkan lagi.' : ' dinonaktifkan. Riwayat pesanannya tetap tersimpan.'));
    }

    /* ---------------- balasan otomatis WhatsApp Business ---------------- */

    /** Panduan dan teks siap salin untuk WhatsApp Business (gratis), terisi data toko yang asli. */
    public function whatsapp()
    {
        $t     = toko();
        $web   = preg_replace('#^https?://#', '', rtrim(base_url(), '/'));
        $jam   = jam_titik($t['jam_buka']) . '–' . jam_titik($t['jam_tutup']);
        $hari  = toko_hari() === 'Buka setiap hari' ? 'setiap hari' : strtolower(substr(toko_hari(), 5));
        $peta  = 'https://maps.google.com/?q=' . rawurlencode($t['alamat']);
        $antar = toko_antar()
            ? 'Bisa diantar 🛵 Ongkir ' . rupiah($t['ongkir']) . ', jarak maksimal ' . (int) $t['jarak_maks'] . ' km dari toko.' . ((int) $t['gratis_ongkir'] > 0 ? "\nGratis ongkir untuk belanja mulai " . rupiah($t['gratis_ongkir']) . '.' : '') . "\nKalau ambil sendiri di toko, gratis."
            : 'Mohon maaf, pengantaran sedang libur 🙏 Pesanan bisa diambil langsung di toko.';
        $nama  = $t['nama'];
        $balasan = [
            ['jam', '"Buka jam berapa?"', "$nama buka $hari pukul $jam 🕖\nDi luar jam itu, pesanan tetap bisa dibuat di $web dan diproses saat toko buka."],
            ['alamat', '"Lokasinya di mana?"', "Alamat kami: {$t['alamat']}.\nLokasi di peta: $peta"],
            ['pesan', '"Cara pesannya gimana?"', "Cara pesan:\n1. Buka $web lalu daftar/masuk\n2. Pilih barang, tekan Tambah\n3. Buka Keranjang, lalu Checkout\n4. Pilih Diantar atau Ambil di toko\n5. Tekan Pesan sekarang ✅\nBayarnya tunai di tempat (COD)."],
            ['harga', '"Beras berapa?", "Ada minyak?"', "Harga dan stok selalu terbaru di website, langsung dari kasir:\n$web\nKetik nama barangnya di kolom cari 🔍"],
            ['ongkir', '"Bisa antar?"', $antar],
            ['bayar', '"Bisa transfer/QRIS?"', "Pembayaran tunai di tempat (COD):\n• Diantar: bayar ke kurir saat barang sampai\n• Ambil di toko: bayar di kasir"],
            ['status', '"Pesanan saya sampai mana?"', "Cek di $web → Pesanan Saya.\nAtau kirim nomor pesanannya (contoh: TRX-2612281523), nanti kami cekkan 🙏"],
            ['ambil', '"Ambil di toko gimana?"', "1. Tunggu status \"Siap diambil\"\n2. Tunjukkan kode ambil atau kode QR di nota ke kasir\n3. Bayar di kasir, barang langsung dibawa ✅"],
            ['batal', '"Mau batal / ganti pesanan"', "Pesanan yang belum diproses bisa dibatalkan sendiri di Pesanan Saya → Detail → Batalkan.\nKalau sudah diproses, kirim nomor pesanannya ke sini, kami bantu."],
            ['habis', '"Kapan ada lagi?"', "Mohon maaf, barangnya sedang habis 🙏 Biasanya diisi ulang dalam 1–3 hari.\nStok terbaru selalu tampil di $web."],
            ['akun', '"Lupa password"', "Buka halaman Masuk → \"Lupa password?\" → masukkan email. Link password baru dikirim ke email (cek juga folder Spam).\nAkun terkunci? Tunggu 15 menit lalu coba lagi."],
            ['komplain', '"Barangnya rusak / kurang"', 'Mohon maaf atas kekurangannya 🙏 Boleh kirim nomor pesanan + foto barangnya? Kami cek dan bantu ganti secepatnya.'],
            ['grosir', '"Mau beli banyak"', 'Untuk pembelian jumlah banyak, sebutkan barang dan jumlahnya ya. Nanti kami cekkan stok dan harganya 🙏'],
            ['makasih', 'Penutup percakapan', "Terima kasih sudah belanja di $nama 🙏 Ditunggu pesanan berikutnya!"],
        ];
        $sambutan = "Halo, selamat datang di $nama 🙏\nToko sembako di {$t['alamat']}.\n\nCek harga & stok terbaru, lalu pesan langsung di:\n$web\n\n✅ Bayar di tempat (COD)\n✅ Ambil di toko gratis"
            . (toko_antar() ? ', atau diantar ' . rupiah($t['ongkir']) . ' (maks. ' . (int) $t['jarak_maks'] . ' km)' : '') . "\n🕖 Buka $hari $jam\n\nAda yang bisa kami bantu? Ketik pertanyaannya ya.";
        $luarJam = "Terima kasih sudah menghubungi $nama 🙏\nToko sedang tutup. Kami buka lagi pukul " . jam_titik($t['jam_buka']) . ".\n\nPesanan tetap bisa dibuat di website kapan saja:\n$web\nPesanan diproses begitu toko buka.";

        return view('admin/toko/whatsapp', [
            'judul'    => 'Balasan WhatsApp',
            'balasan'  => $balasan,
            'sambutan' => $sambutan,
            'luarJam'  => $luarJam,
            'jadwal'   => jam_titik($t['jam_tutup']) . '–' . jam_titik($t['jam_buka']),
        ]);
    }
}