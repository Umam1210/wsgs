<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-edit" style="color:var(--primary);margin-right:10px;"></i>Update Status Transaksi</h2>
        <p>Transaksi #<?= $transaction['transaction_id'] ?></p>
    </div>
    <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:540px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-sync-alt"></i> Ubah Status</span>
    </div>
    <div class="card-body">
        <!-- Transaction Info Summary -->
        <div style="background:var(--bg-elevated); border-radius:12px; padding:16px; margin-bottom:20px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div>
                    <div style="font-size:11px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.06em;">Pembeli</div>
                    <div style="font-weight:600; color:var(--text-primary); margin-top:3px;">
                        <?php
                        // Find user name
                        $buyerName = '—';
                        foreach ($users as $u) {
                            if ($u['user_id'] == $transaction['user_id']) {
                                $buyerName = $u['name'];
                                break;
                            }
                        }
                        echo esc($buyerName);
                        ?>
                    </div>
                </div>
                <div>
                    <div style="font-size:11px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.06em;">Total</div>
                    <div style="font-weight:700; color:var(--success); margin-top:3px;">
                        Rp <?= number_format($transaction['total_price'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <form action="<?= base_url('transactions/update/' . $transaction['transaction_id']) ?>" method="POST" id="txEditForm">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="status">Status Transaksi <span class="required-mark">*</span></label>
                <select id="status" name="status" class="form-control">
                    <?php foreach (['pending' => 'Pending', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $transaction['status'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes" class="form-control"
                    placeholder="Catatan tambahan..."><?= esc($transaction['notes'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="updateTx">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="<?= base_url('transactions') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
