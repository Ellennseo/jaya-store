<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // kode, nama, satuan, harga, stok
        $daftar = [
            ['BRS-5',   'Beras 5 kg',         'karung',  68000, 40],
            ['MNY-2',   'Minyak Goreng 2 L',  'pouch',   38000, 25],
            ['GLA-1',   'Gula Pasir 1 kg',    'kg',      16000, 0],
            ['TLR-1',   'Telur Ayam 1 kg',    'kg',      29000, 18],
            ['TPG-1',   'Tepung Terigu 1 kg', 'kg',      13000, 30],
            ['KPI-200', 'Kopi Bubuk 200 g',   'bungkus', 15000, 22],
            ['MIE-1',   'Mie Instan Goreng',  'pcs',      3500, 100],
            ['SUS-1',   'Susu Kental Manis',  'kaleng',  12000, 35],
        ];

        foreach ($daftar as [$kode, $nama, $satuan, $harga, $stok]) {
            // Lewati kalau kode sudah ada, jadi aman dijalankan berulang
            if ($this->db->table('produk')->where('kode', $kode)->countAllResults() > 0) {
                continue;
            }
            $this->db->table('produk')->insert([
                'kode'       => $kode,
                'nama'       => $nama,
                'satuan'     => $satuan,
                'harga'      => $harga,
                'stok'       => $stok,
                'created_at' => $now,
            ]);
        }
    }
}