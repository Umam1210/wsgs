<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Seed Products
        $products = [
            [
                'product_name' => 'Laptop Pro 15"',
                'description'  => 'High-performance laptop with Intel Core i7, 16GB RAM, 512GB SSD',
                'category'     => 'Electronics',
                'qty_in_stock' => 25,
                'price'        => 15999000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'product_name' => 'Wireless Mouse Ergonomic',
                'description'  => 'Comfortable ergonomic wireless mouse with long battery life',
                'category'     => 'Accessories',
                'qty_in_stock' => 100,
                'price'        => 299000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'product_name' => 'Mechanical Keyboard TKL',
                'description'  => 'Tenkeyless mechanical keyboard with Cherry MX switches',
                'category'     => 'Accessories',
                'qty_in_stock' => 50,
                'price'        => 850000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'product_name' => 'Monitor 27" IPS 4K',
                'description'  => '4K IPS monitor with 144Hz refresh rate and HDR support',
                'category'     => 'Electronics',
                'qty_in_stock' => 15,
                'price'        => 6500000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'product_name' => 'USB-C Hub 7-in-1',
                'description'  => 'Multi-port USB-C hub with HDMI, USB 3.0, SD card reader',
                'category'     => 'Accessories',
                'qty_in_stock' => 75,
                'price'        => 450000,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('products')->insertBatch($products);

        // Seed Users
        $users = [
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi.santoso@email.com',
                'phone'      => '081234567890',
                'address'    => 'Jl. Merdeka No. 10, Jakarta Pusat',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Siti Rahayu',
                'email'      => 'siti.rahayu@email.com',
                'phone'      => '082345678901',
                'address'    => 'Jl. Sudirman No. 25, Surabaya',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Ahmad Fauzi',
                'email'      => 'ahmad.fauzi@email.com',
                'phone'      => '083456789012',
                'address'    => 'Jl. Diponegoro No. 5, Bandung',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($users);

        // Seed Transactions
        $transactions = [
            [
                'user_id'        => 1,
                'product_id'     => 1,
                'payment_method' => 'Transfer Bank',
                'qty'            => 1,
                'unit_price'     => 15999000,
                'total_price'    => 15999000,
                'status'         => 'completed',
                'notes'          => 'Pesanan segera dikirim',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'        => 2,
                'product_id'     => 2,
                'payment_method' => 'QRIS',
                'qty'            => 2,
                'unit_price'     => 299000,
                'total_price'    => 598000,
                'status'         => 'pending',
                'notes'          => '',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'        => 3,
                'product_id'     => 3,
                'payment_method' => 'COD',
                'qty'            => 1,
                'unit_price'     => 850000,
                'total_price'    => 850000,
                'status'         => 'processing',
                'notes'          => 'Bayar di tempat',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('transactions')->insertBatch($transactions);
    }
}
