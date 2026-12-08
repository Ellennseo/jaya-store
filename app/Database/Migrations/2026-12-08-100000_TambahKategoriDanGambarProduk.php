<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahKategoriDanGambarProduk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('kategori', true);

        $this->forge->addColumn('produk', [
            'gambar'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produk', ['gambar', 'kategori_id']);
        $this->forge->dropTable('kategori', true);
    }
}