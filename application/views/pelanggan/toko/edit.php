<!-- Edit Toko -->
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
		<?php if(isset($error)) {
			echo '<div class="alert alert-warning">';
			echo $error;
			echo '</div>';
		} ?>

		<div class="col-md-12">
			<?php echo validation_errors('<div class="alert alert-warning">','</div>'); ?>
			<?php echo form_open_multipart(base_url('toko/edit'), 'class="leave-comment"'); ?>
			<input type="hidden" name="id_toko" value="<?php echo $toko->id_toko; ?>">
			<table class="table">
				<tbody>
					<tr>
						<td width="25%">Nama Toko</td>
						<td><input type="text" name="nama_toko" class="form-control" placeholder="Nama Toko" value="<?php echo set_value('nama_toko', $toko->nama_toko); ?>" required></td>
					</tr>
					<tr>
						<td>Deskripsi Toko</td>
						<td><textarea name="deskripsi" class="form-control" placeholder="Deskripsi singkat tentang toko Anda" rows="4" required><?php echo set_value('deskripsi', $toko->deskripsi); ?></textarea></td>
					</tr>
					<tr>
						<td>Foto Toko</td>
						<td>
							<input type="file" name="foto_toko" class="form-control">
							<?php if(!empty($toko->foto_toko)) { ?>
							<p class="help-block">
								Foto saat ini: <br>
								<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$toko->foto_toko)?>" width="100">
							</p>
							<?php } ?>
							<p class="help-block" style="color:#666; font-size:12px;">Keterangan: tipe file gif|jpg|jpeg|png, maks. 2,34 MB, dimensi maks. 2024Ã—2024 px. Direkomendasikan minimal 400Ã—400 px.</p>
						</td>
					</tr>
					<tr>
						<td>Logo Toko</td>
						<td>
							<input type="file" name="logo_toko" class="form-control">
							<?php if(!empty($toko->logo_toko)) { ?>
							<p class="help-block">
								Logo saat ini: <br>
								<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$toko->logo_toko)?>" width="100">
							</p>
							<?php } ?>
							<p class="help-block" style="color:#666; font-size:12px;">Keterangan: tipe file gif|jpg|jpeg|png, maks. 2,34 MB, dimensi maks. 2024Ã—2024 px. Direkomendasikan 48Ã—48 px.</p>
						</td>
					</tr>
					<tr>
						<td></td>
						<td>
						<button class="btn btn-success btn-lg" type="submit">
							<i class="fa fa-save"></i> Simpan Perubahan
						</button>
						<button class="btn btn-default btn-lg" type="reset">
							<i class="fa fa-refresh"></i> Reset
						</button>
						<a href="<?php echo base_url('toko'); ?>" class="btn btn-default btn-lg">Batal</a>
						</td>
					</tr>
				</tbody>
			</table>
			<?php echo form_close(); ?>
		</div>

	</div>
</div>
</div>
</section>

