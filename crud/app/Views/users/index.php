<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h2><i class="fas fa-users" style="color:var(--primary);margin-right:10px;"></i>Manajemen Pengguna</h2>
        <p>Kelola data pengguna / pelanggan</p>
    </div>
    <a href="<?= base_url('users/create') ?>" class="btn btn-primary" id="addUserBtn">
        <i class="fas fa-user-plus"></i> Tambah Pengguna
    </a>
</div>

<!-- Search -->
<div class="card">
    <div class="card-body" style="padding:16px 22px;">
        <form method="GET" action="<?= base_url('users') ?>" class="search-bar">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                    placeholder="Cari nama, email, atau telepon..." value="<?= esc($search ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
            <?php if ($search): ?>
            <a href="<?= base_url('users') ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-list"></i> Daftar Pengguna
            <span class="badge badge-primary"><?= count($users) ?></span>
        </span>
    </div>
    <div class="table-wrapper">
        <?php if (empty($users)): ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h3>Tidak ada pengguna</h3>
            <p><a href="<?= base_url('users/create') ?>">Tambah pengguna pertama</a></p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $user): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= esc($user['name']) ?></strong></td>
                    <td style="color:var(--secondary);"><?= esc($user['email']) ?></td>
                    <td><?= esc($user['phone'] ?? '—') ?></td>
                    <td style="max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        <?= esc($user['address'] ?? '—') ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="<?= base_url('users/edit/' . $user['user_id']) ?>"
                               class="btn btn-warning btn-sm" id="editUser<?= $user['user_id'] ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete('<?= base_url('users/delete/' . $user['user_id']) ?>',
                                '<?= esc($user['name']) ?>')"
                                class="btn btn-danger btn-sm" id="delUser<?= $user['user_id'] ?>">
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
