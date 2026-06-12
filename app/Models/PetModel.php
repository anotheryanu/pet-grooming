<?php

namespace App\Models;

use CodeIgniter\Model;

class PetModel extends Model
{
    protected $table = 'pets';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'nama_pet', 'jenis', 'umur', 'foto'];
    protected $useTimestamps = true;

    public function getPetWithCustomer()
    {
        return $this->select('pets.*, customers.nama as nama_pemilik')
                    ->join('customers', 'customers.id = pets.customer_id')
                    ->findAll();
    }
}