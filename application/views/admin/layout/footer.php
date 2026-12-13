            </div>
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container -->
</main>

<footer class="admin-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <?php if(!empty($site) && !empty($site->icon)): ?><img class="footer-logo-img" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="T-Store"> <?php else: ?><i class="fas fa-store"></i> <?php endif; ?><strong>T-Store Admin</strong>
        </div>
        <div class="footer-copy">
            &copy; <?php echo date('Y'); ?> T-Store. All rights reserved.
        </div>
        <div class="footer-version">
            <span>v2.4.0</span>
        </div>
    </div>
</footer>

</div>
<!-- ./admin-wrapper -->

<!-- jQuery 3 -->
<script src="<?php echo base_url();?>asset/vendor/jquery/jquery-3.2.1.min.js"></script>
<!-- Popper (wajib dimuat sebelum Bootstrap 4, tanpa ini script Bootstrap berhenti di tengah dan modal tidak terpasang) -->
<script src="<?php echo base_url();?>asset/vendor/bootstrap/js/popper.min.js"></script>
<!-- Bootstrap 4 JS -->
<script src="<?php echo base_url();?>asset/vendor/bootstrap/js/bootstrap.min.js"></script>
<!-- DataTables -->
<!-- DataTables vendor files tidak disertakan di proyek ini; tabel distyle lewat admin-modern.css -->
<!-- Admin Modern App JS -->
<script src="<?php echo base_url();?>asset/js/admin-modern.js?v=20261213f"></script>

<!-- page script -->
<script>
  $(function () {
    if (!$.fn || !$.fn.DataTable) { return; }
    $('#example1').DataTable({
      'responsive': true,
      'autoWidth': false,
    })
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'responsive': true,
    })
  })
</script>

</body>
</html>
