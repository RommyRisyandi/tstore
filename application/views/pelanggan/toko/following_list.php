<!-- Daftar Toko yang Diikuti -->
<section class="bgwhite p-t-70 p-b-100">
<div class="container">
	<div class="pos-relative">
		<div class="bgwhite">
			<h1>Toko yang Saya Ikuti</h1><hr>
			<div class="clearfix"></div>

			<?php if($this->session->flashdata('sukses')) { ?>
			<div class="alert alert-success"><?php echo $this->session->flashdata('sukses'); ?></div>
			<?php } ?>
			<?php if($this->session->flashdata('warning')) { ?>
			<div class="alert alert-warning"><?php echo $this->session->flashdata('warning'); ?></div>
			<?php } ?>

			<?php if(empty($following)) { ?>
			<div class="callout callout-info">
				<h4><i class="fa fa-info-circle"></i> Belum ada toko yang diikuti</h4>
				<p>Kunjungi halaman toko dan klik tombol "Ikuti Toko" untuk mengikuti toko favorit Anda.</p>
			</div>
			<?php } else { ?>
			<div class="callout callout-success">
				<h4><i class="fa fa-users"></i> Total: <?php echo count($following); ?> toko diikuti</h4>
			</div>
			<div class="row">
				<?php foreach($following as $f) { ?>
				<div class="col-md-3 col-sm-6 col-xs-12 margin-bottom-20">
					<div class="box box-solid">
						<div class="box-body text-center">
							<?php if(!empty($f->logo_toko)) { ?>
							<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$f->logo_toko)?>" width="100" style="border-radius:50%; margin-bottom:10px;">
							<?php } elseif(!empty($f->foto_toko)) { ?>
							<img src="<?php echo base_url('assets/upload/toko/thumbs/'.$f->foto_toko)?>" width="100" style="border-radius:8px; margin-bottom:10px;">
							<?php } ?>
							<h5 class="m-text11"><?php echo html_escape($f->nama_toko); ?></h5>
							<p class="s-text8">Dikuti sejak: <?php echo date('d M Y', strtotime($f->tanggal_follow)); ?></p>
							<a href="<?php echo base_url('toko/read/'.$f->slug_toko); ?>" class="btn btn-primary btn-sm">Kunjungi Toko</a>
							<a href="#" class="btn btn-default btn-sm btn-unfollow-toko" data-id-toko="<?php echo $f->id_toko; ?>">Berhenti Ikuti</a>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
</section>
