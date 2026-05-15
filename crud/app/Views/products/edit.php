<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-edit" style="color:var(--primary);margin-right:10px;"></i>Edit Produk</h2>
        <p>Perbarui informasi produk: <strong><?= esc($product['product_name']) ?></strong></p>
    </div>
    <a href="<?= base_url('products') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-box"></i> Form Edit Produk</span>
        <span style="font-size:12px; color:var(--text-muted);">ID: #<?= $product['product_id'] ?></span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('products/update/' . $product['product_id']) ?>" method="POST" id="productEditForm">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="product_name">Nama Produk <span class="required-mark">*</span></label>
                    <input type="text" id="product_name" name="product_name" class="form-control <?= ($validation->hasError('product_name')) ? 'is-invalid' : '' ?>"
                        value="<?= old('product_name', $product['product_name']) ?>" placeholder="Nama produk">
                    <?php if ($validation->hasError('product_name')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('product_name') ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <input type="text" id="category" name="category" class="form-control"
                        value="<?= old('category', $product['category'] ?? '') ?>" placeholder="Kategori produk">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control"><?= old('description', $product['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp) <span class="required-mark">*</span></label>
                    <input type="number" id="price" name="price" class="form-control <?= ($validation->hasError('price')) ? 'is-invalid' : '' ?>"
                        value="<?= old('price', $product['price']) ?>" min="0" step="100">
                    <?php if ($validation->hasError('price')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('price') ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="qty_in_stock">Stok <span class="required-mark">*</span></label>
                    <input type="number" id="qty_in_stock" name="qty_in_stock" class="form-control <?= ($validation->hasError('qty_in_stock')) ? 'is-invalid' : '' ?>"
                        value="<?= old('qty_in_stock', $product['qty_in_stock']) ?>" min="0">
                    <?php if ($validation->hasError('qty_in_stock')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('qty_in_stock') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="updateProduct">
                    <i class="fas fa-save"></i> Perbarui Produk
                </button>
                <a href="<?= base_url('products') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
