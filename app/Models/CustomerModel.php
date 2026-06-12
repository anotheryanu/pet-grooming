<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'no_telp', 'alamat', 'foto'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    
    // Validation rules
    protected $validationRules = [
        'nama' => 'required|min_length[3]|max_length[100]',
        'no_telp' => 'required|numeric|min_length[10]|max_length[15]',
        'alamat' => 'required|min_length[5]',
        'foto' => 'is_image[foto]|max_size[foto,2048]|mime_in[foto,image/jpg,image/jpeg,image/png]'
    ];
    
    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama pelanggan wajib diisi',
            'min_length' => 'Nama minimal 3 karakter',
            'max_length' => 'Nama maksimal 100 karakter'
        ],
        'no_telp' => [
            'required' => 'Nomor telepon wajib diisi',
            'numeric' => 'Nomor telepon harus berupa angka',
            'min_length' => 'Nomor telepon minimal 10 digit',
            'max_length' => 'Nomor telepon maksimal 15 digit'
        ],
        'alamat' => [
            'required' => 'Alamat wajib diisi',
            'min_length' => 'Alamat minimal 5 karakter'
        ],
        'foto' => [
            'is_image' => 'File harus berupa gambar',
            'max_size' => 'Ukuran gambar maksimal 2MB',
            'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG'
        ]
    ];
    
    // Search
    public function search($keyword)
    {
        return $this->table('customers')
                    ->like('nama', $keyword)
                    ->orLike('no_telp', $keyword);
    }
}