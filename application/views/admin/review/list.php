<p>
	<a href="<?php echo base_url('admin/review')?>" class="btn btn-secondary btn-lg">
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
			<th>Produk</th>
			<th>Pelanggan</th>
			<th>Rating</th>
			<th>Ulasan</th>
			<th>Status</th>
			<th>Tanggal</th>
			<th>Aksi</th>
		</tr>
	</thead>
	<tbody>
		<?php $no=1; foreach($ulasan as $u) { ?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo html_escape($u->nama_produk); ?></td>
			<td><?php echo html_escape($u->nama_pelanggan); ?></td>
			<td>
				<?php for($i=1; $i<=5; $i++) { ?>
				<i class="fa fa-star <?php echo ($i <= $u->rating) ? 'text-warning' : 'text-muted'; ?>"></i>
				<?php } ?>
				<span class="text-muted small">(<?php echo $u->rating; ?>)</span>
			</td>
			<td><?php echo nl2br(html_escape($u->ulasan)); ?></td>
			<td>
				<?php if($u->status_review == 'Pending') { ?>
				<span class="badge bg-warning">Pending</span>
				<?php } else { ?>
				<span class="badge bg-success">Approve</span>
				<?php } ?>
			</td>
			<td><?php echo date('d M Y H:i', strtotime($u->tanggal_review)); ?></td>
			<td>
				<?php if($u->status_review == 'Pending') { ?>
				<a href="<?php echo base_url('admin/review/approve/'.$u->id_review) ?>" class="btn btn-success btn-xs" data-confirm="Setujui ulasan ini?"><i class="fa fa-check"></i> Setujui</a>
				<?php } ?>
				<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-review-<?php echo $u->id_review; ?>">
					<i class="fas fa-trash"></i> Hapus
				</button>

				<div class="modal fade" id="delete-review-<?php echo $u->id_review; ?>">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								<h4 class="modal-title text-center">Hapus Ulasan</h4>
							</div>
							<div class="modal-body">
								<div class="callout callout-warning">
									<i class="fas fa-triangle-exclamation"></i>
									Yakin hapus ulasan ini?
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button>
								<a href="<?php echo base_url('admin/review/hapus/'.$u->id_review) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya</a>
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
