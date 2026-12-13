<style>
.admin-discount-form-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.admin-discount-form-header {
    background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
    color: #fff;
    padding: 24px;
}
.admin-discount-form-header h4 {
    margin: 0 0 8px 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-discount-form-header p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}
.admin-discount-form-body {
    padding: 28px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}
.admin-discount-form-body .form-group {
    display: flex;
    flex-direction: column;
    margin: 0;
}
.admin-discount-form-body label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #374151;
    margin-bottom: 6px;
}
.admin-discount-form-body .form-control {
    width: 100%;
    /* Lepas tinggi tetap Bootstrap agar teks dropdown tidak terdesak/tertutup tepi bawah */
    height: auto;
    min-height: 44px;
    padding: 10px 14px;
    font-size: 0.95rem;
    line-height: 1.5;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #fafafa;
    transition: all 0.2s;
    box-sizing: border-box;
}
.admin-discount-form-body select.form-control {
    min-height: 44px;
    padding-right: 36px;
}
.admin-discount-form-body .form-control:focus {
    outline: none;
    border-color: #6f42c1;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(111,66,193,0.15);
}
.admin-discount-form-body small.text-muted {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 5px;
    line-height: 1.4;
}
.admin-discount-form-actions {
    padding: 20px 28px 28px 28px;
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    border-top: 1px solid #f1f5f9;
}
.admin-discount-form-actions .btn {
    padding: 11px 24px;
    font-weight: 600;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none;
    cursor: pointer;
}
.admin-discount-form-actions .btn-primary {
    background: #6f42c1;
    color: #fff;
}
.admin-discount-form-actions .btn-primary:hover {
    background: #5a32a3;
    transform: translateY(-1px);
}
.admin-discount-form-actions .btn-default {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.admin-discount-form-actions .btn-default:hover {
    background: #e2e8f0;
    color: #1e293b;
}

/* Responsive */
@media (max-width: 640px) {
    .admin-discount-form-card {
        margin: 0 12px 24px 12px;
    }
    .admin-discount-form-body {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
    }
    .admin-discount-form-actions {
        flex-direction: column;
        padding: 16px 20px 20px 20px;
    }
    .admin-discount-form-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="admin-discount-form-card">
    <div class="admin-discount-form-header">
        <h4><i class="fa fa-percent"></i> Tambah Diskon Produk (Admin)</h4>
        <p>Buat promosi diskon untuk produk dari seluruh toko.</p>
    </div>

    <?php echo form_open('admin/productdiscount/tambah'); ?>

    <div class="admin-discount-form-body">
        <div class="form-group">
            <label>Pembuat (Admin)</label>
            <select name="id_user" class="form-control" required>
                <?php $users = $this->user_model->listing(); ?>
                <?php if(isset($users)) { foreach($users as $u) { ?>
                <option value="<?php echo $u->id_user; ?>"><?php echo html_escape($u->nama); ?> (<?php echo html_escape($u->akses_level); ?>)</option>
                <?php } } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Toko</label>
            <select name="id_toko" class="form-control" required>
                <option value="">Pilih Toko</option>
                <?php foreach($toko_list as $t) { ?>
                <option value="<?php echo $t->id_toko; ?>"><?php echo html_escape($t->nama_toko); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Produk</label>
            <select name="id_produk" class="form-control" required>
                <option value="">Pilih Produk</option>
                <?php foreach($produk_list as $p) { ?>
                <option value="<?php echo $p->id_produk; ?>"><?php echo html_escape($p->nama_produk); ?> - <?php echo html_escape($t ? $t->nama_toko : ''); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Promosi</label>
            <input type="text" name="nama_promo" class="form-control" placeholder="Contoh: Promo Lebaran" required>
        </div>

        <div class="form-group">
            <label>Jenis Diskon</label>
            <select name="jenis_diskon" class="form-control" required>
                <option value="persentase">Persentase (%)</option>
                <option value="nominal">Nominal (Rp)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai Diskon</label>
            <input type="number" name="nilai_diskon" class="form-control" placeholder="Contoh: 20 atau 15000" required>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tanggal Berakhir</label>
            <input type="date" name="tanggal_berakhir" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Status Promosi</label>
            <select name="status_promo" class="form-control" required>
                <option value="aktif">Aktif</option>
                <option value="terjadwal">Terjadwal</option>
                <option value="dinonaktifkan">Dinonaktifkan</option>
            </select>
        </div>
    </div>

    <div class="admin-discount-form-actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Diskon</button>
        <a href="<?php echo base_url('admin/productdiscount')?>" class="btn btn-default">Batal</a>
    </div>

    <?php echo form_close(); ?>
</div>
