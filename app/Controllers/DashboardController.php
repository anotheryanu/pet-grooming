<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\PetModel;
use App\Models\ServiceModel;
use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    protected $customerModel;
    protected $petModel;
    protected $serviceModel;
    protected $transactionModel;
    
    public function __construct()
    {
        $this->customerModel = new CustomerModel();
        $this->petModel = new PetModel();
        $this->serviceModel = new ServiceModel();
        $this->transactionModel = new TransactionModel();
    }
    
    public function index()
    {
        // Cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Data statistik
        $totalCustomers = $this->customerModel->countAll();
        $totalPets = $this->petModel->countAll();
        $totalServices = $this->serviceModel->countAll();
        $totalTransactions = $this->transactionModel->countAll();
        
        // Total pendapatan (gunakan method yang sudah diperbaiki)
        $totalRevenue = $this->transactionModel->getTotalRevenue();
        
        // Data untuk chart (6 bulan terakhir)
        $months = [];
        $transactions = [];
        $revenues = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = new \DateTime("-$i months");
            $month = $date->format('m');
            $year = $date->format('Y');
            $monthName = $date->format('M Y');
            
            $months[] = $monthName;
            
            // Hitung jumlah transaksi per bulan
            $transCount = $this->transactionModel
                ->where('MONTH(tanggal)', $month)
                ->where('YEAR(tanggal)', $year)
                ->countAllResults();
            $transactions[] = $transCount;
            
            // Hitung pendapatan per bulan
            $monthlyRevenue = $this->transactionModel
                ->where('MONTH(tanggal)', $month)
                ->where('YEAR(tanggal)', $year)
                ->where('status', 'selesai')
                ->selectSum('total_harga')
                ->first();
            $revenues[] = $monthlyRevenue['total_harga'] ?? 0;
        }
        
        // Transaksi terbaru
        $recentTransactions = [];
        try {
            $recentTransactions = $this->transactionModel
                ->getTransactionWithRelations()
                ->limit(5)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            $recentTransactions = [];
        }
        
        $data = [
            'title' => 'Dashboard',
            'username' => session()->get('username'),
            'role' => session()->get('role'),
            'totalCustomers' => $totalCustomers,
            'totalPets' => $totalPets,
            'totalServices' => $totalServices,
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'months' => json_encode($months),
            'transactions' => json_encode($transactions),
            'revenues' => json_encode($revenues),
            'recentTransactions' => $recentTransactions
        ];
        
        return view('dashboard/index', $data);
    }
}