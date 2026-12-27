<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambah status "diproses" dan "siap" di antara "dipesan" dan "selesai".
 * Alur pesanan: dipesan -> diproses -> siap -> selesai (atau batal selama belum selesai).
 */
class TambahStatusDiprosesSiap extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('transaksi', [
            'status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['dipesan', 'diproses', 'siap', 'selesai', 'batal'],
                'default'    => 'dipesan',
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        // Pesanan yang sedang diproses atau siap dikembalikan ke "dipesan" sebelum pilihannya dihapus
        $this->db->table('transaksi')->whereIn('status', ['diproses', 'siap'])->update(['status' => 'dipesan']);

        $this->forge->modifyColumn('transaksi', [
            'status' => [
                'name'       => 'status',
                'type'       => 'ENUM',
                'constraint' => ['dipesan', 'selesai', 'batal'],
                'default'    => 'dipesan',
                'null'       => false,
            ],
        ]);
    }
}