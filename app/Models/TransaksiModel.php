<?php
namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'kode_transaksi', 'pelanggan_id', 'kasir_id', 'tanggal', 'total', 'status',
        'metode', 'nama_penerima', 'no_hp', 'alamat', 'catatan',
        'ongkir', 'uang_disiapkan', 'kode_pengambilan', 'metode_bayar',
    ];
}