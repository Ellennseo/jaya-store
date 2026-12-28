<?php
namespace App\Libraries;

class IngatSaya
{
    public const COOKIE = 'ingat_saya';
    public const HARI   = 30;

    /** Buat token, simpan hash-nya di database, kembalikan nilai untuk cookie. */
    public function buat(int $userId): string
    {
        $selector  = bin2hex(random_bytes(9));
        $validator = bin2hex(random_bytes(32));

        db_connect()->table('remember_tokens')->insert([
            'user_id'    => $userId,
            'selector'   => $selector,
            'token_hash' => hash('sha256', $validator),
            'expires_at' => date('Y-m-d H:i:s', time() + self::HARI * 86400),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $selector . ':' . $validator;
    }

    /** Login otomatis dari cookie. Mengembalikan true kalau berhasil. */
    public function masuk(?string $cookie): bool
    {
        if (! $cookie || substr_count($cookie, ':') !== 1) {
            return false;
        }
        [$selector, $validator] = explode(':', $cookie);

        $db  = db_connect();
        $row = $db->table('remember_tokens')->where('selector', $selector)->get()->getRowArray();
        if (! $row) {
            return false;
        }
        if (strtotime($row['expires_at']) < time()) {
            $db->table('remember_tokens')->where('id', $row['id'])->delete();
            return false;
        }
        if (! hash_equals($row['token_hash'], hash('sha256', $validator))) {
            // Selector cocok tapi validator salah: curiga dicuri, cabut semua token user ini
            $db->table('remember_tokens')->where('user_id', $row['user_id'])->delete();
            return false;
        }

        $user = $db->table('users')->where('id', $row['user_id'])->get()->getRowArray();
        if (! $user || (int) ($user['aktif'] ?? 1) !== 1) {
            return false;
        }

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
        $db->table('users')->where('id', $user['id'])->update(['terakhir_masuk' => date('Y-m-d H:i:s')]);

        return true;
    }

    /** Hapus token dari cookie ini (dipakai saat logout). */
    public function lupakan(?string $cookie): void
    {
        if (! $cookie || substr_count($cookie, ':') !== 1) {
            return;
        }
        [$selector] = explode(':', $cookie);
        db_connect()->table('remember_tokens')->where('selector', $selector)->delete();
    }

    /** Hapus semua token milik user (dipakai saat password diganti). */
    public function lupakanSemua(int $userId): void
    {
        db_connect()->table('remember_tokens')->where('user_id', $userId)->delete();
    }
}