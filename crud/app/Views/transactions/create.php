<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-cart-plus" style="color:var(--primary);margin-right:10px;"></i>Buat Transaksi</h2>
        <p>Form pembelian produk baru</p>
    </div>
    <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div style="display:grid; grid-template-columns:1fr 340px; gap:20px; align-items:start;">
    <!-- Form -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-shopping-bag"></i> Detail Pembelian</span>
        </div>
        <div class="card-body">
            <form action="<?= base_url('transactions/store') ?>" method="POST" id="txCreateForm">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="user_id">Pembeli <span class="required-mark">*</span></label>
                    <select id="user_id" name="user_id" class="form-control <?= $validation->hasError('user_id') ? 'is-invalid' : '' ?>">
                        <option value="">— Pilih Pembeli —</option>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user['user_id'] ?>" <?= old('user_id') == $user['user_id'] ? 'selected' : '' ?>>
                            <?= esc($user['name']) ?> (<?= esc($user['email']) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation->hasError('user_id')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('user_id') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="product_id">Produk <span class="required-mark">*</span></label>
                    <select id="product_id" name="product_id" class="form-control <?= $validation->hasError('product_id') ? 'is-invalid' : '' ?>">
                        <option value="">— Pilih Produk —</option>
                        <?php foreach ($products as $product): ?>
                        <option value="<?= $product['product_id'] ?>"
                            data-price="<?= $product['price'] ?>"
                            data-stock="<?= $product['qty_in_stock'] ?>"
                            <?= old('product_id') == $product['product_id'] ? 'selected' : '' ?>>
                            <?= esc($product['product_name']) ?> — Rp <?= number_format($product['price'], 0, ',', '.') ?> (stok: <?= $product['qty_in_stock'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <small id="stockDisplay" style="color:var(--text-muted); font-size:12px;"></small>
                    <?php if ($validation->hasError('product_id')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('product_id') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="qty">Jumlah <span class="required-mark">*</span></label>
                        <input type="number" id="qty" name="qty" class="form-control <?= $validation->hasError('qty') ? 'is-invalid' : '' ?>"
                            value="<?= old('qty', 1) ?>" min="1" placeholder="1">
                        <?php if ($validation->hasError('qty')): ?>
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('qty') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran <span class="required-mark">*</span></label>
                        <select id="payment_method" name="payment_method" class="form-control <?= $validation->hasError('payment_method') ? 'is-invalid' : '' ?>">
                            <option value="">— Pilih Metode —</option>
                            <?php foreach (['Transfer Bank','QRIS','COD','Kartu Kredit','Dompet Digital'] as $method): ?>
                            <option value="<?= $method ?>" <?= old('payment_method') === $method ? 'selected' : '' ?>><?= $method ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($validation->hasError('payment_method')): ?>
                        <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('payment_method') ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">Status Awal</label>
                    <select id="status" name="status" class="form-control">
                        <option value="pending"    <?= old('status') === 'pending'    ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= old('status') === 'processing' ? 'selected' : '' ?>>Diproses</option>
                        <option value="completed"  <?= old('status') === 'completed'  ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>
                    <textarea id="notes" name="notes" class="form-control" placeholder="Catatan tambahan..."><?= old('notes') ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="submitTx">
                        <i class="fas fa-shopping-cart"></i> Proses Transaksi
                    </button>
                    <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Box -->
    <div class="card" style="position:sticky; top: calc(var(--topbar-height) + 16px);">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt"></i> Ringkasan</span>
        </div>
        <div class="card-body">
            <div style="display:flex; flex-direction:column; gap:14px;">
                <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--border);">
                    <span style="color:var(--text-muted); font-size:13px;">Produk dipilih</span>
                    <span id="summaryProduct" style="color:var(--text-primary); font-size:13px; font-weight:500; text-align:right; max-width:180px;">—</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid var(--border);">
                    <span style="color:var(--text-muted); font-size:13px;">Jumlah</span>
                    <span id="summaryQty" style="color:var(--text-primary); font-size:13px; font-weight:500;">—</span>
                </div>
                <div style="display:flex; justify-content:space-between; padding:14px 0;">
                    <span style="color:var(--text-muted); font-size:14px; font-weight:600;">Total</span>
                    <span id="totalDisplay" style="font-size:20px; font-weight:700; color:var(--success);">—</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Extended summary update
(function() {
    const productSel = document.getElementById('product_id');
    const qtyInput   = document.getElementById('qty');
    const summProd   = document.getElementById('summaryProduct');
    const summQty    = document.getElementById('summaryQty');

    function update() {
        const opt   = productSel.options[productSel.selectedIndex];
        const name  = opt?.text?.split(' — ')[0] || '—';
        const qty   = qtyInput?.value || '—';
        if (summProd) summProd.textContent = name;
        if (summQty)  summQty.textContent  = qty + (qty !== '—' ? 'x' : '');
    }

    productSel?.addEventListener('change', update);
    qtyInput?.addEventListener('input', update);
    update();
})();
</script>

<?= $this->endSection() ?>
