<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $akun = [
            ['Admin Toko',       'admin@jaya.test',     'admin12345',     'admin'],
            ['Pemilik Toko',     'pemilik@jaya.test',   'pemilik12345',   'pemilik'],
            ['Kasir Budi',       'kasir@jaya.test',     'kasir12345',     'kasir'],
            ['Pelanggan Demo',   'pelanggan@jaya.test', 'pelanggan12345', 'pelanggan'],
        ];

        foreach ($akun as [$nama, $email, $password, $role]) {
            // Lewati kalau email sudah ada
            if ($this->db->table('users')->where('email', $email)->countAllResults() > 0) {
                continue;
            }
            $this->db->table('users')->insert([
                'nama'       => $nama,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'role'       => $role,
                'created_at' => $now,
            ]);
        }
    }
}