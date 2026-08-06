<?php namespace App\Models;

use CodeIgniter\Model;

class BlokModel extends Model
{
    protected $table         = 'blok_kebun';
    protected $primaryKey    = 'kode_blok';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['kode_blok', 'kode_kebun', 'nama_blok', 'luas_blok', 'jumlah_pohon', 'status_blok'];
}