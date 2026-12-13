<div class="box">
	<div class="box-header">
		<h3><i class="fas fa-users"></i> Data User</h3>
		<a href="<?php echo base_url('admin/home/tambah')?>" class="btn btn-success">
			<i class="fas fa-plus"></i> Tambah User Baru
		</a>
	</div>
	<div class="box-body">
		<?php
		// Notifikasi
		if($this->session->flashdata('sukses')) {
			echo '<div class="alert alert-success">';
			echo $this->session->flashdata('sukses');
			echo '</div>';
		}
		?>
		<div class="table-responsive">
			<table class="table table-bordered table-striped table-hover" id="example1">
				<thead>
					<tr>
						<th>No.</th>
						<th>Nama</th>
						<th>Email</th>
						<th>Username</th>
						<th>Level</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php $no=1; foreach($home as $home) { ?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo $home->nama; ?></td>
						<td><?php echo $home->email; ?></td>
						<td><?php echo $home->username; ?></td>
						<td><?php echo $home->akses_level; ?></td>
						<td class="table-actions">
							<a href="<?php echo base_url('admin/home/edit/'.$home->id_user) ?>" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i> Ubah</a>
							<?php include('delete.php') ?>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
