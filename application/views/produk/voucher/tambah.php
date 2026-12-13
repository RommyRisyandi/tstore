<style>
.voucher-form-card {
    /* Lebar pas mengikuti container, tanpa ruang kosong kiri-kanan di layar lebar */
    max-width: none;
    margin: 0 0 30px 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #eaeaea;
    overflow: hidden;
}
.voucher-form-header {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: #fff;
    padding: 24px;
}
.voucher-form-header h4 {
    margin: 0 0 8px 0;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}
.voucher-form-header p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.95;
}
.voucher-form-body {
    padding: 28px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}
.voucher-form-body .form-group {
    display: flex;
    flex-direction: column;
    margin: 0;
}
.voucher-form-body label {
    font-weight: 600;
    font-size: 0.85rem;
    color: #374151;
    margin-bottom: 6px;
}
.voucher-form-body .form-control {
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
.voucher-form-body select.form-control {
    min-height: 44px;
    padding-right: 36px;
}
.voucher-form-body .form-control:focus {
    outline: none;
    border-color: #ffc107;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255,193,7,0.15);
}
.voucher-form-body small.text-muted {
    font-size: 0.78rem;
    color: #6b7280;
    margin-top: 5px;
    line-height: 1.4;
}
.voucher-form-actions {
    padding: 20px 28px 28px 28px;
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    border-top: 1px solid #f1f5f9;
}
.voucher-form-actions .btn {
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
.voucher-form-actions .btn-primary {
    background: #ffc107;
    color: #212529;
}
.voucher-form-actions .btn-primary:hover {
    background: #e0a800;
    transform: translateY(-1px);
}
.voucher-form-actions .btn-default {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
}
.voucher-form-actions .btn-default:hover {
    background: #e2e8f0;
    color: #1e293b;
}

/* Responsive */
@media (max-width: 640px) {
    .voucher-form-card {
        margin: 0 12px 24px 12px;
    }
    .voucher-form-body {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
    }
    .voucher-form-actions {
        flex-direction: column;
        padding: 16px 20px 20px 20px;
    }
    .voucher-form-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="voucher-form-card">
    <div class="voucher-form-header">
        <h4><i class="fa fa-tag"></i> Tambah Voucher Toko</h4>
        <p>Buat voucher diskon untuk pelanggan toko Anda.</p>
    </div>

    <?php echo form_open('voucher/tambah'); ?>

    <div class="voucher-form-body">
        <div class="form-group">
            <label>Kode Voucher</label>
            <input type="text" name="kode_voucher" class="form-control" placeholder="Contoh: HEMAT20" required>
            <small class="text-muted">Kode akan diubah menjadi huruf besar otomatis.</small>
        </div>

        <div class="form-group">
            <label>Nama Voucher</label>
            <input type="text" name="nama_voucher" class="form-control" placeholder="Contoh: Diskon 20%" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Voucher</label>
            <select name="jenis_voucher" class="form-control" required>
                <option value="diskon_persentase">Diskon Persentase (%)</option>
                <option value="diskon_nominal">Diskon Nominal (Rp)</option>
                <option value="gratis_ongkir">Gratis Ongkir</option>
            </select>
        </div>

        <div class="form-group">
            <label>Nilai Diskon</label>
            <input type="number" name="nilai_diskon" class="form-control" placeholder="Contoh: 20 atau 15000">
            <small class="text-muted">Untuk persentase masukkan angka (1-100), untuk nominal masukkan jumlah rupiah.</small>
        </div>

        <div class="form-group">
            <label>Minimum Pembelian</label>
            <input type="number" name="minimum_pembelian" class="form-control" value="0" placeholder="Contoh: 100000">
        </div>

        <div class="form-group">
            <label>Maksimum Potongan</label>
            <input type="number" name="maksimum_potongan" class="form-control" placeholder="Contoh: 30000 (kosongkan jika tanpa batas)">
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
            <label>Kuota Keseluruhan</label>
            <input type="number" name="kuota_keseluruhan" class="form-control" placeholder="Kosongkan jika tidak terbatas">
        </div>

        <div class="form-group">
            <label>Batas Penggunaan per Akun</label>
            <input type="number" name="batas_per_akun" class="form-control" value="1" placeholder="Contoh: 1">
        </div>
    </div>

    <div class="voucher-form-actions">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Voucher</button>
        <a href="<?php echo base_url('voucher')?>" class="btn btn-default">Batal</a>
    </div>

    <?php echo form_close(); ?>
</div>
