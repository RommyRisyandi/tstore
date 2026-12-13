<?php
// LOAD DATA KONFIGURASI WEBSITE
$site 						= $this->konfigurasi_model->listing();
$nav_produk_footer 			= $this->konfigurasi_model->nav_produk();
?>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Kontak Kami</h4>
                <?php if(!empty($site->alamat)): ?>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo nl2br($site->alamat); ?></p>
                <?php endif; ?>
                <?php if(!empty($site->email)): ?>
                    <p><i class="fas fa-envelope"></i> <?php echo $site->email; ?></p>
                <?php endif; ?>
                <?php if(!empty($site->telepon)): ?>
                    <p><i class="fas fa-phone"></i> <?php echo $site->telepon; ?></p>
                <?php endif; ?>
                <div class="footer-socials">
                    <?php if(!empty($site->facebook)): ?>
                        <a href="<?php echo $site->facebook; ?>" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if(!empty($site->instagram)): ?>
                        <a href="<?php echo $site->instagram; ?>" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-col">
                <h4>Kategori Produk</h4>
                <ul>
                    <?php foreach($nav_produk_footer as $kat): ?>
                        <li><a href="<?php echo base_url('produk/kategori/'.$kat->slug_kategori); ?>"><?php echo $kat->nama_kategori; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Tautan</h4>
                <ul>
                    <li><a href="#">Cari Produk</a></li>
                    <li><a href="<?php echo base_url('kontak'); ?>">Tentang Kami</a></li>
                    <li><a href="<?php echo base_url('kontak'); ?>">Kontak Kami</a></li>
                    <li><a href="#">Pengembalian</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Bantuan</h4>
                <ul>
                    <li><a href="#">Lacak Pesanan</a></li>
                    <li><a href="#">Pengembalian</a></li>
                    <li><a href="#">Pengiriman</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>

            <div class="footer-col footer-newsletter">
                <h4>Newsletter</h4>
                <p>Berlangganan untuk menerima info terbaru dan promo menarik.</p>
                <form action="<?php echo base_url('newsletter/subscribe'); ?>" method="post">
                    <div class="newsletter-input">
                        <input type="email" name="email" placeholder="email@example.com" required>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <strong><?php echo $site->namaweb; ?></strong>. All rights reserved. | Dibuat dengan <i class="fas fa-heart" style="color: var(--brand);"></i> oleh T-Store</p>
        </div>
    </div>
</footer>

<!-- Back to top -->
<button id="backToTop" class="btn btn-primary btn-sm" style="position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 100; display: none;">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Container Selection1 -->
<div id="dropDownSelect1"></div>

<!-- Modal Video 01 -->
<div class="modal fade" id="modal-video-01" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document" data-dismiss="modal">
        <div class="close-mo-video-01 trans-0-4" data-dismiss="modal" aria-label="Close">&times;</div>
        <div class="wrap-video-mo-01">
            <div class="w-full wrap-pic-w op-0-0"><img src="<?php echo base_url(); ?>asset/images/icons/video-16-9.jpg" alt="IMG"></div>
            <div class="video-mo-01">
                <iframe src="https://www.youtube.com/embed/Nt8ZrWY2Cmk?rel=0&amp;showinfo=0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/bootstrap/js/popper.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/select2/select2.min.js"></script>
<script type="text/javascript">
    $(".selection-1").select2({
        minimumResultsForSearch: 20,
        dropdownParent: $('#dropDownSelect1')
    });
</script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/slick/slick.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>asset/js/slick-custom.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="<?php echo base_url(); ?>asset/vendor/lightbox2/js/lightbox.min.js"></script>
<!--===============================================================================================-->
<script src="<?php echo base_url(); ?>asset/vendor/sweetalert/sweetalert.min.js"></script>
<script src="<?php echo base_url(); ?>asset/js/main.js"></script>

<script>
    // Back to top button
    var backToTop = document.getElementById('backToTop');
    window.onscroll = function() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    };
    backToTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Auto-dismiss alerts
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() { alert.style.display = 'none'; }, 500);
        });
    }, 5000);

    // Confirm actions via data-confirm (satu mekanisme saja, jangan digabung onclick inline)
    var deleteLinks = document.querySelectorAll('[data-confirm]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm(link.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });
</script>

</body>
</html>
