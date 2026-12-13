<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-<?php echo $slider->id_slider; ?>">
 <i class="fas fa-trash"></i> Hapus
 </button>

 <div class="modal fade" id="delete-<?php echo $slider->id_slider; ?>">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title text-center">Hapus Slider</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="callout callout-warning">
        <i class="fas fa-triangle-exclamation"></i> Yakin hapus slider ini?
      </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button>
        <a href="<?php echo base_url('admin/slider/delete/'.$slider->id_slider) ?> " class="btn btn-danger"><i class="fas fa-trash"></i> Ya</a>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->