<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailTransaksi extends Migration
{
public function up()
{
    $this->forge->addField([
        'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
        'transaksi_id' => ['type' => 'INT', 'unsigned' => true],
        'produk_id'    => ['type' => 'INT', 'unsigned' => true],
        'jumlah'       => ['type' => 'INT', 'unsigned' => true],
        'harga_satuan' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'CASCADE');
    $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'RESTRICT');
    $this->forge->createTable('detail_transaksi');
}

public function down()
{
    $this->forge->dropTable('detail_transaksi');
}
}
