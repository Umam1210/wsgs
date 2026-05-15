<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\ProductModel;

class Transactions extends BaseController
{
    protected $transactionModel;
    protected $userModel;
    protected $productModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->userModel        = new UserModel();
        $this->productModel     = new ProductModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        $transactions = $this->transactionModel->getWithDetails();

        // Filter by status
        if ($status) {
            $transactions = array_filter($transactions, fn($t) => $t['status'] === $status);
        }

        // Filter by search
        if ($search) {
            $transactions = array_filter($transactions, function ($t) use ($search) {
                return stripos($t['user_name'], $search) !== false
                    || stripos($t['product_name'], $search) !== false;
            });
        }

        return view('transactions/index', [
            'title'        => 'Transaksi Pembelian',
            'transactions' => array_values($transactions),
            'status'       => $status,
            'search'       => $search,
        ]);
    }

    public function create()
    {
        return view('transactions/create', [
            'title'      => 'Tambah Transaksi',
            'users'      => $this->userModel->orderBy('name')->findAll(),
            'products'   => $this->productModel->where('qty_in_stock >', 0)->orderBy('product_name')->findAll(),
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function store()
    {
        $rules = $this->transactionModel->getValidationRules();

        if (! $this->validate($rules)) {
            return view('transactions/create', [
                'title'      => 'Tambah Transaksi',
                'users'      => $this->userModel->orderBy('name')->findAll(),
                'products'   => $this->productModel->where('qty_in_stock >', 0)->orderBy('product_name')->findAll(),
                'validation' => $this->validator,
            ]);
        }

        $productId = $this->request->getPost('product_id');
        $qty       = (int) $this->request->getPost('qty');
        $product   = $this->productModel->find($productId);

        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        if ($product['qty_in_stock'] < $qty) {
            return redirect()->back()->withInput()
                ->with('error', "Stok tidak mencukupi. Stok tersedia: {$product['qty_in_stock']}");
        }

        $unitPrice  = $product['price'];
        $totalPrice = $unitPrice * $qty;

        // Save transaction
        $this->transactionModel->save([
            'user_id'        => $this->request->getPost('user_id'),
            'product_id'     => $productId,
            'payment_method' => $this->request->getPost('payment_method'),
            'qty'            => $qty,
            'unit_price'     => $unitPrice,
            'total_price'    => $totalPrice,
            'status'         => $this->request->getPost('status') ?? 'pending',
            'notes'          => $this->request->getPost('notes'),
        ]);

        // Update stock
        $this->productModel->update($productId, [
            'qty_in_stock' => $product['qty_in_stock'] - $qty,
        ]);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show($id)
    {
        $transaction = $this->transactionModel->getWithDetails($id);

        if (! $transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi #$id tidak ditemukan.");
        }

        return view('transactions/show', [
            'title'       => 'Detail Transaksi',
            'transaction' => $transaction,
        ]);
    }

    public function edit($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (! $transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi #$id tidak ditemukan.");
        }

        return view('transactions/edit', [
            'title'       => 'Edit Transaksi',
            'transaction' => $transaction,
            'users'       => $this->userModel->orderBy('name')->findAll(),
            'products'    => $this->productModel->orderBy('product_name')->findAll(),
            'validation'  => \Config\Services::validation(),
        ]);
    }

    public function update($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (! $transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi #$id tidak ditemukan.");
        }

        $newStatus = $this->request->getPost('status');
        $newNotes  = $this->request->getPost('notes');

        $this->transactionModel->update($id, [
            'status' => $newStatus,
            'notes'  => $newNotes,
        ]);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function delete($id)
    {
        $transaction = $this->transactionModel->find($id);

        if (! $transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi #$id tidak ditemukan.");
        }

        // Restore stock
        $product = $this->productModel->find($transaction['product_id']);
        if ($product) {
            $this->productModel->update($transaction['product_id'], [
                'qty_in_stock' => $product['qty_in_stock'] + $transaction['qty'],
            ]);
        }

        $this->transactionModel->delete($id);

        return redirect()->to('/transactions')->with('success', 'Transaksi berhasil dihapus!');
    }
}
