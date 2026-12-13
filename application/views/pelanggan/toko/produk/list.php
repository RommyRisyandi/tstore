<!-- Produk Toko -->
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
			<a href="<?php echo base_url('toko/produk/tambah'); ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Tambah Produk</a>
		</p>

		<table class="table table-bordered" id="example1">
			<thead>
				<tr>
					<th>No.</th>
					<th>Gambar</th>
					<th>Nama Produk</th>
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
					<td>
						<?php if(!empty($produk->gambar)) { ?>
						<img src="<?php echo base_url('assets/upload/images/thumbs/'.$produk->gambar)?>" class="img img-responsive img-thumbnail" width="50">
						<?php } else { ?>
						<span class="text-muted">-</span>
						<?php } ?>
					</td>
					<td><?php echo html_escape($produk->nama_produk); ?></td>
					<td><?php echo html_escape($produk->nama_kategori); ?></td>
					<td>Rp.<?php echo number_format($produk->harga,'0',',','.') ?></td>
					<td><?php echo $produk->stok; ?></td>
					<td>
						<?php if($produk->status_produk == 'Publish') { ?>
						<span class="badge bg-success">Publish</span>
						<?php } else { ?>
						<span class="badge bg-warning">Draft</span>
						<?php } ?>
					</td>
					<td>
						<a href="<?php echo base_url('toko/produk/edit/'.$produk->id_produk) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Ubah</a>
						<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-toko-produk-<?php echo $produk->id_produk; ?>"><i class="fas fa-trash"></i> Hapus</button>
<div class="modal fade" id="delete-toko-produk-<?php echo $produk->id_produk; ?>" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">
<div class="modal-header"><h4 class="modal-title"><i class="fas fa-trash"></i> Hapus Produk</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
<div class="modal-body"><div class="callout callout-warning"><i class="fas fa-triangle-exclamation"></i> Yakin hapus produk ini?</div></div>
<div class="modal-footer"><button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button><a href="<?php echo base_url('toko/produk/delete/'.$produk->id_produk) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a></div>
</div></div></div>
					</td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
</div>
</div>
</section>
