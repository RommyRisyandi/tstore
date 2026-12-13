 <p>
	<a href="<?php echo base_url('admin/rekening/tambah')?>" class="btn btn-success btn-lg">
		<i class="fa fa-plus"></i> Tambah Rekening Baru
	</a>

	</p>
<?php 
// Notifikasi
if($this->session->flashdata('sukses')) {
	echo '<p class="alert alert-success">';
	echo $this->session->flashdata('sukses');
	echo '</p>';
 }
 ?>
<table class="table table-bordered" id="example1">
	
	<thead>
		<tr>
		<th>No.</th>
		<th>Nama Bank</th>
		<th>Nomor Rekening</th>
		<th>Pemilik</th>
		<th>Aksi</th>
	    </tr>
	</thead>
	<tbody>
		<?php $no=1; foreach($rekening as $rekening) { ?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $rekening->nama_bank; ?></td>
			<td><?php echo $rekening->nomor_rekening; ?></td>
			<td><?php echo $rekening->nama_pemilik; ?></td>
			
			<td>
				<a href="<?php echo base_url('admin/rekening/edit/'.$rekening->id_rekening) ?>" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Ubah</a>
				<button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#delete-rekening-<?php echo $rekening->id_rekening; ?>"><i class="fas fa-trash"></i> Hapus</button>
<div class="modal fade" id="delete-rekening-<?php echo $rekening->id_rekening; ?>" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">
<div class="modal-header"><h4 class="modal-title"><i class="fas fa-trash"></i> Hapus Rekening</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
<div class="modal-body"><div class="callout callout-warning"><i class="fas fa-triangle-exclamation"></i> Yakin hapus rekening ini?</div></div>
<div class="modal-footer"><button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button><a href="<?php echo base_url('admin/rekening/delete/'.$rekening->id_rekening) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a></div>
</div></div></div>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>

