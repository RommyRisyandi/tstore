<!-- Daftar Pengikut Toko Saya -->
<section class="bgwhite p-t-70 p-b-100">
<div class="container">
	<div class="pos-relative">
		<div class="bgwhite">
			<h1>Pengikut Toko Saya</h1><hr>
			<div class="clearfix"></div>

			<?php if($this->session->flashdata('sukses')) { ?>
			<div class="alert alert-success"><?php echo $this->session->flashdata('sukses'); ?></div>
			<?php } ?>
			<?php if($this->session->flashdata('warning')) { ?>
			<div class="alert alert-warning"><?php echo $this->session->flashdata('warning'); ?></div>
			<?php } ?>

			<div class="row">
				<div class="col-md-3">
					<div class="callout callout-info">
						<h5>Total Pengikut</h5>
						<h3><?php echo $count_followers; ?></h3>
						<p class="text-muted">Pelanggan yang mengikuti toko ini</p>
					</div>
				</div>
			</div>
			<hr>

			<?php if(empty($followers)) { ?>
			<div class="callout callout-info">
				<h4><i class="fa fa-info-circle"></i> Belum ada pengikut</h4>
				<p>Belum ada pelanggan yang mengikuti toko Anda.</p>
			</div>
			<?php } else { ?>
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>No</th>
						<th>Nama Pelanggan</th>
						<th>Email</th>
						<th>Mulai Follow</th>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1; ?>
					<?php foreach($followers as $fl) { ?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo html_escape($fl->nama_pelanggan); ?></td>
						<td><?php echo html_escape($fl->email); ?></td>
						<td><?php echo date('d M Y H:i', strtotime($fl->tanggal_follow)); ?></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
			<?php } ?>
		</div>
	</div>
</div>
</section>
