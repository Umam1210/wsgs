<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-file-invoice" style="color:var(--primary);margin-right:10px;"></i>Detail Transaksi</h2>
        <p>Transaksi #<?= $transaction['transaction_id'] ?></p>
    </div>
    <div class="btn-group">
        <a href="<?= base_url('transactions/edit/' . $transaction['transaction_id']) ?>" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Status
        </a>
        <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <!-- Transaction Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt"></i> Info Transaksi</span>
            <?= view('partials/status_badge', ['status' => $transaction['status']]) ?>
        </div>
        <div class="card-body">
            <div class="detail-grid" style="grid-template-columns:1fr;">
                <div class="detail-item">
                    <div class="detail-label">ID Transaksi</div>
                    <div class="detail-value">#<?= $transaction['transaction_id'] ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Metode Pembayaran</div>
                    <div class="detail-value"><?= esc($transaction['payment_method']) ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Jumlah</div>
                    <div class="detail-value"><?= $transaction['qty'] ?>x unit</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Harga Satuan</div>
                    <div class="detail-value price">Rp <?= number_format($transaction['unit_price'], 0, ',', '.') ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Total Pembayaran</div>
                    <div class="detail-value" style="font-size:22px; font-weight:700; color:var(--success);">
                        Rp <?= number_format($transaction['total_price'], 0, ',', '.') ?>
                    </div>
                </div>
                <?php if ($transaction['notes']): ?>
                <div class="detail-item">
                    <div class="detail-label">Catatan</div>
                    <div class="detail-value"><?= esc($transaction['notes']) ?></div>
                </div>
                <?php endif; ?>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Transaksi</div>
                    <div class="detail-value"><?= date('d F Y, H:i', strtotime($transaction['created_at'])) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:20px;">
        <!-- Buyer Info -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-user"></i> Pembeli</span>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="grid-template-columns:1fr;">
                    <div class="detail-item">
                        <div class="detail-label">Nama</div>
                        <div class="detail-value"><?= esc($transaction['user_name'] ?? '—') ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Email</div>
                        <div class="detail-value" style="color:var(--secondary);"><?= esc($transaction['user_email'] ?? '—') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-box"></i> Produk</span>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="grid-template-columns:1fr;">
                    <div class="detail-item">
                        <div class="detail-label">Nama Produk</div>
                        <div class="detail-value"><?= esc($transaction['product_name'] ?? '—') ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Harga Saat Ini</div>
                        <div class="detail-value price">Rp <?= number_format($transaction['current_price'] ?? 0, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
