<style>
.shipping-form-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.shipping-form-header {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    color: #fff;
    padding: 24px;
}
.shipping-form-header h4 {
    margin: 0 0 8px 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.shipping-form-header p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}
.shipping-form-body {
    padding: 28px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}
.shipping-form-body .form-group {
    display: flex;
    flex-direction: column;
    margin: 0;
}
.shipping-form-body label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #374151;
    margin-bottom: 6px;
}
.shipping-form-body .form-control {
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
.shipping-form-body select.form-control {
    min-height: 44px;
    padding-right: 36px;
}
.shipping-form-body .form-control:focus {
    outline: none;
    border-color: #17a2b8;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(23,162,184,0.15);
}
.shipping-form-body small.text-muted {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 5px;
    line-height: 1.4;
}
.shipping-form-actions {
    padding: 20px 28px 28px 28px;
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    border-top: 1px solid #f1f5f9;
}
.shipping-form-actions .btn {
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
.shipping-form-actions .btn-primary {
    background: #17a2b8;
    color: #fff;
}
.shipping-form-actions .btn-primary:hover {
    background: #138496;
    transform: translateY(-1px);
}
.shipping-form-actions .btn-default {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.shipping-form-actions .btn-default:hover {
    background: #e2e8f0;
    color: #1e293b;
}

/* Responsive */
@media (max-width: 640px) {
    .shipping-form-card {
        margin: 0 12px 24px 12px;
    }
    .shipping-form-body {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
    }
    .shipping-form-actions {
        flex-direction: column;
        padding: 16px 20px 20px 20px;
    }
    .shipping-form-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="shipping-form-card">
    <div class="shipping-form-header">
        <h4><i class="fa fa-truck"></i> Tambah Promosi Gratis Ongkir</h4>
        <p>Berikan diskon ongkir kepada pelanggan toko Anda sesuai syarat yang ditetapkan.</p>
    </div>

    <?php echo form_open('shippingpromotion/tambah'); ?>

    <div class="shipping-form-body">
        <div class="form-group">
            <label>Nama Promosi</label>
            <input type="text" name="nama_promo" class="form-control" placeholder="Contoh: Gratis Ongkir Min Beli 100rb" required>
        </div>

        <div class="form-group">
            <label>Minimum Pembelian</label>
            <input type="number" name="minimum_pembelian" class="form-control" value="0" placeholder="Contoh: 100000">
            <small class="text-muted">Promosi berlaku jika total belanja melebihi nilai ini. Kosongkan atau 0 untuk tanpa syarat minimum.</small>
        </div>

        <div class="form-group">
            <label>Maksimum Subsidi Ongkir</label>
            <input type="number" name="maksimum_subsidi" class="form-control" placeholder="Contoh: 15000" required>
            <small class="text-muted">Maksimum nilai ongkir yang ditanggung toko.</small>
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
            <label>Kuota Penggunaan</label>
            <input type="number" name="kuota_penggunaan" class="form-control" placeholder="Kosongkan jika tidak terbatas">
        </div>
    </div>

    <div class="shipping-form-actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Promosi</button>
        <a href="<?php echo base_url('shippingpromotion')?>" class="btn btn-default">Batal</a>
    </div>

    <?php echo form_close(); ?>
</div>
