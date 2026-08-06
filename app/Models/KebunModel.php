<?php namespace App\Models;

use CodeIgniter\Model;

class KebunModel extends Model
{
    protected $table         = 'kebun';
    protected $primaryKey    = 'kode_kebun';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['kode_kebun', 'nama_kebun', 'lokasi', 'luas_lahan', 'tahun_tanam', 'keterangan'];
}