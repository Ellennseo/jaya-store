<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['nama', 'email', 'no_hp', 'password', 'role', 'aktif', 'terakhir_masuk', 'wajib_ganti_password', 'password_diganti', 'notifikasi', 'keranjang'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}