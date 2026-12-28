<?php
namespace App\Controllers;

use App\Libraries\IngatSaya;
use App\Models\AlamatModel;
use App\Models\UserModel;

/** Akun saya: profil, alamat tersimpan, ganti password, pemberitahuan. */
class Akun extends BaseController
{
    private function uid(): int
    {
        return (int) session()->get('user_id');
    }

    public function index()
    {
        return view('akun/index', [
            'judul'  => 'Akun saya',
            'user'   => model(UserModel::class)->find($this->uid()),
            'alamat' => model(AlamatModel::class)->where('user_id', $this->uid())->orderBy('utama', 'DESC')->orderBy('id')->findAll(),
        ]);
    }

    /** POST akun/profil: ubah nama, email, dan nomor HP. */
    public function profil()
    {
        $uid   = $this->uid();
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[users.email,id,$uid]",
            'no_hp' => 'permit_empty|regex_match[/^[0-9+ \-]{9,16}$/]',
        ];
        $pesan = [
            'nama'  => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 huruf.'],
            'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email belum benar, contoh: nama@gmail.com', 'is_unique' => 'Email ini sudah dipakai akun lain.'],
            'no_hp' => ['regex_match' => 'Nomor HP hanya boleh angka, 9 sampai 16 digit.'],
        ];
        if (! $this->validate($rules, $pesan)) {
            return redirect()->to('/akun#profil')->withInput()->with('errors', $this->validator->getErrors())->with('buka', 'profil');
        }
        $data = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'no_hp' => trim((string) $this->request->getPost('no_hp')) ?: null,
        ];
        model(UserModel::class)->update($uid, $data);
        session()->set(['nama' => $data['nama'], 'email' => $data['email']]);

        return redirect()->to('/akun')->with('success', 'Data akun disimpan.');
    }

    /** GET/POST akun/password: ganti password (juga dipakai saat password sementara wajib diganti). */
    public function password()
    {
        $user  = model(UserModel::class)->find($this->uid());
        $wajib = (int) ($user['wajib_ganti_password'] ?? 0) === 1;

        if ($this->request->is('post')) {
            $rules = [
                'lama'       => 'required',
                'password'   => 'required|min_length[8]|max_length[72]',
                'konfirmasi' => 'required|matches[password]',
            ];
            $pesan = [
                'lama'       => ['required' => 'Isi password yang sekarang dipakai.'],
                'password'   => ['required' => 'Password baru wajib diisi.', 'min_length' => 'Password baru minimal 8 karakter.'],
                'konfirmasi' => ['required' => 'Ulangi password baru.', 'matches' => 'Belum sama dengan password baru di atas.'],
            ];
            if (! $this->validate($rules, $pesan)) {
                return $this->balik('akun')->with('errors', $this->validator->getErrors());
            }
            if (! password_verify((string) $this->request->getPost('lama'), $user['password'])) {
                return $this->balik('akun')->with('errors', ['lama' => 'Password yang sekarang tidak cocok.']);
            }
            $baru = (string) $this->request->getPost('password');
            if (password_verify($baru, $user['password'])) {
                return $this->balik('akun')->with('errors', ['password' => 'Password baru harus berbeda dari password lama.']);
            }

            model(UserModel::class)->update($this->uid(), [
                'password'             => password_hash($baru, PASSWORD_DEFAULT),
                'wajib_ganti_password' => 0,
                'password_diganti'     => date('Y-m-d H:i:s'),
            ]);
            (new IngatSaya())->lupakanSemua($this->uid());   // perangkat lain harus masuk ulang

            $tujuan = session()->get('role') === 'pelanggan' ? '/akun' : '/dashboard';

            return redirect()->to($tujuan)->with('success', 'Password berhasil diganti.')->deleteCookie(IngatSaya::COOKIE);
        }

        return view('akun/password', ['judul' => 'Ganti password', 'wajib' => $wajib, 'user' => $user]);
    }

    /** POST akun/notifikasi: nyalakan / matikan pemberitahuan status pesanan. */
    public function notifikasi()
    {
        $nyala = $this->request->getPost('notifikasi') === '1';
        model(UserModel::class)->update($this->uid(), ['notifikasi' => $nyala ? 1 : 0]);

        return redirect()->to('/akun')->with('success', $nyala ? 'Pemberitahuan pesanan dinyalakan.' : 'Pemberitahuan pesanan dimatikan.');
    }

    /* ---------------- alamat tersimpan (pelanggan) ---------------- */

    private function dataAlamat(): ?array
    {
        $data = ['label' => trim((string) $this->request->getPost('label')), 'isi' => trim((string) $this->request->getPost('isi'))];
        if (mb_strlen($data['label']) < 2 || mb_strlen($data['label']) > 50 || mb_strlen($data['isi']) < 10 || mb_strlen($data['isi']) > 500) {
            return null;
        }

        return $data;
    }

    public function alamatTambah()
    {
        $data = $this->dataAlamat();
        if (! $data) {
            return redirect()->to('/akun#alamat')->withInput()->with('errors', ['Isi nama alamat (misalnya Rumah) dan alamat lengkap minimal 10 huruf.'])->with('buka', 'alamat-baru');
        }
        $am    = model(AlamatModel::class);
        $utama = $am->where('user_id', $this->uid())->countAllResults() === 0;
        $am->insert($data + ['user_id' => $this->uid(), 'utama' => $utama ? 1 : 0]);

        return redirect()->to('/akun#alamat')->with('success', 'Alamat ' . $data['label'] . ' disimpan.');
    }

    private function alamatMilik(int $id): ?array
    {
        return model(AlamatModel::class)->where('user_id', $this->uid())->find($id);
    }

    public function alamatUbah(int $id)
    {
        $data = $this->dataAlamat();
        if (! $this->alamatMilik($id) || ! $data) {
            return redirect()->to('/akun#alamat')->with('errors', ['Alamat belum lengkap. Isi nama alamat dan alamat lengkap minimal 10 huruf.']);
        }
        model(AlamatModel::class)->update($id, $data);

        return redirect()->to('/akun#alamat')->with('success', 'Alamat ' . $data['label'] . ' diperbarui.');
    }

    public function alamatUtama(int $id)
    {
        if ($this->alamatMilik($id)) {
            $db = db_connect();
            $db->table('alamat')->where('user_id', $this->uid())->update(['utama' => 0]);
            $db->table('alamat')->where('id', $id)->update(['utama' => 1]);
        }

        return redirect()->to('/akun#alamat')->with('success', 'Alamat utama diganti.');
    }

    public function alamatHapus(int $id)
    {
        $a = $this->alamatMilik($id);
        if ($a) {
            model(AlamatModel::class)->delete($id);
            if ((int) $a['utama'] === 1) {
                $lain = model(AlamatModel::class)->where('user_id', $this->uid())->orderBy('id')->first();
                if ($lain) {
                    model(AlamatModel::class)->update($lain['id'], ['utama' => 1]);
                }
            }
        }

        return redirect()->to('/akun#alamat')->with('success', 'Alamat dihapus.');
    }
}