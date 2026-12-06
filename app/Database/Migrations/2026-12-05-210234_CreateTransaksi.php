<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksi extends Migration
{
public function up()
{
    $this->forge->addField([
        'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
        'kode_transaksi' => ['type' => 'VARCHAR', 'constraint' => 30],
        'pelanggan_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        'kasir_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
        'tanggal'        => ['type' => 'DATETIME'],
        'total'          => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
        'status'         => ['type' => 'ENUM', 'constraint' => ['dipesan', 'selesai', 'batal'], 'default' => 'dipesan'],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addUniqueKey('kode_transaksi');
    $this->forge->addForeignKey('pelanggan_id', 'users', 'id', 'CASCADE', 'SET NULL');
    $this->forge->addForeignKey('kasir_id', 'users', 'id', 'CASCADE', 'SET NULL');
    $this->forge->createTable('transaksi');
}

public function down()
{
    $this->forge->dropTable('transaksi');
}
}
