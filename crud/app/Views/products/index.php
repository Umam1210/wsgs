<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-box-open" style="color:var(--primary);margin-right:10px;"></i>Manajemen Produk</h2>
        <p>Kelola data produk yang tersedia di toko</p>
    </div>
    <a href="<?= base_url('products/create') ?>" class="btn btn-primary" id="addProductBtn">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

<!-- Search & Filter -->
<div class="card">
    <div class="card-body" style="padding: 16px 22px;">
        <form method="GET" action="<?= base_url('products') ?>" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama produk..." value="<?= esc($search ?? '') ?>">
            </div>
            <select name="category" class="form-control" style="width:180px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= esc($cat) ?>" <?= ($category ?? '') === $cat ? 'selected' : '' ?>>
                    <?= esc($cat) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            <?php if ($search || $category): ?>
            <a href="<?= base_url('products') ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-list"></i> Daftar Produk
            <span class="badge badge-primary" style="font-size:12px; font-weight:600;"><?= count($products) ?></span>
        </span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Tidak ada produk ditemukan</h3>
            <p>Coba ubah filter pencarian atau <a href="<?= base_url('products/create') ?>">tambah produk baru</a></p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $i => $product): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= esc($product['product_name']) ?></strong>
                        <?php if ($product['description']): ?>
                        <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">
                            <?= esc(substr($product['description'], 0, 60)) ?><?= strlen($product['description']) > 60 ? '...' : '' ?>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product['category']): ?>
                        <span class="badge badge-primary"><?= esc($product['category']) ?></span>
                        <?php else: ?>
                        <span class="badge badge-secondary">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="price">Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($product['qty_in_stock'] <= 5): ?>
                            <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> <?= $product['qty_in_stock'] ?></span>
                        <?php elseif ($product['qty_in_stock'] <= 20): ?>
                            <span class="badge badge-warning"><?= $product['qty_in_stock'] ?></span>
                        <?php else: ?>
                            <span class="badge badge-success"><?= $product['qty_in_stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= base_url('products/edit/' . $product['product_id']) ?>"
                               class="btn btn-warning btn-sm" id="editProduct<?= $product['product_id'] ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete('<?= base_url('products/delete/' . $product['product_id']) ?>',
                                '<?= esc($product['product_name']) ?>')"
                                class="btn btn-danger btn-sm" id="delProduct<?= $product['product_id'] ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
