<?php namespace App\Models;

use CodeIgniter\Model;

class PanenModel extends Model
{
    protected $table         = 'hasil_panen';
    protected $primaryKey    = 'id_panen';
    protected $allowedFields = ['kode_kebun', 'kode_blok', 'jumlah_panen', 'tanggal_panen'];
}