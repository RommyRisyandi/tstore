<!-- Header -->
<header class="site-header">
    <!-- Topbar -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-social">
                <?php if(!empty($site->facebook)): ?>
                    <a href="<?php echo $site->facebook; ?>" class="topbar-social-item"><i class="fab fa-facebook-f"></i></a>
                <?php endif; ?>
                <?php if(!empty($site->instagram)): ?>
                    <a href="<?php echo $site->instagram; ?>" class="topbar-social-item"><i class="fab fa-instagram"></i></a>
                <?php endif; ?>
            </div>

            <?php if(!empty($site->alamat)): ?>
                <span class="topbar-child1"><i class="fas fa-map-marker-alt"></i> <?php echo $site->alamat; ?></span>
            <?php endif; ?>

            <div class="topbar-child2">
                <?php if(!empty($site->email)): ?>
                    <span class="topbar-email"><i class="fas fa-envelope"></i> <?php echo $site->email; ?></span>
                <?php endif; ?>
                <?php if(!empty($site->telepon)): ?>
                    <span class="topbar-email"><i class="fas fa-phone"></i> <?php echo $site->telepon; ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="main-nav">
        <div class="container">
            <div class="logo">
                <?php if(!empty($site->icon)): ?>
                <img class="logo-img" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="<?php echo html_escape($site->namaweb); ?>">
                <?php else: ?>
                <i class="fas fa-store"></i>
                <?php endif; ?>
                <span><?php echo $site->namaweb; ?></span>
            </div>

            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="nav-menu" id="mainNavMenu">
                <li><a href="<?php echo base_url(); ?>" class="<?php echo ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'user') ? 'active' : ''; ?>">Beranda</a></li>
                <li>
                    <a href="<?php echo base_url('produk'); ?>" class="<?php echo ($this->uri->segment(1) == 'produk') ? 'active' : ''; ?>">Produk &amp; Belanja <i class="fas fa-chevron-down" style="font-size: 0.6rem; margin-left: 0.25rem;"></i></a>
                    <ul class="sub-menu" id="subProduk">
                        <?php foreach($nav_produk as $np): ?>
                            <li><a href="<?php echo base_url('produk/kategori/'.$np->slug_kategori); ?>"><?php echo $np->nama_kategori; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li><a href="<?php echo base_url('kontak'); ?>">Kontak</a></li>
                <?php if($this->session->userdata('email')): ?>
                    <li><a href="<?php echo base_url('toko'); ?>">Toko Saya</a></li>
                    <li><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                    <li><a href="<?php echo base_url('masuk/logout'); ?>">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo base_url('registrasi'); ?>">Daftar</a></li>
                    <li><a href="<?php echo base_url('masuk'); ?>">Masuk</a></li>
                <?php endif; ?>
            </ul>

            <div class="header-icons">
                <a href="<?php echo base_url('belanja'); ?>" class="header-icon-btn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="header-notice" id="cartCount"><?php echo count($this->cart->contents()); ?></span>
                </a>
                <?php if($this->session->userdata('email')): ?>
                    <a href="<?php echo base_url('wishlist'); ?>" class="header-icon-btn">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="<?php echo base_url('dashboard'); ?>" class="header-icon-btn">
                        <i class="fas fa-user"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div id="mobileMenuOverlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 90; backdrop-filter: blur(2px);" onclick="closeMobileMenu()"></div>

<script>
function toggleMobileMenu() {
    var menu = document.getElementById('mainNavMenu');
    var overlay = document.getElementById('mobileMenuOverlay');
    var isOpen = menu.classList.toggle('active');
    overlay.style.display = isOpen ? 'block' : 'none';
}

function closeMobileMenu() {
    document.getElementById('mainNavMenu').classList.remove('active');
    document.getElementById('mobileMenuOverlay').style.display = 'none';
}

document.getElementById('mobileMenuToggle').addEventListener('click', toggleMobileMenu);

// Toggle submenu on mobile
var subMenuToggles = document.querySelectorAll('.nav-menu li > a');
subMenuToggles.forEach(function(link) {
    link.addEventListener('click', function(e) {
        if (window.innerWidth <= 1024) {
            var sub = this.nextElementSibling;
            if (sub && sub.classList.contains('sub-menu')) {
                e.preventDefault();
                var isOpen = sub.style.display === 'block';
                document.querySelectorAll('.sub-menu').forEach(function(s) { s.style.display = 'none'; });
                sub.style.display = isOpen ? 'none' : 'block';
            }
        }
    });
})
</script>
