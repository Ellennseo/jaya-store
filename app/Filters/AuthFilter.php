<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Wajib masuk dulu. Argumen filter = peran yang boleh membuka, contoh 'auth:admin,kasir'.
 * Juga memastikan akun masih aktif, peran terbaru dipakai, dan password sementara diganti dulu.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $sesi = session();
        if (! $sesi->get('logged_in')) {
            if ($request->isAJAX()) {
                // Pengecekan otomatis dari browser: jawab singkat, halaman akan memuat ulang sendiri ke halaman masuk
                return service('response')->setStatusCode(401)->setJSON(['masuk' => false]);
            }
            $ref = $request->getHeaderLine('Referer');
            $sesi->set('redirect_url', $request->getMethod() === 'GET' ? current_url() : (str_starts_with($ref, rtrim(site_url('/'), '/')) ? $ref : site_url('/')));

            return redirect()->to('/login')->with('info', 'Silakan masuk atau daftar dulu untuk memesan.');
        }

        $user = db_connect()->table('users')
            ->select('role, aktif, wajib_ganti_password')
            ->where('id', (int) $sesi->get('user_id'))
            ->get()->getRowArray();

        if (! $user || (int) $user['aktif'] !== 1) {
            $sesi->remove(['user_id', 'nama', 'email', 'role', 'logged_in', 'keranjang']);
            $sesi->regenerate(true);

            return redirect()->to('/login')->with('errors', ['Akun ini sedang dinonaktifkan. Hubungi admin toko.']);
        }
        if ($user['role'] !== $sesi->get('role')) {
            $sesi->set('role', $user['role']);
        }
        if ((int) $user['wajib_ganti_password'] === 1 && ! in_array(uri_string(), ['akun/password', 'logout'], true)) {
            return redirect()->to('/akun/password');
        }

        if ($arguments && ! in_array($user['role'], $arguments, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('halaman/403', ['judul' => 'Akses ditolak', 'peran' => $user['role'], 'boleh' => $arguments]));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}