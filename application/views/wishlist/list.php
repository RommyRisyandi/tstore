<section class="wishlist-section py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h2><i class="fas fa-heart"></i> Wishlist</h2>
            </div>
        </div>

        <?php if($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('sukses'); ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('warning')): ?>
            <div class="alert alert-warning"><?php echo $this->session->flashdata('warning'); ?></div>
        <?php endif; ?>

        <?php if(!empty($wishlist)): ?>
            <div class="product-grid">
                <?php foreach($wishlist as $w): ?>
                    <?php
                    $id_produk = $w->id_produk;
                    $produk    = $this->produk_model->detail($id_produk);
                    ?>
                    <div class="product-card">
                        <div class="product-image-wrapper" style="position: relative; height: 200px; overflow: hidden; border-radius: 0.5rem;">
                            <a href="<?php echo base_url('produk/detail/'.$w->slug_produk); ?>">
                                <img src="<?php echo base_url('assets/upload/images/thumbs/'.$w->gambar); ?>" alt="<?php echo html_escape($w->nama_produk); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                            <a href="<?php echo base_url('wishlist/remove/'.$w->id_wishlist); ?>" class="remove-wishlist-btn" data-confirm="Hapus dari wishlist?"><i class="fas fa-times"></i></a>
                        </div>
                        <div class="product-card-body p-3">
                            <a href="<?php echo base_url('produk/detail/'.$w->slug_produk); ?>" class="product-title"><?php echo html_escape($w->nama_produk); ?></a>
                            <div class="product-price">
                                <?php if(!empty($w->diskon_info)): ?>
                                    <span class="price-original">Rp <?php echo number_format($w->harga,'0',',','.'); ?></span>
                                    <span class="price-discounted">Rp <?php echo number_format((int)$w->harga_diskon,'0',',','.'); ?></span>
                                    <span class="discount-badge"><?php echo $w->diskon_info->jenis_diskon == 'persentase' ? $w->diskon_info->nilai_diskon.'%' : 'Rp '.number_format($w->diskon_info->nilai_diskon,'0',',','.'); ?></span>
                                <?php else: ?>
                                    Rp <?php echo number_format($w->harga,'0',',','.'); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state text-center py-5">
                <i class="fas fa-heart-broken" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                <h3>Wishlist Kosong</h3>
                <p>Belum ada produk yang ditambahkan ke wishlist.</p>
                <a href="<?php echo base_url('produk'); ?>" class="btn btn-primary"><i class="fas fa-store"></i> Mulai Belanja</a>
            </div>
        <?php endif; ?>
    </div>
</section>
