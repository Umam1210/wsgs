<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $search   = $this->request->getGet('search');
        $category = $this->request->getGet('category');

        $builder = $this->productModel;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('product_name', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        if ($category) {
            $builder = $builder->where('category', $category);
        }

        $products   = $builder->orderBy('created_at', 'DESC')->findAll();
        $categories = $this->productModel->select('category')->distinct()->where('category IS NOT NULL')->findAll();

        return view('products/index', [
            'title'      => 'Manajemen Produk',
            'products'   => $products,
            'categories' => array_column($categories, 'category'),
            'search'     => $search,
            'category'   => $category,
        ]);
    }

    public function create()
    {
        return view('products/create', [
            'title'      => 'Tambah Produk',
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function store()
    {
        $rules = $this->productModel->getValidationRules();

        if (! $this->validate($rules)) {
            return view('products/create', [
                'title'      => 'Tambah Produk',
                'validation' => $this->validator,
            ]);
        }

        $this->productModel->save([
            'product_name' => $this->request->getPost('product_name'),
            'description'  => $this->request->getPost('description'),
            'category'     => $this->request->getPost('category'),
            'qty_in_stock' => $this->request->getPost('qty_in_stock'),
            'price'        => $this->request->getPost('price'),
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk #$id tidak ditemukan.");
        }

        return view('products/edit', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk #$id tidak ditemukan.");
        }

        $rules = $this->productModel->getValidationRules();

        if (! $this->validate($rules)) {
            return view('products/edit', [
                'title'      => 'Edit Produk',
                'product'    => $product,
                'validation' => $this->validator,
            ]);
        }

        $this->productModel->update($id, [
            'product_name' => $this->request->getPost('product_name'),
            'description'  => $this->request->getPost('description'),
            'category'     => $this->request->getPost('category'),
            'qty_in_stock' => $this->request->getPost('qty_in_stock'),
            'price'        => $this->request->getPost('price'),
        ]);

        return redirect()->to('/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk #$id tidak ditemukan.");
        }

        $this->productModel->delete($id);

        return redirect()->to('/products')->with('success', 'Produk berhasil dihapus!');
    }
}
