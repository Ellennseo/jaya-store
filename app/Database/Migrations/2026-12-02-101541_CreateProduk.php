<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProduk extends Migration
{
public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
        'kode'       => ['type' => 'VARCHAR', 'constraint' => 20],
        'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
        'satuan'     => ['type' => 'VARCHAR', 'constraint' => 20],
        'harga'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        'stok'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
        'created_at' => ['type' => 'DATETIME', 'null' => true],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->addUniqueKey('kode');
    $this->forge->createTable('produk');
}

public function down()
{
    $this->forge->dropTable('produk');
}
}
