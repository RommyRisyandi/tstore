<section class="cart-section p-4">
    <div class="container">
        <!-- Cart Items -->
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h4>
                <a href="<?php echo base_url('produk'); ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Lanjut Belanja</a>
            </div>
            <div class="card-body">
                <?php if($this->session->flashdata('sukses')): ?>
                    <div class="alert alert-success"><?php echo $this->session->flashdata('sukses'); ?></div>
                <?php endif; ?>
                <?php if($this->session->flashdata('warning')): ?>
                    <div class="alert alert-warning"><?php echo $this->session->flashdata('warning'); ?></div>
                <?php endif; ?>

                <?php if(empty($keranjang)): ?>
                    <div class="empty-state">
                        <i class="fas fa-shopping-basket"></i>
                        <h3>Keranjang Belanja Kosong</h3>
                        <p>Belum ada produk dalam keranjang belanja Anda.</p>
                        <a href="<?php echo base_url('produk'); ?>" class="btn btn-primary"><i class="fas fa-store"></i> Mulai Belanja</a>
                    </div>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Gambar</th>
                                    <th>Produk</th>
                                    <th style="width: 15%;">Harga</th>
                                    <th style="width: 15%;">Jumlah</th>
                                    <th style="width: 15%;">Sub Total</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($keranjang as $item): ?>
                                    <?php
                                    $id_produk = $item['id'];
                                    $produk    = $this->produk_model->detail($id_produk);
                                    $sub_total = $item['price'] * $item['qty'];
                                    ?>
                                    <?php echo form_open(base_url('belanja/update_cart/'.$item['rowid'])); ?>
                                    <tr>
                                        <td>
                                            <div class="product-image" style="height: 60px; width: 60px; flex-shrink: 0;">
                                                <img src="<?php echo base_url('assets/upload/images/thumbs/'.$produk->gambar); ?>" alt="<?php echo $item['name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        </td>
                                        <td><?php echo html_escape($item['name']); ?></td>
                                        <td>Rp <?php echo number_format($item['price'],'0',',','.'); ?></td>
                                        <td>
                                            <div class="d-flex items-center gap-1">
                                                <button type="button" class="btn btn-outline btn-sm" onclick="updateQty('<?php echo $item['rowid']; ?>', -1)"><i class="fas fa-minus"></i></button>
                                                <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1" style="width: 50px; padding: 0.5rem; font-size: 0.875rem;">
                                                <button type="button" class="btn btn-outline btn-sm" onclick="updateQty('<?php echo $item['rowid']; ?>', 1)"><i class="fas fa-plus"></i></button>
                                            </div>
                                        </td>
                                        <td>Rp <?php echo number_format($sub_total,'0',',','.'); ?></td>
                                        <td>
                                            <button type="submit" name="update" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Update</button>
                                            <a href="<?php echo base_url('belanja/hapus/'.$item['rowid']); ?>" class="btn btn-danger btn-sm" data-confirm="Yakin ingin menghapus item ini?"><i class="fas fa-trash"></i> Hapus</a>
                                        </td>
                                    </tr>
                                    <?php echo form_close(); ?>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="4" class="font-bold text-right">Total Belanja:</td>
                                    <td colspan="2" class="font-bold">Rp <?php echo number_format($this->cart->total(),'0',',','.'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Checkout Form -->
        <?php if(!empty($keranjang)): ?>
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-file-invoice-dollar"></i> Formulir Check Out</h4>
            </div>
            <div class="card-body">
                <!-- Ringkasan Biaya -->
                <div class="callout callout-info mb-4">
                    <h4><i class="fas fa-calculator"></i> Ringkasan Biaya</h4>
                    <table class="table" style="border: none; margin: 0;">
                        <tr style="border-bottom: none;">
                            <td><strong>Subtotal Belanja</strong></td>
                            <td class="text-right">Rp <?php echo number_format($subtotal,'0',',','.'); ?></td>
                        </tr>
                        <tr style="border-bottom: none;">
                            <td>Diskon Voucher</td>
                            <td class="text-right">- Rp <?php echo number_format($voucher_discount,'0',',','.'); ?></td>
                        </tr>
                        <tr style="border-bottom: none;">
                            <td>Subsidi Ongkir Promosi</td>
                            <td class="text-right">- Rp <?php echo number_format($shipping_subsidy,'0',',','.'); ?></td>
                        </tr>
                        <tr style="border-bottom: none; font-weight: bold;">
                            <td>Total Akhir yang Dibayarkan</td>
                            <td class="text-right">Rp <?php echo number_format($final_total,'0',',','.'); ?></td>
                        </tr>
                    </table>
                </div>

                <!-- Kode Voucher -->
                <div class="form-group mb-4">
                    <label>Kode Voucher Diskon</label>
                    <input type="text" name="kode_voucher" class="form-control" placeholder="Masukkan kode voucher (jika ada)">
                    <small class="form-text">Masukkan kode voucher untuk mendapatkan diskon pada total pembayaran.</small>
                </div>

                <?php echo form_open(base_url('belanja/checkout')); ?>
                <input type="hidden" name="id_pelanggan" value="<?php echo $pelanggan->id_pelanggan; ?>">
                <input type="hidden" name="jumlah_transaksi" value="<?php echo $final_total; ?>">
                <input type="hidden" name="tanggal_transaksi" value="<?php echo date('Y-m-d'); ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label>Kode Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control" value="<?php echo $kode_transaksi; ?>" readonly required>
                    </div>
                    <div class="form-group">
                        <label>Nama Penerima</label>
                        <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Lengkap" value="<?php echo $pelanggan->nama_pelanggan; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email Penerima</label>
                        <input type="email" name="email" class="form-control" placeholder="Email" value="<?php echo $pelanggan->email; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Telepon Penerima</label>
                        <input type="text" name="telepon" class="form-control" placeholder="Telepon" value="<?php echo $pelanggan->telepon; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea name="alamat" class="form-control" placeholder="Alamat Lengkap"><?php echo $pelanggan->alamat; ?></textarea>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Check Out Sekarang</button>
                    <button type="reset" class="btn btn-outline btn-lg"><i class="fas fa-refresh"></i> Reset</button>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateQty(rowid, delta) {
    var input = document.querySelector('form input[name="qty"][value]');
    // Simple approach: submit form with updated qty
    var form = document.querySelector('form');
    // This is handled by the existing form submission
}
</script>
