<div class="box">
	<div class="box-header">
		<h3><i class="fas fa-box"></i> Data Produk</h3>
		<a href="<?php echo base_url('admin/produk/tambah')?>" class="btn btn-success">
			<i class="fas fa-plus"></i> Tambah Produk Baru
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
						<th>Gambar</th>
						<th>Nama</th>
						<th>Kategori</th>
						<th>Harga</th>
						<th>Stok</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php $no=1; foreach($produk as $produk) { ?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><img src="<?php echo base_url('assets/upload/images/thumbs/'.$produk->gambar)?>" class="img img-responsive img-thumbnail" width="60" alt="<?php echo $produk->nama_produk; ?>"></td>
						<td><?php echo $produk->nama_produk; ?></td>
						<td><?php echo $produk->nama_kategori; ?></td>
						<td>Rp.<?php echo number_format($produk->harga,'0',',','.') ?></td>
						<td><?php echo $produk->stok; ?></td>
						<td>
							<?php if($produk->status_produk == 'Publish') { ?>
							<span class="badge bg-success">Publish</span>
							<?php } else { ?>
							<span class="badge bg-warning">Draft</span>
							<?php } ?>
						</td>
						<td class="table-actions">
							<a href="<?php echo base_url('admin/produk/gambar/'.$produk->id_produk) ?>" class="btn btn-success btn-xs"><i class="fas fa-image"></i> Gambar (<?php echo $produk->total_gambar; ?>)</a>
							<a href="<?php echo base_url('admin/produk/edit/'.$produk->id_produk) ?>" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i> Ubah</a>
							<?php include('delete.php') ?>
						</td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
