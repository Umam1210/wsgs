<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'transaction_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id', 'product_id', 'payment_method',
        'qty', 'unit_price', 'total_price', 'status', 'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id'        => 'required|integer',
        'product_id'     => 'required|integer',
        'payment_method' => 'required|in_list[Transfer Bank,QRIS,COD,Kartu Kredit,Dompet Digital]',
        'qty'            => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'user_id'        => ['required' => 'Pembeli wajib dipilih.'],
        'product_id'     => ['required' => 'Produk wajib dipilih.'],
        'payment_method' => ['required' => 'Metode pembayaran wajib dipilih.'],
        'qty'            => [
            'required'     => 'Jumlah wajib diisi.',
            'greater_than' => 'Jumlah minimal 1.',
        ],
    ];

    /**
     * Get transactions with user and product details
     */
    public function getWithDetails($id = null)
    {
        $builder = $this->db->table('transactions t')
            ->select('t.*, u.name as user_name, u.email as user_email, p.product_name, p.price as current_price')
            ->join('users u', 'u.user_id = t.user_id', 'left')
            ->join('products p', 'p.product_id = t.product_id', 'left')
            ->orderBy('t.created_at', 'DESC');

        if ($id !== null) {
            $builder->where('t.transaction_id', $id);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Get dashboard summary stats
     */
    public function getSummaryStats()
    {
        $totalRevenue = $this->db->table('transactions')
            ->where('status', 'completed')
            ->selectSum('total_price')
            ->get()->getRow()->total_price ?? 0;

        $totalOrders = $this->countAll();

        $pendingOrders = $this->db->table('transactions')
            ->where('status', 'pending')
            ->countAllResults();

        $completedOrders = $this->db->table('transactions')
            ->where('status', 'completed')
            ->countAllResults();

        return compact('totalRevenue', 'totalOrders', 'pendingOrders', 'completedOrders');
    }
}
