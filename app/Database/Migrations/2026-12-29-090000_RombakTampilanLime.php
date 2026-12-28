<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tambahan database untuk tampilan baru (wireframe hitam lime):
 * - users   : nomor HP, status aktif, terakhir masuk, wajib ganti password, kapan password diganti, pemberitahuan,
 *             dan isi keranjang (supaya keranjang tetap tersimpan setelah keluar)
 * - produk  : deskripsi dan status aktif (produk yang pernah dipesan disembunyikan, bukan dihapus)
 * - alamat  : alamat tersimpan pelanggan (satu bisa jadi utama)
 * - pengaturan : data toko yang bisa diubah admin (jam buka, ongkir, WhatsApp, dan lain-lain)
 */
class RombakTampilanLime extends Migration
{
    public function up()
    {
        $kolomUser = [
            'no_hp'                => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'email'],
            'aktif'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'terakhir_masuk'       => ['type' => 'DATETIME', 'null' => true],
            'wajib_ganti_password' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'password_diganti'     => ['type' => 'DATETIME', 'null' => true],
            'notifikasi'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'keranjang'            => ['type' => 'TEXT', 'null' => true],
        ];
        foreach ($kolomUser as $nama => $def) {
            if (! $this->db->fieldExists($nama, 'users')) {
                $this->forge->addColumn('users', [$nama => $def]);
            }
        }

        $kolomProduk = [
            'deskripsi' => ['type' => 'TEXT', 'null' => true],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ];
        foreach ($kolomProduk as $nama => $def) {
            if (! $this->db->fieldExists($nama, 'produk')) {
                $this->forge->addColumn('produk', [$nama => $def]);
            }
        }

        if (! $this->db->tableExists('alamat')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'unsigned' => true],
                'label'      => ['type' => 'VARCHAR', 'constraint' => 50],
                'isi'        => ['type' => 'TEXT'],
                'utama'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('user_id');
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('alamat');
        }

        if (! $this->db->tableExists('pengaturan')) {
            $this->forge->addField([
                'kunci'      => ['type' => 'VARCHAR', 'constraint' => 60],
                'nilai'      => ['type' => 'TEXT', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('kunci', true);
            $this->forge->createTable('pengaturan');
        }
    }

    public function down()
    {
        $this->forge->dropTable('pengaturan', true);
        $this->forge->dropTable('alamat', true);
        foreach (['deskripsi', 'aktif'] as $k) {
            if ($this->db->fieldExists($k, 'produk')) {
                $this->forge->dropColumn('produk', $k);
            }
        }
        foreach (['no_hp', 'aktif', 'terakhir_masuk', 'wajib_ganti_password', 'password_diganti', 'notifikasi', 'keranjang'] as $k) {
            if ($this->db->fieldExists($k, 'users')) {
                $this->forge->dropColumn('users', $k);
            }
        }
    }
}