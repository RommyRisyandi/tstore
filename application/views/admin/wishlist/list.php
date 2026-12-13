<p>
	<a href="<?php echo base_url('admin/wishlist')?>" class="btn btn-secondary btn-lg">
		<i class="fa fa-refresh"></i> Segarkan
	</a>
</p>
<?php 
// Notifikasi
if($this->session->flashdata('sukses')) {
	echo '<div class="alert alert-success">';
	echo $this->session->flashdata('sukses');
	echo '</div>';
}
if($this->session->flashdata('warning')) {
	echo '<div class="alert alert-warning">';
	echo $this->session->flashdata('warning');
	echo '</div>';
}
?>
<table class="table table-bordered" id="example1">
	<thead>
		<tr>
			<th>No.</th>
			<th>Pelanggan</th>
			<th>Produk</th>
			<th>Gambar</th>
			<th>Harga</th>
			<th>Tanggal Ditambahkan</th>
			<th>Aksi</th>
		</tr>
	</thead>
	<tbody>
		<?php $no=1; foreach($wishlist as $w) { ?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo html_escape($w->nama_pelanggan); ?></td>
			<td><?php echo html_escape($w->nama_produk); ?></td>
			<td>
				<?php if(!empty($w->gambar)) { ?>
				<img src="<?php echo base_url('assets/upload/images/thumbs/'.$w->gambar)?>" class="img img-responsive img-thumbnail" width="50">
				<?php } else { ?>
				<span class="text-muted">-</span>
				<?php } ?>
			</td>
			<td>Rp.<?php echo number_format($w->harga,'0',',','.') ?></td>
			<td><?php echo date('d M Y H:i', strtotime($w->tanggal_tambah)); ?></td>
			<td>
				<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-wishlist-<?php echo $w->id_wishlist; ?>">
					<i class="fas fa-trash"></i> Hapus
				</button>

				<div class="modal fade" id="delete-wishlist-<?php echo $w->id_wishlist; ?>">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h4 class="modal-title text-center">Hapus Wishlist</h4>
							</div>
							<div class="modal-body">
								<div class="callout callout-warning">
									<i class="fas fa-triangle-exclamation"></i>
									Yakin hapus wishlist ini?
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button>
								<a href="<?php echo base_url('admin/wishlist/hapus/'.$w->id_wishlist) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya</a>
							</div>
						</div>
						<!-- /.modal-content -->
					</div>
					<!-- /.modal-dialog -->
				</div>
				<!-- /.modal -->
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
