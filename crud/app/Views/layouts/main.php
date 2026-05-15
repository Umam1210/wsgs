<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'CMS Toko') ?> — ShopCMS</title>
    <meta name="description" content="Sistem Manajemen Produk dan Transaksi - ShopCMS">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-store"></i>
            </div>
            <span class="brand-name">ShopCMS</span>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-label">Menu Utama</span>
                <a href="<?= base_url('/') ?>" class="nav-item <?= uri_string() === '' || uri_string() === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-section">
                <span class="nav-section-label">Manajemen</span>
                <a href="<?= base_url('products') ?>" class="nav-item <?= str_starts_with(uri_string(), 'products') ? 'active' : '' ?>">
                    <i class="fas fa-box-open"></i>
                    <span>Produk</span>
                </a>
                <a href="<?= base_url('users') ?>" class="nav-item <?= str_starts_with(uri_string(), 'users') ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Pengguna</span>
                </a>
                <a href="<?= base_url('transactions') ?>" class="nav-item <?= str_starts_with(uri_string(), 'transactions') ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Transaksi</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="footer-info">
                <i class="fas fa-circle status-dot"></i>
                <span>Sistem Aktif</span>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">
                <h1><?= esc($title ?? 'Dashboard') ?></h1>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="content">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success" id="alertMsg">
                    <i class="fas fa-check-circle"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" id="alertMsg">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal" style="display:none;">
        <div class="modal-box">
            <div class="modal-icon">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h3>Konfirmasi Hapus</h3>
            <p id="deleteModalText">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <a href="#" class="btn btn-danger" id="deleteConfirmBtn">Ya, Hapus</a>
            </div>
        </div>
    </div>

    <script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
