<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    protected $customerModel;
    
    public function __construct()
    {
        $this->customerModel = new CustomerModel();
        helper(['form', 'url']);
    }
    
    // Index - List all customers
    public function index()
    {
        // Cek login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $keyword = $this->request->getVar('keyword');
        
        if ($keyword) {
            $this->customerModel->like('nama', $keyword)
                               ->orLike('no_telp', $keyword);
        }
        
        $data = [
            'title' => 'Data Pelanggan',
            'customers' => $this->customerModel->paginate(10),
            'pager' => $this->customerModel->pager,
            'keyword' => $keyword
        ];
        
        return view('customer/index', $data);
    }
    
    // Create - Form tambah customer
    public function create()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $data = [
            'title' => 'Tambah Pelanggan'
        ];
        
        return view('customer/create', $data);
    }
    
    // Store - Simpan customer baru
    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Validasi input
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'no_telp' => 'required|numeric|min_length[10]|max_length[15]',
            'alamat' => 'required|min_length[5]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Upload foto
        $foto = $this->request->getFile('foto');
        $fotoName = null;
        
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoName = $foto->getRandomName();
            $foto->move('uploads/customers', $fotoName);
        }
        
        // Simpan data
        $this->customerModel->save([
            'nama' => $this->request->getVar('nama'),
            'no_telp' => $this->request->getVar('no_telp'),
            'alamat' => $this->request->getVar('alamat'),
            'foto' => $fotoName
        ]);
        
        session()->setFlashdata('success', 'Data pelanggan berhasil ditambahkan');
        return redirect()->to('/customer');
    }
    
    // Edit - Form edit customer
    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $customer = $this->customerModel->find($id);
        
        if (!$customer) {
            session()->setFlashdata('error', 'Data pelanggan tidak ditemukan');
            return redirect()->to('/customer');
        }
        
        $data = [
            'title' => 'Edit Pelanggan',
            'customer' => $customer
        ];
        
        return view('customer/edit', $data);
    }
    
    // Update - Update customer
    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'no_telp' => 'required|numeric|min_length[10]|max_length[15]',
            'alamat' => 'required|min_length[5]',
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $customer = $this->customerModel->find($id);
        
        if (!$customer) {
            session()->setFlashdata('error', 'Data pelanggan tidak ditemukan');
            return redirect()->to('/customer');
        }
        
        // Upload foto baru
        $foto = $this->request->getFile('foto');
        $fotoName = $customer['foto'];
        
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama
            if ($fotoName && file_exists('uploads/customers/' . $fotoName)) {
                unlink('uploads/customers/' . $fotoName);
            }
            
            $fotoName = $foto->getRandomName();
            $foto->move('uploads/customers', $fotoName);
        }
        
        // Update data
        $this->customerModel->update($id, [
            'nama' => $this->request->getVar('nama'),
            'no_telp' => $this->request->getVar('no_telp'),
            'alamat' => $this->request->getVar('alamat'),
            'foto' => $fotoName
        ]);
        
        session()->setFlashdata('success', 'Data pelanggan berhasil diupdate');
        return redirect()->to('/customer');
    }
    
    // Delete - Hapus customer
    public function delete($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $customer = $this->customerModel->find($id);
        
        if (!$customer) {
            session()->setFlashdata('error', 'Data pelanggan tidak ditemukan');
            return redirect()->to('/customer');
        }
        
        // Hapus foto
        if ($customer['foto'] && file_exists('uploads/customers/' . $customer['foto'])) {
            unlink('uploads/customers/' . $customer['foto']);
        }
        
        // Hapus data
        $this->customerModel->delete($id);
        
        session()->setFlashdata('success', 'Data pelanggan berhasil dihapus');
        return redirect()->to('/customer');
    }
    
    // Show - Detail customer
    public function show($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $customer = $this->customerModel->find($id);
        
        if (!$customer) {
            session()->setFlashdata('error', 'Data pelanggan tidak ditemukan');
            return redirect()->to('/customer');
        }
        
        $data = [
            'title' => 'Detail Pelanggan',
            'customer' => $customer
        ];
        
        return view('customer/show', $data);
    }
}