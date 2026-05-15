// ShopCMS - Main JavaScript

// ===== DATE IN TOPBAR =====
(function() {
    const el = document.getElementById('topbarDate');
    if (!el) return;
    const now = new Date();
    el.textContent = now.toLocaleDateString('id-ID', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
})();

// ===== SIDEBAR TOGGLE (Mobile) =====
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar       = document.getElementById('sidebar');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('open');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 &&
            !sidebar.contains(e.target) &&
            !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
}

// ===== AUTO-DISMISS ALERTS =====
const alert = document.getElementById('alertMsg');
if (alert) {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        alert.style.opacity    = '0';
        alert.style.transform  = 'translateY(-8px)';
        setTimeout(() => alert.remove(), 500);
    }, 4000);
}

// ===== DELETE MODAL =====
function confirmDelete(url, name) {
    const modal     = document.getElementById('deleteModal');
    const confirmBtn = document.getElementById('deleteConfirmBtn');
    const textEl    = document.getElementById('deleteModalText');

    if (name) {
        textEl.textContent = `Apakah Anda yakin ingin menghapus "${name}"? Tindakan ini tidak dapat dibatalkan.`;
    }

    confirmBtn.href = url;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Close modal on overlay click
const deleteModal = document.getElementById('deleteModal');
if (deleteModal) {
    deleteModal.addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
}

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});

// ===== PRICE FORMATTER =====
function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency', currency: 'IDR', minimumFractionDigits: 0
    }).format(amount);
}

// ===== AUTO CALCULATE TOTAL IN TRANSACTION FORM =====
(function() {
    const productSelect = document.getElementById('product_id');
    const qtyInput      = document.getElementById('qty');
    const totalDisplay  = document.getElementById('totalDisplay');
    const stockDisplay  = document.getElementById('stockDisplay');

    if (!productSelect || !qtyInput) return;

    function calculate() {
        const selected = productSelect.options[productSelect.selectedIndex];
        const price    = parseFloat(selected.dataset.price || 0);
        const stock    = parseInt(selected.dataset.stock  || 0);
        const qty      = parseInt(qtyInput.value) || 0;

        if (stockDisplay) {
            stockDisplay.textContent = `Stok tersedia: ${stock}`;
            stockDisplay.style.color = stock > 0 ? '#10b981' : '#ef4444';
        }

        if (totalDisplay) {
            totalDisplay.textContent = qty > 0 ? formatRupiah(price * qty) : '-';
        }

        qtyInput.max = stock;
    }

    productSelect.addEventListener('change', calculate);
    qtyInput.addEventListener('input', calculate);
    calculate();
})();
