<?php
namespace App\Controllers;

use App\Libraries\IngatSaya;
use App\Libraries\TokenReset;
use App\Models\UserModel;

class Auth extends BaseController
{
    /** Salah password sebanyak ini (per email) membuat akun dikunci sementara. */
    private const BATAS_SALAH = 5;
    private const MENIT_KUNCI = 15;
    /** Jeda minimal sebelum link reset boleh dikirim ulang (detik). */
    private const JEDA_KIRIM = 45;

    private function beranda(string $role): string
    {
        return $role === 'pelanggan' ? '/' : '/dashboard';
    }

    /** Catatan salah password per email (disimpan di cache, berlaku sama untuk email terdaftar maupun tidak). */
    private function kunciCache(string $email): string
    {
        return 'masuk_' . md5(strtolower(trim($email)));
    }

    /** Isi session setelah berhasil masuk, termasuk keranjang yang tersimpan di akun. */
    private function masukkan(array $user): void
    {
        $keranjang = json_decode((string) ($user['keranjang'] ?? ''), true);
        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'logged_in' => true,
            'keranjang' => is_array($keranjang) ? array_map('intval', $keranjang) : [],
        ]);
        model(UserModel::class)->update($user['id'], ['terakhir_masuk' => date('Y-m-d H:i:s')]);
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to($this->beranda((string) session()->get('role')));
        }
        if ($this->request->is('post')) {
            $rules = [
                'nama'       => 'required|min_length[3]|max_length[100]',
                'email'      => 'required|valid_email|max_length[100]|is_unique[users.email]',
                'password'   => 'required|min_length[8]|max_length[72]',
                'konfirmasi' => 'required|matches[password]',
            ];
            $pesan = [
                'nama'       => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 huruf.'],
                'email'      => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email belum lengkap, contoh: nama@gmail.com', 'is_unique' => 'Email ini sudah terdaftar. Silakan masuk.'],
                'password'   => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 8 karakter. Sekarang baru ' . mb_strlen((string) $this->request->getPost('password')) . '.'],
                'konfirmasi' => ['required' => 'Ulangi password.', 'matches' => 'Belum sama dengan password di atas.'],
            ];
            if (! $this->validate($rules, $pesan)) {
                return $this->balik('register')->withInput()->with('errors', $this->validator->getErrors());
            }

            $model = model(UserModel::class);
            $id    = $model->insert([
                'nama'     => trim((string) $this->request->getPost('nama')),
                'email'    => strtolower(trim((string) $this->request->getPost('email'))),
                'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'pelanggan', // pendaftaran umum selalu pelanggan
            ]);
            $tujuan = session()->get('redirect_url');
            $this->masukkan($model->find($id));
            session()->remove('redirect_url');

            return redirect()->to($tujuan ?: '/')->with('success', 'Akun dibuat. Selamat belanja!');
        }

        return view('auth/register', ['judul' => 'Daftar']);
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to($this->beranda((string) session()->get('role')));
        }

        if ($this->request->is('post')) {
            $email = strtolower(trim((string) $this->request->getPost('email')));

            // Batas kasar per alamat IP, supaya tidak bisa menebak banyak email sekaligus
            if (service('throttler')->check('login-' . md5($this->request->getIPAddress()), 20, MINUTE) === false) {
                return $this->balik('login')->withInput()->with('errors', ['Terlalu banyak percobaan dari jaringan ini. Tunggu satu menit.']);
            }

            $cache = cache();
            $kunci = $this->kunciCache($email);
            $catat = $cache->get($kunci) ?: ['gagal' => 0, 'sampai' => 0];
            if ($catat['sampai'] > time()) {
                return $this->balik('login')->withInput()->with('kunci_sampai', $catat['sampai']);
            }

            $user = $email !== '' ? model(UserModel::class)->where('email', $email)->first() : null;
            if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
                $catat['gagal']++;
                if ($catat['gagal'] >= self::BATAS_SALAH) {
                    $catat = ['gagal' => 0, 'sampai' => time() + self::MENIT_KUNCI * 60];
                    $cache->save($kunci, $catat, self::MENIT_KUNCI * 60);

                    return $this->balik('login')->withInput()->with('kunci_sampai', $catat['sampai']);
                }
                $cache->save($kunci, $catat, self::MENIT_KUNCI * 60);

                return $this->balik('login')->withInput()->with('salah_masuk', self::BATAS_SALAH - $catat['gagal']);
            }
            if ((int) ($user['aktif'] ?? 1) !== 1) {
                return $this->balik('login')->withInput()->with('errors', ['Akun ini sedang dinonaktifkan. Hubungi admin toko.']);
            }

            $cache->delete($kunci);
            $tujuan = session()->get('redirect_url');
            $this->masukkan($user);
            session()->remove('redirect_url');

            $respons = (int) ($user['wajib_ganti_password'] ?? 0) === 1
                ? redirect()->to('/akun/password')
                : redirect()->to($tujuan ?: $this->beranda($user['role']));

            // "Ingat saya": cookie berlaku 30 hari
            if ($this->request->getPost('ingat')) {
                $nilai = (new IngatSaya())->buat((int) $user['id']);
                $respons->setCookie(IngatSaya::COOKIE, $nilai, IngatSaya::HARI * 86400);
            }

            return $respons;
        }

        return view('auth/login', ['judul' => 'Masuk']);
    }

    public function logout()
    {
        (new IngatSaya())->lupakan($this->request->getCookie(IngatSaya::COOKIE));
        session()->destroy();

        return redirect()->to('/')->deleteCookie(IngatSaya::COOKIE);
    }

    /** Kirim email berisi link reset. Mengembalikan true kalau terkirim. */
    private function kirimLinkReset(array $user): bool
    {
        $token  = (new TokenReset())->buat((int) $user['id']);
        $tautan = site_url('reset-password/' . $token);
        log_message('notice', 'Link reset password dibuat untuk {email}', ['email' => $user['email']]);

        $email = service('email');
        $email->setTo($user['email']);
        if (! config('Email')->fromEmail) {
            $email->setFrom((string) config('Email')->SMTPUser, (string) toko('nama'));
        }
        $email->setSubject('Buat password baru - ' . toko('nama'));
        $email->setMailType('html');
        $email->setMessage(view('emails/reset_password', ['nama' => $user['nama'], 'tautan' => $tautan, 'menit' => TokenReset::MENIT]));
        $terkirim = $email->send(false);
        if (! $terkirim) {
            log_message('error', 'Email reset gagal dikirim: ' . strip_tags($email->printDebugger(['headers'])));
            // Tanpa pengaturan email (misalnya di laptop sendiri), link ditampilkan di layar HANYA saat development
            if (ENVIRONMENT === 'development') {
                session()->setFlashdata('link_reset', $tautan);
            }
        }

        return $terkirim;
    }

    public function lupa()
    {
        if ($this->request->is('post')) {
            if (! $this->validate(['email' => 'required|valid_email'], ['email' => ['required' => 'Isi email akun Anda.', 'valid_email' => 'Format email belum benar, contoh: nama@gmail.com']])) {
                return $this->balik('lupa-password')->withInput()->with('errors', $this->validator->getErrors());
            }
            $email = strtolower(trim((string) $this->request->getPost('email')));
            $user  = model(UserModel::class)->where('email', $email)->first();
            if ($user) {
                $this->kirimLinkReset($user);
            }
            // Tampilan sama untuk email terdaftar maupun tidak, supaya email orang lain tidak bisa ditebak
            session()->set(['reset_email' => $email, 'reset_kirim' => time()]);

            return redirect()->to('/lupa-password/terkirim');
        }

        return view('auth/lupa_password', ['judul' => 'Lupa password']);
    }

    /** Halaman "Cek email Anda". */
    public function terkirim()
    {
        $email = (string) session()->get('reset_email');
        if ($email === '') {
            return redirect()->to('/lupa-password');
        }
        [$nama, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $samar = mb_substr($nama, 0, 2) . str_repeat('*', max(3, mb_strlen($nama) - 2)) . '@' . $domain;

        return view('auth/lupa_terkirim', [
            'judul'  => 'Cek email',
            'samar'  => $samar,
            'domain' => strtolower($domain),
            'sisa'   => max(0, self::JEDA_KIRIM - (time() - (int) session()->get('reset_kirim'))),
        ]);
    }

    public function kirimUlang()
    {
        $email = (string) session()->get('reset_email');
        if ($email === '') {
            return redirect()->to('/lupa-password');
        }
        if (time() - (int) session()->get('reset_kirim') < self::JEDA_KIRIM) {
            return redirect()->to('/lupa-password/terkirim');
        }
        $user = model(UserModel::class)->where('email', $email)->first();
        if ($user) {
            $this->kirimLinkReset($user);
        }
        session()->set('reset_kirim', time());

        return redirect()->to('/lupa-password/terkirim')->with('success', 'Link reset dikirim ulang.');
    }

    public function reset(string $token)
    {
        $lib = new TokenReset();
        $row = $lib->cari($token);
        if (! $row) {
            return redirect()->to('/lupa-password')
                ->with('errors', ['Link reset tidak valid atau sudah kedaluwarsa. Silakan minta yang baru.']);
        }
        $user = model(UserModel::class)->find($row['user_id']);

        if ($this->request->is('post')) {
            $rules = [
                'password'   => 'required|min_length[8]|max_length[72]',
                'konfirmasi' => 'required|matches[password]',
            ];
            $pesan = [
                'password'   => ['required' => 'Password baru wajib diisi.', 'min_length' => 'Password baru minimal 8 karakter.'],
                'konfirmasi' => ['required' => 'Ulangi password baru.', 'matches' => 'Kedua password belum sama.'],
            ];
            if (! $this->validate($rules, $pesan)) {
                return redirect()->to(current_url())->with('errors', $this->validator->getErrors());
            }
            $baru = (string) $this->request->getPost('password');
            if ($user && password_verify($baru, $user['password'])) {
                return redirect()->to(current_url())->with('errors', ['password' => 'Password baru harus berbeda dari password lama.']);
            }

            model(UserModel::class)->update($row['user_id'], [
                'password'             => password_hash($baru, PASSWORD_DEFAULT),
                'password_diganti'     => date('Y-m-d H:i:s'),
                'wajib_ganti_password' => 0,
            ]);
            $lib->tandaiDipakai((int) $row['id']);
            (new IngatSaya())->lupakanSemua((int) $row['user_id']); // semua perangkat harus masuk ulang
            cache()->delete($this->kunciCache((string) ($user['email'] ?? '')));

            return redirect()->to('/login')->with('success', 'Password baru tersimpan. Silakan masuk.');
        }

        return view('auth/reset_password', ['judul' => 'Buat password baru', 'token' => $token, 'email' => $user['email'] ?? '']);
    }
}