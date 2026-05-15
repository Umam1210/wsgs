<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-plus-circle" style="color:var(--primary);margin-right:10px;"></i>Tambah Produk</h2>
        <p>Isi form di bawah untuk menambah produk baru</p>
    </div>
    <a href="<?= base_url('products') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-box"></i> Form Produk Baru</span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('products/store') ?>" method="POST" id="productCreateForm">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="product_name">Nama Produk <span class="required-mark">*</span></label>
                    <input type="text" id="product_name" name="product_name" class="form-control <?= ($validation->hasError('product_name')) ? 'is-invalid' : '' ?>"
                        value="<?= old('product_name') ?>" placeholder="Contoh: Laptop Pro 15">
                    <?php if ($validation->hasError('product_name')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('product_name') ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <input type="text" id="category" name="category" class="form-control"
                        value="<?= old('category') ?>" placeholder="Contoh: Electronics, Accessories">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control"
                    placeholder="Deskripsi produk..."><?= old('description') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Harga (Rp) <span class="required-mark">*</span></label>
                    <input type="number" id="price" name="price" class="form-control <?= ($validation->hasError('price')) ? 'is-invalid' : '' ?>"
                        value="<?= old('price') ?>" placeholder="0" min="0" step="100">
                    <?php if ($validation->hasError('price')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('price') ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="qty_in_stock">Stok <span class="required-mark">*</span></label>
                    <input type="number" id="qty_in_stock" name="qty_in_stock" class="form-control <?= ($validation->hasError('qty_in_stock')) ? 'is-invalid' : '' ?>"
                        value="<?= old('qty_in_stock', 0) ?>" placeholder="0" min="0">
                    <?php if ($validation->hasError('qty_in_stock')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('qty_in_stock') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitProduct">
                    <i class="fas fa-save"></i> Simpan Produk
                </button>
                <a href="<?= base_url('products') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
