<?php
namespace App\Controllers;

use App\Libraries\IngatSaya;
use App\Libraries\TokenReset;
use App\Models\UserModel;

class Auth extends BaseController
{
    private function beranda(string $role): string
    {
        return $role === 'pelanggan' ? '/' : '/dashboard';
    }

    public function register()
    {
        if ($this->request->is('post')) {
            $rules = [
                'nama'       => 'required|min_length[3]|max_length[100]',
                'email'      => 'required|valid_email|is_unique[users.email]',
                'password'   => 'required|min_length[8]',
                'konfirmasi' => 'required|matches[password]',
            ];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            model(UserModel::class)->insert([
                'nama'     => $this->request->getPost('nama'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'pelanggan', // registrasi publik selalu pelanggan
            ]);
            return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
        }
        return view('auth/register');
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to($this->beranda((string) session()->get('role')));
        }

        if ($this->request->is('post')) {
            // Batasi tebak-tebakan password: 5 percobaan per menit per alamat IP
            $throttler = service('throttler');
            if ($throttler->check('login-' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
                return redirect()->back()->withInput()->with('errors', [
                    'Terlalu banyak percobaan login. Tunggu ' . max(1, $throttler->getTokenTime()) . ' detik lalu coba lagi.',
                ]);
            }

            $user = model(UserModel::class)
                ->where('email', $this->request->getPost('email'))
                ->first();

            if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
                return redirect()->back()->withInput()->with('errors', ['Email atau password salah.']);
            }

            $tujuan = session()->get('redirect_url');
            session()->regenerate();
            session()->set([
                'user_id'   => $user['id'],
                'nama'      => $user['nama'],
                'role'      => $user['role'],
                'logged_in' => true,
            ]);
            session()->remove('redirect_url');

            $respons = redirect()->to($tujuan ?: $this->beranda($user['role']));

            // "Ingat saya": cookie berlaku 30 hari
            if ($this->request->getPost('ingat')) {
                $nilai = (new IngatSaya())->buat((int) $user['id']);
                $respons->setCookie(IngatSaya::COOKIE, $nilai, IngatSaya::HARI * 86400);
            }
            return $respons;
        }
        return view('auth/login');
    }

    public function logout()
    {
        (new IngatSaya())->lupakan($this->request->getCookie(IngatSaya::COOKIE));
        session()->destroy();

        return redirect()->to('/')->deleteCookie(IngatSaya::COOKIE);
    }

    public function lupa()
    {
        if ($this->request->is('post')) {
            if (! $this->validate(['email' => 'required|valid_email'])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $user    = model(UserModel::class)->where('email', $this->request->getPost('email'))->first();
            $respons = redirect()->to('/lupa-password')
                ->with('success', 'Jika email terdaftar, tautan reset password sudah dibuat dan berlaku ' . TokenReset::MENIT . ' menit.');

            if ($user) {
                $token  = (new TokenReset())->buat((int) $user['id']);
                $tautan = site_url('reset-password/' . $token);

                log_message('notice', 'Tautan reset password untuk {email}: {tautan}', [
                    'email' => $user['email'], 'tautan' => $tautan,
                ]);

                // Tanpa server email, tautan ditampilkan di layar HANYA saat development.
                // Untuk produksi: kirim $tautan lewat Email library CI4 (service('email')).
                if (ENVIRONMENT === 'development') {
                    $respons->with('link_reset', $tautan);
                }
            }
            // Pesan sama untuk email terdaftar maupun tidak, supaya email orang lain tidak bisa ditebak
            return $respons;
        }
        return view('auth/lupa_password');
    }

    public function reset(string $token)
    {
        $lib = new TokenReset();
        $row = $lib->cari($token);
        if (! $row) {
            return redirect()->to('/lupa-password')
                ->with('errors', ['Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta yang baru.']);
        }

        if ($this->request->is('post')) {
            $rules = [
                'password'   => 'required|min_length[8]',
                'konfirmasi' => 'required|matches[password]',
            ];
            $pesan = [
                'password'   => ['required' => 'Password baru wajib diisi.', 'min_length' => 'Password baru minimal 8 karakter.'],
                'konfirmasi' => ['required' => 'Ulangi password baru.', 'matches' => 'Kedua password tidak sama.'],
            ];
            if (! $this->validate($rules, $pesan)) {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }

            model(UserModel::class)->update($row['user_id'], [
                'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            ]);
            $lib->tandaiDipakai((int) $row['id']);
            (new IngatSaya())->lupakanSemua((int) $row['user_id']); // semua perangkat harus login ulang

            return redirect()->to('/login')->with('success', 'Password berhasil diubah, silakan login.');
        }
        return view('auth/reset_password', ['token' => $token]);
    }
}