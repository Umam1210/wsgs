<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-user-edit" style="color:var(--primary);margin-right:10px;"></i>Edit Pengguna</h2>
        <p>Perbarui data pengguna: <strong><?= esc($user['name']) ?></strong></p>
    </div>
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:640px;">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-user"></i> Form Edit Pengguna</span>
        <span style="font-size:12px; color:var(--text-muted);">ID: #<?= $user['user_id'] ?></span>
    </div>
    <div class="card-body">
        <form action="<?= base_url('users/update/' . $user['user_id']) ?>" method="POST" id="userEditForm">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama Lengkap <span class="required-mark">*</span></label>
                    <input type="text" id="name" name="name" class="form-control <?= $validation->hasError('name') ? 'is-invalid' : '' ?>"
                        value="<?= old('name', $user['name']) ?>" placeholder="Nama lengkap">
                    <?php if ($validation->hasError('name')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('name') ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="email">Email <span class="required-mark">*</span></label>
                    <input type="email" id="email" name="email" class="form-control <?= $validation->hasError('email') ? 'is-invalid' : '' ?>"
                        value="<?= old('email', $user['email']) ?>" placeholder="user@email.com">
                    <?php if ($validation->hasError('email')): ?>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-circle"></i><?= $validation->getError('email') ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" class="form-control"
                    value="<?= old('phone', $user['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" class="form-control"><?= old('address', $user['address'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="updateUser">
                    <i class="fas fa-save"></i> Perbarui Pengguna
                </button>
                <a href="<?= base_url('users') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
