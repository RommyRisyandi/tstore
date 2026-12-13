<style>
.voucher-edit-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.voucher-edit-header {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: #fff;
    padding: 24px;
}
.voucher-edit-header h4 {
    margin: 0 0 8px 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.voucher-edit-header p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.95;
}
.voucher-edit-body {
    padding: 28px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}
.voucher-edit-body .form-group {
    display: flex;
    flex-direction: column;
    margin: 0;
}
.voucher-edit-body label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #374151;
    margin-bottom: 6px;
}
.voucher-edit-body .form-control {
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
.voucher-edit-body select.form-control {
    min-height: 44px;
    padding-right: 36px;
}
.voucher-edit-body .form-control:focus {
    outline: none;
    border-color: #ffc107;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255,193,7,0.15);
}
.voucher-edit-body small.text-muted {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 5px;
    line-height: 1.4;
}
.voucher-edit-actions {
    padding: 20px 28px 28px 28px;
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    border-top: 1px solid #f1f5f9;
}
.voucher-edit-actions .btn {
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
.voucher-edit-actions .btn-primary {
    background: #ffc107;
    color: #212529;
}
.voucher-edit-actions .btn-primary:hover {
    background: #e0a800;
    transform: translateY(-1px);
}
.voucher-edit-actions .btn-default {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.voucher-edit-actions .btn-default:hover {
    background: #e2e8f0;
    color: #1e293b;
}

/* Responsive */
@media (max-width: 640px) {
    .voucher-edit-card {
        margin: 0 12px 24px 12px;
    }
    .voucher-edit-body {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
    }
    .voucher-edit-actions {
        flex-direction: column;
        padding: 16px 20px 20px 20px;
    }
    .voucher-edit-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="voucher-edit-card">
    <div class="voucher-edit-header">
        <h4><i class="fa fa-tag"></i> Edit Voucher Toko</h4>
        <p>Ubah detail voucher untuk pelanggan toko Anda.</p>
    </div>

    <?php echo form_open('voucher/edit/'.$voucher->id_voucher); ?>

    <div class="voucher-edit-body">
        <div class="form-group">
            <label>Kode Voucher</label>
            <input type="text" name="kode_voucher" class="form-control" value="<?php echo html_escape($voucher->kode_voucher); ?>" required>
        </div>

        <div class="form-group">
            <label>Nama Voucher</label>
            <input type="text" name="nama_voucher" class="form-control" value="<?php echo html_escape($voucher->nama_voucher); ?>" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required><?php echo html_escape($voucher->deskripsi); ?></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Voucher</label>
            <select name="jenis_voucher" class="form-control" required>
                <option value="diskon_persentase" <?php echo ($voucher->jenis_voucher == 'diskon_persentase') ? 'selected' : ''; ?>>Diskon Persentase (%)</option>
                <option value="diskon_nominal" <?php echo ($voucher->jenis_voucher == 'diskon_nominal') ? 'selected' : ''; ?>>Diskon Nominal (Rp)</option>
                <option value="gratis_ongkir" <?php echo ($voucher->jenis_voucher == 'gratis_ongkir') ? 'selected' : ''; ?>>Gratis Ongkir</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai Diskon</label>
            <input type="number" name="nilai_diskon" class="form-control" value="<?php echo $voucher->nilai_diskon ?: ''; ?>">
        </div>

        <div class="form-group">
            <label>Minimum Pembelian</label>
            <input type="number" name="minimum_pembelian" class="form-control" value="<?php echo $voucher->minimum_pembelian; ?>">
        </div>

        <div class="form-group">
            <label>Maksimum Potongan</label>
            <input type="number" name="maksimum_potongan" class="form-control" value="<?php echo $voucher->maksimum_potongan ?: ''; ?>">
        </div>

        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="<?php echo date('Y-m-d', strtotime($voucher->tanggal_mulai)); ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Berakhir</label>
            <input type="date" name="tanggal_berakhir" class="form-control" value="<?php echo date('Y-m-d', strtotime($voucher->tanggal_berakhir)); ?>" required>
        </div>

        <div class="form-group">
            <label>Kuota Keseluruhan</label>
            <input type="number" name="kuota_keseluruhan" class="form-control" value="<?php echo $voucher->kuota_keseluruhan ?: ''; ?>">
        </div>

        <div class="form-group">
            <label>Batas Penggunaan per Akun</label>
            <input type="number" name="batas_per_akun" class="form-control" value="<?php echo $voucher->batas_per_akun; ?>">
        </div>

        <div class="form-group">
            <label>Status Voucher</label>
            <select name="status_voucher" class="form-control" required>
                <option value="aktif" <?php echo ($voucher->status_voucher == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                <option value="nonaktif" <?php echo ($voucher->status_voucher == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
        </div>
    </div>

    <div class="voucher-edit-actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
        <a href="<?php echo base_url('voucher')?>" class="btn btn-default">Batal</a>
    </div>

    <?php echo form_close(); ?>
</div>
