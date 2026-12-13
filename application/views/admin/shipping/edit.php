<style>
.admin-shipping-edit-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.admin-shipping-edit-header {
    background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
    color: #fff;
    padding: 24px;
}
.admin-shipping-edit-header h4 {
    margin: 0 0 8px 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-shipping-edit-header p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}
.admin-shipping-edit-body {
    padding: 28px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
}
.admin-shipping-edit-body .form-group {
    display: flex;
    flex-direction: column;
    margin: 0;
}
.admin-shipping-edit-body label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #374151;
    margin-bottom: 6px;
}
.admin-shipping-edit-body .form-control {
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
.admin-shipping-edit-body select.form-control {
    min-height: 44px;
    padding-right: 36px;
}
.admin-shipping-edit-body .form-control:focus {
    outline: none;
    border-color: #6c757d;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(108,117,125,0.15);
}
.admin-shipping-edit-body small.text-muted {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 5px;
    line-height: 1.4;
}
.admin-shipping-edit-actions {
    padding: 20px 28px 28px 28px;
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    border-top: 1px solid #f1f5f9;
}
.admin-shipping-edit-actions .btn {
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
.admin-shipping-edit-actions .btn-primary {
    background: #6c757d;
    color: #fff;
}
.admin-shipping-edit-actions .btn-primary:hover {
    background: #545b62;
    transform: translateY(-1px);
}
.admin-shipping-edit-actions .btn-default {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.admin-shipping-edit-actions .btn-default:hover {
    background: #e2e8f0;
    color: #1e293b;
}

/* Responsive */
@media (max-width: 640px) {
    .admin-shipping-edit-card {
        margin: 0 12px 24px 12px;
    }
    .admin-shipping-edit-body {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
    }
    .admin-shipping-edit-actions {
        flex-direction: column;
        padding: 16px 20px 20px 20px;
    }
    .admin-shipping-edit-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="admin-shipping-edit-card">
    <div class="admin-shipping-edit-header">
        <h4><i class="fa fa-truck"></i> Edit Promosi Gratis Ongkir Platform (Admin)</h4>
        <p>Ubah detail promosi gratis ongkir platform.</p>
    </div>

    <?php echo form_open('admin/shippingpromotion/edit/'.$promo->id_promo_ongkir); ?>

    <div class="admin-shipping-edit-body">
        <div class="form-group">
            <label>Nama Promosi</label>
            <input type="text" name="nama_promo" class="form-control" value="<?php echo html_escape($promo->nama_promo); ?>" required>
        </div>

        <div class="form-group">
            <label>Toko</label>
            <select name="id_toko" class="form-control">
                <option value="" <?php echo (!$promo->id_toko) ? 'selected' : ''; ?>>Platform (Seluruh Toko)</option>
                <?php foreach($toko_list as $t) { ?>
                <option value="<?php echo $t->id_toko; ?>" <?php echo ($promo->id_toko == $t->id_toko) ? 'selected' : ''; ?>><?php echo html_escape($t->nama_toko); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Minimum Pembelian</label>
            <input type="number" name="minimum_pembelian" class="form-control" value="<?php echo $promo->minimum_pembelian; ?>">
        </div>

        <div class="form-group">
            <label>Maksimum Subsidi Ongkir</label>
            <input type="number" name="maksimum_subsidi" class="form-control" value="<?php echo $promo->maksimum_subsidi; ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="<?php echo date('Y-m-d', strtotime($promo->tanggal_mulai)); ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Berakhir</label>
            <input type="date" name="tanggal_berakhir" class="form-control" value="<?php echo date('Y-m-d', strtotime($promo->tanggal_berakhir)); ?>" required>
        </div>

        <div class="form-group">
            <label>Kuota Penggunaan</label>
            <input type="number" name="kuota_penggunaan" class="form-control" value="<?php echo $promo->kuota_penggunaan ?: ''; ?>">
        </div>

        <div class="form-group">
            <label>Status Promosi</label>
            <select name="status_promo" class="form-control" required>
                <option value="aktif" <?php echo ($promo->status_promo == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="nonaktif" <?php echo ($promo->status_promo == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div class="admin-shipping-edit-actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
        <a href="<?php echo base_url('admin/shippingpromotion')?>" class="btn btn-default">Batal</a>
    </div>

    <?php echo form_close(); ?>
</div>
