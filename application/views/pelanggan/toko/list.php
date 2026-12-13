<!-- Toko -->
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

		<?php if(!$toko) { ?>
		<div class="callout callout-info">
			<h4><i class="fa fa-info-circle"></i> Anda belum memiliki toko</h4>
			<p>Anda dapat mendaftarkan toko sendiri untuk menjual produk di T-Store.</p>
			<a href="<?php echo base_url('toko/daftar'); ?>" class="btn btn-success btn-lg"><i class="fa fa-plus"></i> Daftar Toko Sekarang</a>
		</div>
		<?php } else { ?>
		<div class="callout callout-success">
			<?php if(!empty($toko->logo_toko)) { ?>
			<div style="text-align:center; margin-bottom:10px;">
				<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$toko->logo_toko)?>" width="120" style="border-radius:50%;">
			</div>
			<?php } ?>
			<?php if(!empty($toko->foto_toko)) { ?>
			<div style="text-align:center; margin-bottom:10px;">
				<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$toko->foto_toko)?>" width="200" style="border-radius:8px;">
			</div>
			<?php } ?>
			<h4><i class="fa fa-store"></i> <?php echo html_escape($toko->nama_toko); ?></h4>
			<p><?php echo nl2br(html_escape($toko->deskripsi)); ?></p>
			<p class="text-muted"><small>Didaftarkan pada: <?php echo date('d M Y', strtotime($toko->tanggal_daftar)); ?></small></p>
		</div>

		<div class="row">
			<div class="col-md-3">
				<div class="callout callout-info">
					<h5>Total Produk</h5>
					<h3><?php echo $total_produk; ?></h3>
					<p class="text-muted">Produk milik toko Anda</p>
				</div>
			</div>
			<div class="col-md-3">
				<div class="callout callout-success">
					<h5>Pengelola Toko</h5>
					<h3><?php echo html_escape($toko->nama_pelanggan); ?></h3>
					<p class="text-muted"><?php echo html_escape($toko->email); ?></p>
				</div>
			</div>
		</div>
		<hr>
		<a href="<?php echo base_url('toko/edit'); ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit Profil Toko</a>
		<a href="<?php echo base_url('toko/foto'); ?>" class="btn btn-info btn-sm"><i class="fa fa-photo"></i> Galeri Foto</a>
		<a href="<?php echo base_url('toko/produk'); ?>" class="btn btn-primary btn-sm"><i class="fa fa-table"></i> Kelola Produk</a>
		<a href="<?php echo base_url('toko/produk/tambah'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Produk</a>
		<?php } ?>

	</div>
</div>
</div>
</section>
