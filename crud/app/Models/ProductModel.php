<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'product_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'product_name', 'description', 'category', 'qty_in_stock', 'price',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'product_name' => 'required|min_length[2]|max_length[200]',
        'qty_in_stock' => 'required|integer|greater_than_equal_to[0]',
        'price'        => 'required|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'product_name' => [
            'required' => 'Nama produk wajib diisi.',
        ],
        'qty_in_stock' => [
            'required'               => 'Stok wajib diisi.',
            'integer'                => 'Stok harus berupa angka.',
            'greater_than_equal_to'  => 'Stok tidak boleh negatif.',
        ],
        'price' => [
            'required'              => 'Harga wajib diisi.',
            'greater_than_equal_to' => 'Harga tidak boleh negatif.',
        ],
    ];
}
