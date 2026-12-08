<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPengirimanToTransaksi extends Migration
{
public function up()
{
    $this->forge->addColumn('transaksi', [
        'metode'           => ['type' => 'ENUM', 'constraint' => ['antar', 'ambil'], 'default' => 'antar', 'after' => 'tanggal'],
        'nama_penerima'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        'no_hp'            => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        'alamat'           => ['type' => 'TEXT', 'null' => true],
        'catatan'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        'ongkir'           => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
        'uang_disiapkan'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
        'kode_pengambilan' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        'metode_bayar'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'COD'],
    ]);
    $this->db->query('ALTER TABLE `transaksi` ADD UNIQUE KEY `uk_kode_pengambilan` (`kode_pengambilan`)');
}

public function down()
{
    $this->db->query('ALTER TABLE `transaksi` DROP INDEX `uk_kode_pengambilan`');
    $this->forge->dropColumn('transaksi', [
        'metode', 'nama_penerima', 'no_hp', 'alamat', 'catatan',
        'ongkir', 'uang_disiapkan', 'kode_pengambilan', 'metode_bayar',
    ]);
}
}
