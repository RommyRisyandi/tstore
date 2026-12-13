<!-- Tambah Produk Toko -->
<section class="bgwhite p-t-70 p-b-100">
<div class="container">
<div class="pos-relative">
	<div class="bgwhite">
		<h1><?php echo $title; ?></h1><hr>
		<div class="clearfix"></div>

		<?php if(isset($error)) {
			echo '<p class="alert alert-warning">';
			echo $error;
			echo '</p>';
		} ?>
		<?php echo validation_errors('<div class="alert alert-warning">','</div>'); ?>

		<?php echo form_open_multipart(base_url('toko/produk/tambah'), 'class="form-horizontal"'); ?>

		<div class="form-group form-group-lg">
			<label class="col-sm-2 control-label">Nama Produk :</label>
			<div class="col-sm-6">
				<input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" value="<?php echo set_value('nama_produk'); ?>" required>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Kode Produk :</label>
			<div class="col-sm-6">
				<input type="text" name="kode_produk" class="form-control" placeholder="Kode Produk" value="<?php echo set_value('kode_produk'); ?>" required>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Kategori :</label>
			<div class="col-sm-6">
				<select name="id_kategori" class="form-control" required>
					<option value="">Pilih Kategori</option>
					<?php foreach($kategori as $kat) { ?>
					<option value="<?php echo $kat->id_kategori; ?>"><?php echo $kat->nama_kategori; ?></option>
					<?php } ?>
				</select>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Harga :</label>
			<div class="col-sm-6">
				<input type="number" name="harga" class="form-control" placeholder="Harga" value="<?php echo set_value('harga'); ?>" required>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Stok :</label>
			<div class="col-sm-6">
				<input type="number" name="stok" class="form-control" placeholder="Stok" value="<?php echo set_value('stok'); ?>" required>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Berat (gram) :</label>
			<div class="col-sm-6">
				<input type="number" name="berat" class="form-control" placeholder="Berat" value="<?php echo set_value('berat'); ?>">
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Ukuran :</label>
			<div class="col-sm-6">
				<input type="text" name="ukuran" class="form-control" placeholder="Ukuran" value="<?php echo set_value('ukuran'); ?>">
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Keterangan :</label>
			<div class="col-sm-6">
				<textarea name="keterangan" class="form-control" rows="4"><?php echo set_value('keterangan'); ?></textarea>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Keywords :</label>
			<div class="col-sm-6">
				<input type="text" name="keywords" class="form-control" placeholder="Keywords" value="<?php echo set_value('keywords'); ?>">
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Status Produk :</label>
			<div class="col-sm-6">
				<select name="status_produk" class="form-control">
					<option value="Publish">Publikasikan</option>
					<option value="Draft">Simpan Sebagai Draft</option>
				</select>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label">Gambar Produk :</label>
			<div class="col-sm-6">
				<input type="file" name="gambar" class="form-control" required="required">
				<p class="help-block" style="color:#666; font-size:12px;">Keterangan: tipe file gif|jpg|jpeg|png, maks. 2,34 MB, dimensi maks. 2024Ã—2024 px. Direkomendasikan minimal 400Ã—400 px.</p>
			</div>
		</div>

		<div class="form-group">
			<label class="col-sm-2 control-label"></label>
			<div class="col-sm-5">
				<button class="btn btn-success btn-lg" name="Submit" type="Submit"><i class="fa fa-save"></i> Simpan</button>
				<button class="btn btn-info btn-lg" name="reset" type="reset"><i class="fa fa-refresh"></i> Reset</button>
				<a href="<?php echo base_url('toko/produk') ?>" class="btn btn-default btn-lg">Batal</a>
			</div>
		</div>
		<?php echo form_close(); ?>

	</div>
</div>
</div>
</section>

