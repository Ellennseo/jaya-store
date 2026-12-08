<?php
namespace App\Libraries;

class TokenReset
{
    public const MENIT = 30;

    /** Buat token baru. Token lama yang belum dipakai dihapus. */
    public function buat(int $userId): string
    {
        $db = db_connect();
        $db->table('password_resets')->where('user_id', $userId)->where('used_at', null)->delete();

        $token = bin2hex(random_bytes(32));
        $db->table('password_resets')->insert([
            'user_id'    => $userId,
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + self::MENIT * 60),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $token;
    }

    /** Cari token yang masih berlaku (belum dipakai, belum kedaluwarsa). */
    public function cari(string $token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        $row = db_connect()->table('password_resets')
            ->where('token_hash', hash('sha256', $token))
            ->where('used_at', null)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRowArray();

        return $row ?: null;
    }

    public function tandaiDipakai(int $id): void
    {
        db_connect()->table('password_resets')->where('id', $id)
            ->update(['used_at' => date('Y-m-d H:i:s')]);
    }
}