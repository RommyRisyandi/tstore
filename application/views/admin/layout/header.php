<!-- Main Header -->
<header class="admin-header">
    <div class="header-left">
        <button class="mobile-menu-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a href="<?php echo base_url('admin/dashboard'); ?>" class="admin-logo">
            <?php if(!empty($site) && !empty($site->icon)): ?><img class="admin-logo-img" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="T-Store"> <?php else: ?><i class="fas fa-store"></i> <?php endif; ?><span>T-Store Admin</span>
        </a>
        <div class="header-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Cari data..." id="adminSearch">
        </div>
    </div>
    <div class="header-right">
        <div class="user-profile" onclick="toggleUserMenu()">
            <div class="user-avatar">
                <?php echo strtoupper(substr($this->session->userdata('nama'), 0, 1)); ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?php echo $this->session->userdata('nama'); ?></div>
                <div class="user-role"><?php echo $this->session->userdata('akses_level'); ?></div>
            </div>
            <i class="fas fa-chevron-down" style="font-size: 0.6rem; margin-left: 0.5rem;"></i>
        </div>
        <a href="<?php echo base_url('login/logout'); ?>" class="btn btn-danger btn-sm" style="padding: 0.5rem 1rem;">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </div>
</header>

<!-- User Dropdown Menu -->
<div id="userMenu" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; min-width: 200px; background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--border-radius); box-shadow: var(--shadow-lg); z-index: 1000; padding: 0.5rem 0;">
    <a href="<?php echo base_url('admin/dashboard'); ?>" style="display: block; padding: 0.75rem 1.25rem; color: var(--gray-700); font-size: 0.875rem; transition: var(--transition);">
        <i class="fas fa-tachometer-alt" style="margin-right: 0.5rem; color: var(--primary);"></i> Dashboard
    </a>
    <a href="#" style="display: block; padding: 0.75rem 1.25rem; color: var(--gray-700); font-size: 0.875rem; transition: var(--transition); border-top: 1px solid var(--gray-200);">
        <i class="fas fa-user" style="margin-right: 0.5rem; color: var(--primary);"></i> Profil Saya
    </a>
    <a href="<?php echo base_url('login/logout'); ?>" style="display: block; padding: 0.75rem 1.25rem; color: var(--danger); font-size: 0.875rem; transition: var(--transition); border-top: 1px solid var(--gray-200);">
        <i class="fas fa-sign-out-alt" style="margin-right: 0.5rem;"></i> Keluar
    </a>
</div>

<script>
function toggleUserMenu() {
    var menu = document.getElementById('userMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}
window.onclick = function(event) {
    if (!event.target.closest('.user-profile')) {
        document.getElementById('userMenu').style.display = 'none';
    }
}
</script>
