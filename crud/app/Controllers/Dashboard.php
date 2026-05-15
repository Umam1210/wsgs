<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\TransactionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel     = new ProductModel();
        $userModel        = new UserModel();
        $transactionModel = new TransactionModel();

        $data = [
            'title'           => 'Dashboard',
            'totalProducts'   => $productModel->countAll(),
            'totalUsers'      => $userModel->countAll(),
            'stats'           => $transactionModel->getSummaryStats(),
            'recentTx'        => $transactionModel->getWithDetails(),
            'lowStockProducts' => $productModel->where('qty_in_stock <=', 5)->findAll(),
        ];

        // Limit recent transactions to 5
        $data['recentTx'] = array_slice($data['recentTx'], 0, 5);

        return view('dashboard/index', $data);
    }
}
