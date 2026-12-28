<?php
namespace App\Models;

use CodeIgniter\Model;

/** Alamat tersimpan milik pelanggan. Satu alamat bisa ditandai utama (otomatis terisi waktu checkout). */
class AlamatModel extends Model
{
    protected $table         = 'alamat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'label', 'isi', 'utama'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}