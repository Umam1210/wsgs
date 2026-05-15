<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-box-open"></i></div>
        <div class="stat-value"><?= $totalProducts ?></div>
        <div class="stat-label">Total Produk</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-value"><?= $totalUsers ?></div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-value"><?= $stats['totalOrders'] ?></div>
        <div class="stat-label">Total Transaksi</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-wallet"></i></div>
        <div class="stat-value" style="font-size:18px;">
            <?= 'Rp ' . number_format($stats['totalRevenue'], 0, ',', '.') ?>
        </div>
        <div class="stat-label">Total Pendapatan</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; flex-wrap:wrap;">
    <!-- Recent Transactions -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-history"></i> Transaksi Terbaru</span>
            <a href="<?= base_url('transactions') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> Lihat Semua
            </a>
        </div>
        <div class="table-wrapper">
            <?php if (empty($recentTx)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum ada transaksi</h3>
                    <p>Tambahkan transaksi pertama Anda</p>
                </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pembeli</th>
                        <th>Produk</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTx as $i => $tx): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= esc($tx['user_name'] ?? '-') ?></strong></td>
                        <td><?= esc($tx['product_name'] ?? '-') ?></td>
                        <td><?= esc($tx['payment_method']) ?></td>
                        <td class="price">Rp <?= number_format($tx['total_price'], 0, ',', '.') ?></td>
                        <td><?= view('partials/status_badge', ['status' => $tx['status']]) ?></td>
                        <td><?= date('d/m/Y', strtotime($tx['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status Summary -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-bar"></i> Ringkasan Status</span>
        </div>
        <div class="card-body">
            <div style="display:flex; flex-direction:column; gap:16px;">
                <div style="display:flex; justify-content:space-between; align-items:center; padding:12px; background:var(--bg-elevated); border-radius:10px;">
                    <span style="color:var(--text-secondary)"><i class="fas fa-clock" style="color:#f59e0b; margin-right:8px;"></i>Pending</span>
                    <span class="badge badge-warning"><?= $stats['pendingOrders'] ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; padding:12px; background:var(--bg-elevated); border-radius:10px;">
                    <span style="color:var(--text-secondary)"><i class="fas fa-check-circle" style="color:#10b981; margin-right:8px;"></i>Selesai</span>
                    <span class="badge badge-success"><?= $stats['completedOrders'] ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-exclamation-triangle"></i> Stok Menipis</span>
        </div>
        <div class="card-body">
            <?php if (empty($lowStockProducts)): ?>
                <div style="text-align:center; padding:20px; color:var(--text-muted);">
                    <i class="fas fa-check" style="font-size:32px; color:#10b981; display:block; margin-bottom:8px;"></i>
                    Semua stok aman
                </div>
            <?php else: ?>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <?php foreach ($lowStockProducts as $p): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; background:var(--bg-elevated); border-radius:10px;">
                        <span style="color:var(--text-secondary); font-size:13px;"><?= esc($p['product_name']) ?></span>
                        <span class="badge badge-danger"><?= $p['qty_in_stock'] ?> sisa</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
