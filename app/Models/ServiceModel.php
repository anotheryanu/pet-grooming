<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_layanan', 'harga', 'durasi', 'keterangan'];
    protected $useTimestamps = true;
}