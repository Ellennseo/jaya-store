<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambah role "pemilik" (Pemilik Toko) ke kolom users.role.
 * Pemilik hanya bisa melihat dashboard dan laporan penjualan.
 */
class TambahRolePemilik extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'name'       => 'role',
                'type'       => 'ENUM',
                'constraint' => ['admin', 'kasir', 'pelanggan', 'pemilik'],
                'default'    => 'pelanggan',
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        // Akun pemilik diturunkan jadi pelanggan supaya tidak mendapat akses lebih
        $this->db->table('users')->where('role', 'pemilik')->update(['role' => 'pelanggan']);

        $this->forge->modifyColumn('users', [
            'role' => [
                'name'       => 'role',
                'type'       => 'ENUM',
                'constraint' => ['admin', 'kasir', 'pelanggan'],
                'default'    => 'pelanggan',
                'null'       => false,
            ],
        ]);
    }
}