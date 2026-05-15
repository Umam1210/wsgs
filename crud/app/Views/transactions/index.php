<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-shopping-cart" style="color:var(--primary);margin-right:10px;"></i>Transaksi Pembelian</h2>
        <p>Kelola semua transaksi pembelian produk</p>
    </div>
    <a href="<?= base_url('transactions/create') ?>" class="btn btn-primary" id="addTransactionBtn">
        <i class="fas fa-plus"></i> Buat Transaksi
    </a>
</div>

<!-- Filter -->
<div class="card">
    <div class="card-body" style="padding:16px 22px;">
        <form method="GET" action="<?= base_url('transactions') ?>" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama pembeli atau produk..." value="<?= esc($search ?? '') ?>">
            </div>
            <select name="status" class="form-control" style="width:160px;">
                <option value="">Semua Status</option>
                <option value="pending"    <?= ($status ?? '') === 'pending'    ? 'selected' : '' ?>>Pending</option>
                <option value="processing" <?= ($status ?? '') === 'processing' ? 'selected' : '' ?>>Diproses</option>
                <option value="completed"  <?= ($status ?? '') === 'completed'  ? 'selected' : '' ?>>Selesai</option>
                <option value="cancelled"  <?= ($status ?? '') === 'cancelled'  ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
            <?php if ($search || $status): ?>
            <a href="<?= base_url('transactions') ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-receipt"></i> Daftar Transaksi
            <span class="badge badge-primary"><?= count($transactions) ?></span>
        </span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($transactions)): ?>
        <div class="empty-state">
            <i class="fas fa-receipt"></i>
            <h3>Tidak ada transaksi</h3>
            <p><a href="<?= base_url('transactions/create') ?>">Buat transaksi pertama</a></p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $i => $tx): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= esc($tx['user_name'] ?? '—') ?></strong></td>
                    <td><?= esc($tx['product_name'] ?? '—') ?></td>
                    <td>
                        <span class="badge badge-secondary"><?= $tx['qty'] ?>x</span>
                    </td>
                    <td><?= esc($tx['payment_method']) ?></td>
                    <td class="price">Rp <?= number_format($tx['total_price'], 0, ',', '.') ?></td>
                    <td><?= view('partials/status_badge', ['status' => $tx['status']]) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($tx['created_at'])) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= base_url('transactions/show/' . $tx['transaction_id']) ?>"
                               class="btn btn-info btn-sm" id="viewTx<?= $tx['transaction_id'] ?>"
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= base_url('transactions/edit/' . $tx['transaction_id']) ?>"
                               class="btn btn-warning btn-sm" id="editTx<?= $tx['transaction_id'] ?>"
                               title="Edit Status">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete('<?= base_url('transactions/delete/' . $tx['transaction_id']) ?>',
                                'transaksi #<?= $tx['transaction_id'] ?>')"
                                class="btn btn-danger btn-sm" id="delTx<?= $tx['transaction_id'] ?>">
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
