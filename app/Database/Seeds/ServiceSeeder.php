<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'nama_layanan' => 'Grooming Basic (Kecil)',
                'harga'        => 75000,
                'durasi'       => 60,
                'keterangan'   => 'Mandi, blow dry, potong kuku, bersihkan telinga',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_layanan' => 'Grooming Basic (Besar)',
                'harga'        => 120000,
                'durasi'       => 90,
                'keterangan'   => 'Mandi, blow dry, potong kuku, bersihkan telinga',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_layanan' => 'Full Grooming + Styling',
                'harga'        => 200000,
                'durasi'       => 120,
                'keterangan'   => 'Grooming lengkap + potong rambut model',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'nama_layanan' => 'Pet Hotel (per malam)',
                'harga'        => 150000,
                'durasi'       => 1440,
                'keterangan'   => 'Termasuk makan dan minum, kandang pribadi',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('services')->insertBatch($services);
        
        echo "Data layanan berhasil ditambahkan!\n";
    }
}