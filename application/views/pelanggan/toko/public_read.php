<!-- Detail Toko Publik -->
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
			<h4><i class="fa fa-info-circle"></i> Toko tidak ditemukan</h4>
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
			<?php if($this->session->userdata('email')): ?>
			<?php if(!$is_following): ?>
			<a href="#" class="btn btn-primary btn-sm btn-follow-toko" data-id-toko="<?php echo $toko->id_toko; ?>"><i class="fa fa-plus"></i> Ikuti Toko</a>
			<?php else: ?>
			<a href="#" class="btn btn-default btn-sm btn-unfollow-toko" data-id-toko="<?php echo $toko->id_toko; ?>"><i class="fa fa-check"></i> Mengikuti</a>
			<?php endif; ?>
			<?php endif; ?>
			<span class="badge badge-info" style="margin-left:10px;"><i class="fa fa-users"></i> <?php echo $count_followers; ?> pengikut</span>
			<p><?php echo nl2br(html_escape($toko->deskripsi)); ?></p>
			<p class="text-muted"><small>Didaftarkan pada: <?php echo date('d M Y', strtotime($toko->tanggal_daftar)); ?></small></p>
			<p class="text-muted"><small>Pengelola: <?php echo html_escape($toko->nama_pelanggan); ?> (<?php echo html_escape($toko->email); ?>)</small></p>
		</div>

		<div class="row">
			<div class="col-md-3">
				<div class="callout callout-info">
					<h5>Total Produk</h5>
					<h3><?php echo $total_produk; ?></h5>
					<p class="text-muted">Produk milik toko ini</p>
				</div>
			</div>
		</div>
		<hr>

		<?php $produk_toko = $this->produk_model->by_toko($toko->id_toko); ?>
		<?php if(!empty($produk_toko)) { ?>
		<h4>Produk Toko</h4>
		<div class="row">
			<?php foreach($produk_toko as $p) { ?>
			<div class="col-md-3 col-sm-6 col-xs-12 margin-bottom-20">
				<div class="box box-solid">
					<div class="box-body text-center">
						<?php if(!empty($p->gambar)) { ?>
						<img src="<?php echo base_url('assets/upload/images/thumbs/'.$p->gambar)?>" class="img-responsive" style="width:100%; height:150px; object-fit:cover; margin-bottom:10px;">
						<?php } ?>
						<h5 class="m-text11"><?php echo html_escape($p->nama_produk); ?></h5>
						<p class="s-text8">IDR <?php echo number_format($p->harga,'0',',','.'); ?></p>
						<a href="<?php echo base_url('produk/detail/'.$p->slug_produk); ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
		<?php } else { ?>
		<div class="alert alert-info">Belum ada produk yang ditampilkan di toko ini.</div>
		<?php } ?>

		<?php } ?>

	</div>
</div>
</div>
</section>
