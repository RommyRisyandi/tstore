<!-- Galeri Foto Toko -->
<section class="bgwhite p-t-70 p-b-100">
<div class="container">
<div class="pos-relative">
	<div class="bgwhite">
		<h1><?php echo $title; ?></h1><hr>
		<div class="clearfix"></div>

		<?php if($this->session->flashdata('sukses')) {
			echo '<div class="alert alert-success">';
			echo $this->session->flashdata('sukses');
			echo '</div>';
		} ?>
		<?php if($this->session->flashdata('warning')) {
			echo '<div class="alert alert-warning">';
			echo $this->session->flashdata('warning');
			echo '</div>';
		} ?>

		<p>
			<a href="<?php echo base_url('toko'); ?>" class="btn btn-info btn-sm"><i class="fa fa-arrow-left"></i> Kembali ke Toko</a>
			<a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#uploadFotoModal"><i class="fa fa-plus"></i> Upload Foto</a>
		</p>

		<?php if(!empty($foto_list)) { ?>
		<div class="row">
			<?php foreach($foto_list as $foto) { ?>
			<div class="col-md-3 col-sm-4 col-xs-6 margin-bottom-20">
				<div class="box box-solid">
					<div class="box-body">
						<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$foto->nama_file)?>" class="img-responsive" style="width:100%; height:150px; object-fit:cover;">
					</div>
					<div class="box-footer text-center">
						<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-foto-toko-<?php echo $foto->id_toko_foto; ?>"><i class="fas fa-trash"></i> Hapus</button>
<div class="modal fade" id="delete-foto-toko-<?php echo $foto->id_toko_foto; ?>" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">
<div class="modal-header"><h4 class="modal-title"><i class="fas fa-trash"></i> Hapus Foto Toko</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
<div class="modal-body"><div class="callout callout-warning"><i class="fas fa-triangle-exclamation"></i> Yakin hapus foto ini?</div></div>
<div class="modal-footer"><button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button><a href="<?php echo base_url('toko/foto_hapus/'.$foto->id_toko_foto); ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a></div>
</div></div></div>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
		<?php } else { ?>
		<div class="alert alert-info">Belum ada foto tambahan. Upload foto pertama Anda.</div>
		<?php } ?>

	</div>
</div>
</div>
</section>

<!-- Modal Upload Foto -->
<div class="modal fade" id="uploadFotoModal">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title">Upload Foto Toko</h4>
			</div>
			<div class="modal-body">
				<?php echo form_open_multipart(base_url('toko/foto_upload'), 'class="form-horizontal"'); ?>
				<div class="form-group">
					<label class="col-sm-3 control-label">Pilih Foto</label>
					<div class="col-sm-9">
						<input type="file" name="foto[]" class="form-control" multiple="multiple" required>
						<p class="help-block" style="color:#666; font-size:12px;">Keterangan: tipe file gif|jpg|jpeg|png, maks. 2,34 MB per file, dimensi maks. 2024Ã—2024 px.</p>
					</div>
				</div>
				<div class="form-group">
					<div class="col-sm-offset-3 col-sm-9">
						<button type="submit" class="btn btn-success"><i class="fa fa-upload"></i> Upload</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
					</div>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>

