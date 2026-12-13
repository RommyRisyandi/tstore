<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <?php if(!empty($site) && !empty($site->icon)): ?>
        <img class="sidebar-logo-img" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="T-Store">
        <?php else: ?>
        <i class="fas fa-store"></i>
        <?php endif; ?>
        <span>T-Store Admin</span>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-header">MAIN NAVIGATION</div>

        <!-- Dashboard -->
        <div class="nav-item">
            <a href="<?php echo base_url('admin/dashboard'); ?>" class="nav-link <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Transaksi -->
        <div class="nav-item">
            <a href="<?php echo base_url('admin/transaksi'); ?>" class="nav-link <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'transaksi') ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Transaksi</span>
            </a>
        </div>

        <!-- Produk -->
        <div class="nav-item treeview" id="menuProduk">
            <a href="#" class="nav-link <?php echo in_array($this->uri->segment(2), ['produk', 'kategori']) ? 'active' : ''; ?>" onclick="toggleTreeview('menuProduk')">
                <i class="fas fa-box"></i>
                <span>Produk</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <ul class="treeview-menu" id="menuProdukSub">
                <li class="treeview-item"><a href="<?php echo base_url('admin/produk'); ?>">Data Produk</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/produk/tambah'); ?>">Tambah Produk</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/kategori'); ?>">Kategori Produk</a></li>
            </ul>
        </div>

        <!-- Rekening -->
        <div class="nav-item">
            <a href="<?php echo base_url('admin/rekening'); ?>" class="nav-link <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'rekening') ? 'active' : ''; ?>">
                <i class="fas fa-credit-card"></i>
                <span>Data Rekening</span>
            </a>
        </div>

        <!-- User -->
        <div class="nav-item treeview" id="menuUser">
            <a href="#" class="nav-link <?php echo in_array($this->uri->segment(2), ['home']) ? 'active' : ''; ?>" onclick="toggleTreeview('menuUser')">
                <i class="fas fa-users"></i>
                <span>User</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <ul class="treeview-menu" id="menuUserSub">
                <li class="treeview-item"><a href="<?php echo base_url('admin/home'); ?>">Data User</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/home/tambah'); ?>">Tambah User</a></li>
            </ul>
        </div>

        <!-- Konfigurasi -->
        <div class="nav-item treeview" id="menuKonfigurasi">
            <a href="#" class="nav-link <?php echo in_array($this->uri->segment(2), ['konfigurasi', 'slider']) ? 'active' : ''; ?>" onclick="toggleTreeview('menuKonfigurasi')">
                <i class="fas fa-cog"></i>
                <span>Konfigurasi</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <ul class="treeview-menu" id="menuKonfigurasiSub">
                <li class="treeview-item"><a href="<?php echo base_url('admin/konfigurasi'); ?>">Konfigurasi Umum</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/konfigurasi/logo'); ?>">Konfigurasi Logo</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/konfigurasi/icon'); ?>">Konfigurasi Icon</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/slider'); ?>">Slider</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/slider/tambah'); ?>">Tambah Slider</a></li>
            </ul>
        </div>

        <!-- Review -->
        <div class="nav-item">
            <a href="<?php echo base_url('admin/review'); ?>" class="nav-link <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'review') ? 'active' : ''; ?>">
                <i class="fas fa-comment"></i>
                <span>Data Ulasan</span>
            </a>
        </div>

        <!-- Wishlist -->
        <div class="nav-item">
            <a href="<?php echo base_url('admin/wishlist'); ?>" class="nav-link <?php echo ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'wishlist') ? 'active' : ''; ?>">
                <i class="fas fa-heart"></i>
                <span>Data Wishlist</span>
            </a>
        </div>

        <!-- Promosi -->
        <div class="nav-item treeview" id="menuPromosi">
            <a href="#" class="nav-link <?php echo in_array($this->uri->segment(2), ['productdiscount', 'voucher', 'shippingpromotion']) ? 'active' : ''; ?>" onclick="toggleTreeview('menuPromosi')">
                <i class="fas fa-percent"></i>
                <span>Promosi</span>
                <i class="fas fa-chevron-right arrow"></i>
            </a>
            <ul class="treeview-menu" id="menuPromosiSub">
                <li class="treeview-item"><a href="<?php echo base_url('admin/productdiscount'); ?>">Diskon Produk</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/voucher'); ?>">Voucher Diskon</a></li>
                <li class="treeview-item"><a href="<?php echo base_url('admin/shippingpromotion'); ?>">Gratis Ongkir</a></li>
            </ul>
        </div>

    </div>
</aside>

<!-- Main Content Wrapper -->
<main class="admin-main" id="adminMain">
    <div class="container">

<!-- Sidebar Overlay -->
<div class="admin-sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<script>
function toggleTreeview(menuId) {
    var sub = document.getElementById(menuId + 'Sub');
    var arrow = document.getElementById(menuId).querySelector('.arrow');
    var isOpen = sub.style.display === 'block';
    
    // Close all other submenus
    document.querySelectorAll('.treeview-menu').forEach(function(el) {
        el.style.display = 'none';
    });
    document.querySelectorAll('.arrow').forEach(function(el) {
        el.style.transform = 'rotate(0deg)';
    });
    
    if (!isOpen) {
        sub.style.display = 'block';
        arrow.style.transform = 'rotate(90deg)';
    }
}

function closeSidebar() {
    var sidebar = document.getElementById('adminSidebar');
    sidebar.classList.remove('open');
}

// Toggle sidebar (hamburger) ditangani satu kali oleh asset/js/admin-modern.js —
// jangan ditambah handler lain di sini agar tidak terjadi toggle ganda.
</script>
