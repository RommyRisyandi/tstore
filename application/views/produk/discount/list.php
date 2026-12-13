<style>
.promo-list-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.promo-list-header {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    color: #fff;
    padding: 20px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}
.promo-list-header .title-group h4 {
    margin: 0;
    font-size: 1.15rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.promo-list-header .title-group p {
    margin: 4px 0 0 0;
    font-size: 0.85rem;
    opacity: 0.9;
}
.promo-list-header .actions {
    display: flex;
    gap: 10px;
}
.promo-list-header .btn {
    padding: 9px 20px;
    font-weight: 600;
    border-radius: 8px;
    font-size: 0.9rem;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none;
    cursor: pointer;
}
.promo-list-header .btn-success {
    background: #28a745;
    color: #fff;
}
.promo-list-header .btn-success:hover {
    background: #1e7e34;
    transform: translateY(-1px);
}
.promo-list-header .btn-info {
    background: #17a2b8;
    color: #fff;
}
.promo-list-header .btn-info:hover {
    background: #138496;
    transform: translateY(-1px);
}
.promo-list-body {
    padding: 0;
    overflow-x: auto;
}
.promo-list-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}
.promo-list-table thead {
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}
.promo-list-table thead th {
    padding: 14px 12px;
    font-weight: 700;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #495057;
    text-align: left;
    border-bottom: 1px solid #dee2e6;
    white-space: nowrap;
}
.promo-list-table tbody tr {
    border-bottom: 1px solid #f1f3f5;
    transition: background 0.2s;
}
.promo-list-table tbody tr:last-child {
    border-bottom: none;
}
.promo-list-table tbody tr:hover {
    background: #f8f9fa;
}
.promo-list-table td {
    padding: 14px 12px;
    color: #374151;
    border-bottom: 1px solid #f1f3f5;
    vertical-align: middle;
}
.promo-list-table td .badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    display: inline-block;
}
.promo-list-table td .badge.bg-success { background: #d4edda; color: #155724; }
.promo-list-table td .badge.bg-danger { background: #f8d7da; color: #721c24; }
.promo-list-table td .badge.bg-warning { background: #fff3cd; color: #856404; }
.promo-list-table td .badge.bg-default { background: #e2e3e5; color: #383d41; }
.promo-list-actions {
    display: flex;
    gap: 8px;
}
.promo-list-actions .btn {
    padding: 6px 14px;
    font-weight: 600;
    border-radius: 6px;
    font-size: 0.82rem;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border: none;
    cursor: pointer;
}
.promo-list-actions .btn-warning {
    background: #ffc107;
    color: #212529;
}
.promo-list-actions .btn-warning:hover {
    background: #e0a800;
    transform: translateY(-1px);
}
.promo-list-actions .btn-danger {
    background: #dc3545;
    color: #fff;
}
.promo-list-actions .btn-danger:hover {
    background: #c82333;
    transform: translateY(-1px);
}

/* Flash messages */
.flash-messages { margin: 0 28px 16px 28px; }
.flash-messages .alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 0.9rem;
    border: 1px solid transparent;
}
.flash-messages .alert-success { background: #d4edda; color: #155724; border-color: #c3e6cb; }
.flash-messages .alert-warning { background: #fff3cd; color: #856404; border-color: #ffeeba; }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}
.empty-state i { font-size: 3rem; margin-bottom: 12px; opacity: 0.4; }
.empty-state p { margin: 0; font-size: 1rem; }

/* Responsive */
@media (max-width: 768px) {
    .promo-list-card { margin: 0 12px 20px 12px; }
    .promo-list-header { flex-direction: column; align-items: flex-start; padding: 18px 20px; }
    .promo-list-header .actions { width: 100%; justify-content: flex-start; margin-top: 12px; }
    .promo-list-header .btn { width: 100%; justify-content: center; }
    .promo-list-body { padding: 0 20px 20px 20px; }
    .promo-list-table { font-size: 0.82rem; }
    .promo-list-table thead th { padding: 10px 8px; }
    .promo-list-table td { padding: 10px 8px; }
    .promo-list-actions { flex-direction: column; gap: 6px; }
    .promo-list-actions .btn { width: 100%; justify-content: center; }
}
</style>

<div class="promo-list-card">
    <div class="promo-list-header">
        <div class="title-group">
            <h4><i class="fa fa-percent"></i> Daftar Diskon Produk Toko</h4>
            <p>Kelola promosi diskon untuk produk milik toko Anda.</p>
        </div>
        <div class="actions">
            <a href="<?php echo base_url('productdiscount/tambah')?>" class="btn btn-success"><i class="fa fa-plus"></i> Tambah Diskon Produk</a>
            <a href="<?php echo base_url('toko/followers/'.$toko->id_toko)?>" class="btn btn-info"><i class="fa fa-users"></i> Pengikut Toko</a>
        </div>
    </div>

    <div class="flash-messages">
    <?php 
    if($this->session->flashdata('sukses')) {
        echo '<div class="alert alert-success">'.$this->session->flashdata('sukses').'</div>';
    }
    if($this->session->flashdata('warning')) {
        echo '<div class="alert alert-warning">'.$this->session->flashdata('warning').'</div>';
    }
    ?>
    </div>

    <div class="promo-list-body">
    <?php if(empty($diskon_list)): ?>
        <div class="empty-state">
            <i class="fa fa-percent"></i>
            <p>Belum ada diskon produk. Mulai buat diskon produk baru.</p>
        </div>
    <?php else: ?>
        <table class="promo-list-table">
            <thead>
                <tr>
                    <th style="width:5%;">No.</th>
                    <th>Produk</th>
                    <th>Nama Promosi</th>
                    <th style="width:12%;">Jenis Diskon</th>
                    <th style="width:14%;">Nilai Diskon</th>
                    <th style="width:18%;">Periode</th>
                    <th style="width:12%;">Status</th>
                    <th style="width:16%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($diskon_list as $d) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo html_escape($d->nama_produk); ?></td>
                    <td><?php echo html_escape($d->nama_promo); ?></td>
                    <td><?php echo ucfirst($d->jenis_diskon); ?></td>
                    <td><?php echo $d->jenis_diskon == 'persentase' ? $d->nilai_diskon.'%' : 'Rp '.number_format($d->nilai_diskon,'0',',','.'); ?></td>
                    <td><?php echo date('d M Y', strtotime($d->tanggal_mulai)); ?> s/d <?php echo date('d M Y', strtotime($d->tanggal_berakhir)); ?></td>
                    <td>
                        <?php if($d->status_promo == 'aktif') { ?>
                        <span class="badge bg-success">Aktif</span>
                        <?php } elseif($d->status_promo == 'berakhir') { ?>
                        <span class="badge bg-danger">Berakhir</span>
                        <?php } elseif($d->status_promo == 'terjadwal') { ?>
                        <span class="badge bg-warning">Terjadwal</span>
                        <?php } else { ?>
                        <span class="badge bg-default">Dinonaktifkan</span>
                        <?php } ?>
                    </td>
                    <td>
                        <div class="promo-list-actions">
                            <a href="<?php echo base_url('productdiscount/edit/'.$d->id_diskon) ?>" class="btn btn-warning"><i class="fa fa-edit"></i> Ubah</a>
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete-diskon-<?php echo $d->id_diskon; ?>"><i class="fas fa-trash"></i> Hapus</button>
<div class="modal fade" id="delete-diskon-<?php echo $d->id_diskon; ?>" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content">
<div class="modal-header"><h4 class="modal-title"><i class="fas fa-trash"></i> Hapus Diskon Produk</h4><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
<div class="modal-body"><div class="callout callout-warning"><i class="fas fa-triangle-exclamation"></i> Yakin hapus diskon ini?</div></div>
<div class="modal-footer"><button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-times"></i> Tidak</button><a href="<?php echo base_url('productdiscount/hapus/'.$d->id_diskon) ?>" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a></div>
</div></div></div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php endif; ?>
    </div>
</div>
