<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_transaksi', 'customer_id', 'pet_id', 'service_id', 'tanggal', 'total_harga', 'status', 'qr_code'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    
    // Get transaction with all relations
    public function getTransactionWithRelations()
    {
        return $this->select('transactions.*, customers.nama as customer_name, pets.nama_pet, services.nama_layanan, services.harga')
                    ->join('customers', 'customers.id = transactions.customer_id')
                    ->join('pets', 'pets.id = transactions.pet_id')
                    ->join('services', 'services.id = transactions.service_id')
                    ->orderBy('transactions.id', 'DESC');
    }
    
    // Get total revenue from completed transactions
    public function getTotalRevenue()
    {
        $result = $this->select('SUM(total_harga) as total')
                       ->where('status', 'selesai')
                       ->first();
        return $result['total'] ?? 0;
    }
    
    // Get monthly statistics
    public function getMonthlyStats($year, $month)
    {
        $result = $this->select('SUM(total_harga) as total, COUNT(*) as count')
                       ->where('YEAR(tanggal)', $year)
                       ->where('MONTH(tanggal)', $month)
                       ->where('status', 'selesai')
                       ->first();
        return [
            'total' => $result['total'] ?? 0,
            'count' => $result['count'] ?? 0
        ];
    }
    
    // Get daily transactions
    public function getDailyTransactions($date)
    {
        return $this->where('DATE(tanggal)', $date)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }
    
    // Generate unique transaction code
    public function generateKodeTransaksi()
    {
        $prefix = 'TRX-' . date('Ymd') . '-';
        $lastTransaction = $this->where('kode_transaksi LIKE', $prefix . '%')
                                ->orderBy('id', 'DESC')
                                ->first();
        
        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction['kode_transaksi'], -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return $prefix . $newNumber;
    }
}