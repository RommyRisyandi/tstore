<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-user-<?php echo $home->id_user; ?>">
 <i class="fas fa-trash"></i> Hapus
 </button>

 <div class="modal fade" id="delete-user-<?php echo $home->id_user; ?>" tabindex="-1" role="dialog" aria-labelledby="deleteUserLabel-<?php echo $home->id_user; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="deleteUserLabel-<?php echo $home->id_user; ?>"><i class="fas fa-user-xmark"></i> Hapus Akun</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="callout callout-warning">
        <i class="fas fa-triangle-exclamation"></i> Yakin hapus akun ini?
      </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button>
        <a href="<?php echo base_url('admin/home/delete/'.$home->id_user) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
