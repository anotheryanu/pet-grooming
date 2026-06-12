<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        // Ambil data customer, pet, service yang sudah ada
        $customers = $this->db->table('customers')->get()->getResult();
        $pets = $this->db->table('pets')->get()->getResult();
        $services = $this->db->table('services')->get()->getResult();
        
        if (empty($customers) || empty($pets) || empty($services)) {
            echo "Tidak ada data customer, pet, atau service. Jalankan seeder terlebih dahulu.\n";
            return;
        }
        
        $transactions = [];
        $status = ['pending', 'selesai', 'batal'];
        
        // Buat 10 transaksi contoh
        for ($i = 1; $i <= 10; $i++) {
            $customer = $customers[array_rand($customers)];
            $pet = $pets[array_rand($pets)];
            $service = $services[array_rand($services)];
            $randomStatus = $status[array_rand($status)];
            
            $transactions[] = [
                'kode_transaksi' => 'TRX-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'pet_id' => $pet->id,
                'service_id' => $service->id,
                'tanggal' => date('Y-m-d', strtotime('-' . rand(0, 30) . ' days')),
                'total_harga' => $service->harga,
                'status' => $randomStatus,
                'qr_code' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        
        $this->db->table('transactions')->insertBatch($transactions);
        echo "✅ " . count($transactions) . " transaksi contoh berhasil ditambahkan!\n";
    }
}