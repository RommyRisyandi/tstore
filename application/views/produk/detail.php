<section class="product-detail py-4">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav class="breadcrumb-container mb-4" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('produk'); ?>">Produk</a></li>
                <li class="breadcrumb-item active"><?php echo html_escape($title); ?></li>
            </ol>
        </nav>

        <!-- Flash messages -->
        <?php if($this->session->flashdata('sukses')): ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('sukses'); ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('warning')): ?>
            <div class="alert alert-warning"><?php echo $this->session->flashdata('warning'); ?></div>
        <?php endif; ?>

        <div class="product-detail-grid">
            <!-- Product Images -->
            <div class="product-detail-images">
                <div class="main-image">
                    <img src="<?php echo base_url('assets/upload/images/'.$produk->gambar); ?>" alt="<?php echo html_escape($produk->nama_produk); ?>">
                </div>
                <?php if($gambar): ?>
                <div class="thumbnail-row">
                    <div class="thumbnail active">
                        <img src="<?php echo base_url('assets/upload/images/thumbs/'.$produk->gambar); ?>" alt="Thumbnail 1">
                    </div>
                    <?php foreach($gambar as $g): ?>
                    <div class="thumbnail">
                        <img src="<?php echo base_url('assets/upload/images/thumbs/'.$g->gambar); ?>" alt="<?php echo html_escape($g->judul_gambar); ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="product-detail-info">
                <div class="product-header">
                    <h1 class="product-title"><?php echo html_escape($title); ?></h1>
                    <?php if($active_discount): ?>
                    <span class="promo-badge">PROMO</span>
                    <?php endif; ?>
                </div>

                <?php echo form_open(base_url('belanja/add')); ?>
                <?php echo form_hidden('id', $produk->id_produk); ?>
                <?php echo form_hidden('name', $produk->nama_produk); ?>
                <?php 
                $display_price = $produk->harga;
                if($active_discount) {
                    if($active_discount->jenis_diskon == 'persentase') {
                        $diskon_amount = $produk->harga * $active_discount->nilai_diskon / 100;
                        $display_price = $produk->harga - $diskon_amount;
                    } else {
                        $display_price = $produk->harga - $active_discount->nilai_diskon;
                    }
                    if($display_price < 0) $display_price = 0;
                }
                ?>
                <?php echo form_hidden('price', (int)$display_price); ?>
                <?php echo form_hidden('redirect_page', str_replace('index.php/','',current_url())); ?>

                <div class="product-price">
                    <?php if($active_discount): ?>
                        <span class="price-original">Rp <?php echo number_format($produk->harga,'0',',','.'); ?></span>
                        <span class="price-current">Rp <?php echo number_format((int)$display_price,'0',',','.'); ?></span>
                        <span class="price-discount-badge">
                            Diskon <?php echo $active_discount->jenis_diskon == 'persentase' ? $active_discount->nilai_diskon.'%' : 'Rp '.number_format($active_discount->nilai_diskon,'0',',','.'); ?>
                        </span>
                    <?php else: ?>
                        <span class="price-current">Rp <?php echo number_format($produk->harga,'0',',','.'); ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-description mb-4">
                    <?php echo $produk->keterangan; ?>
                </div>

                <div class="product-actions">
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn minus" onclick="changeQty(this, -1)"><i class="fas fa-minus"></i></button>
                        <input type="number" name="qty" value="1" min="1" class="qty-input">
                        <button type="button" class="qty-btn plus" onclick="changeQty(this, 1)"><i class="fas fa-plus"></i></button>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary btn-lg btn-add-to-cart">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>

                    <?php if($this->session->userdata('id_pelanggan')): ?>
                    <a href="<?php echo base_url('wishlist/add/'.$produk->id_produk.'?slug='.$produk->slug_produk); ?>" class="btn btn-outline btn-lg btn-wishlist" id="wishlist-btn">
                        <i class="fas fa-heart"></i> <?php echo $is_wishlist ? 'Added to Wishlist' : 'Add to Wishlist'; ?>
                    </a>
                    <?php else: ?>
                    <a href="<?php echo base_url('masuk'); ?>" class="btn btn-outline btn-lg btn-wishlist">
                        <i class="fas fa-heart"></i> Login to Wishlist
                    </a>
                    <?php endif; ?>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if(!empty($produk_related)): ?>
        <section class="related-products py-4">
            <div class="container">
                <h3 class="section-title">Produk Terkait</h3>
                <div class="product-grid">
                    <?php foreach ($produk_related as $rel): ?>
                    <?php echo form_open(base_url('belanja/add')); ?>
                    <?php echo form_hidden('id', $rel->id_produk); ?>
                    <?php echo form_hidden('qty', 1); ?>
                    <?php echo form_hidden('price', $rel->harga); ?>
                    <?php echo form_hidden('name', $rel->nama_produk); ?>
                    <?php echo form_hidden('redirect_page', str_replace('index.php/','',current_url())); ?>
                    <div class="product-card">
                        <div class="product-card-image" style="position: relative; height: 200px; overflow: hidden; border-radius: 0.5rem;">
                            <a href="<?php echo base_url('produk/detail/'.$rel->slug_produk); ?>">
                                <img src="<?php echo base_url('assets/upload/images/'.$rel->gambar); ?>" alt="<?php echo html_escape($rel->nama_produk); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </a>
                        </div>
                        <div class="product-card-body p-3">
                            <a href="<?php echo base_url('produk/detail/'.$rel->slug_produk); ?>" class="product-card-title"><?php echo html_escape($rel->nama_produk); ?></a>
                            <div class="product-card-price">Rp <?php echo number_format($rel->harga,'0',',','.'); ?></div>
                            <button type="submit" class="btn btn-primary btn-sm btn-add-related mt-2">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Reviews -->
        <section class="product-reviews py-4">
            <div class="container">
                <h3 class="section-title">Ulasan Pelanggan</h3>
                <?php if(isset($rating_rata) && $rating_rata->total > 0): ?>
                <div class="rating-summary row">
                    <div class="col-md-6">
                        <div class="rating-card p-4 text-center">
                            <div class="rating-stars text-warning mb-2">
                                <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fa fa-star <?php echo ($i <= round($rating_rata->rata)) ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <h4 class="mb-1"><?php echo number_format($rating_rata->rata, 1); ?> / 5</h4>
                            <p class="text-muted mb-0"><?php echo $rating_rata->total; ?> ulasan</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="rating-card p-4 text-center">
                            <h5 class="mb-3">Distribusi Rating</h5>
                            <?php for($i=5; $i>=1; $i--): ?>
                            <div class="rating-row d-flex align-items-center mb-2">
                                <span class="text-muted small w-25"><?php echo $i; ?> ★</span>
                                <div class="progress flex-grow-1" style="height: 8px; background: #e9ecef;">
                                    <div class="progress-bar bg-warning" style="width: 50%"></div>
                                </div>
                                <span class="text-muted small w-10">12%</span>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($this->session->userdata('id_pelanggan') && !$sudah_ulasan): ?>
                <div class="review-form-card card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Berikan Ulasan Anda</h5>
                    </div>
                    <div class="card-body">
                        <?php echo form_open(base_url('produk/tambah_ulasan/'.$produk->id_produk)); ?>
                        <input type="hidden" name="slug" value="<?php echo $produk->slug_produk; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rating</label>
                            <div class="rating-box text-center" data-rating-box>
                                <input type="radio" name="rating" id="star-5" value="5" aria-label="5 bintang">
                                <label for="star-5" title="Sangat Puas"><i class="fa fa-star"></i></label>
                                <input type="radio" name="rating" id="star-4" value="4" aria-label="4 bintang">
                                <label for="star-4" title="Puas"><i class="fa fa-star"></i></label>
                                <input type="radio" name="rating" id="star-3" value="3" aria-label="3 bintang">
                                <label for="star-3" title="Cukup"><i class="fa fa-star"></i></label>
                                <input type="radio" name="rating" id="star-2" value="2" aria-label="2 bintang">
                                <label for="star-2" title="Kurang"><i class="fa fa-star"></i></label>
                                <input type="radio" name="rating" id="star-1" value="1" aria-label="1 bintang">
                                <label for="star-1" title="Buruk"><i class="fa fa-star"></i></label>
                            </div>
                            <p class="rating-hint text-muted small mb-0" data-rating-hint>Pilih rating bintang</p>
                            <?php echo form_error('rating', '<span class="text-danger small d-block">', '</span>'); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ulasan</label>
                            <textarea class="form-control" name="ulasan" placeholder="Tulis ulasan produk..." rows="4"></textarea>
                            <?php echo form_error('ulasan', '<span class="text-danger small d-block">', '</span>'); ?>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Kirim Ulasan</button>
                        <?php echo form_close(); ?>
                    </div>
                </div>
                <?php elseif($sudah_ulasan): ?>
                <div class="alert alert-info shadow-sm mb-4">Anda sudah memberi ulasan pada produk ini.</div>
                <?php elseif(!$this->session->userdata('id_pelanggan')): ?>
                <div class="alert alert-info shadow-sm mb-4">
                    <a href="<?php echo base_url('masuk'); ?>" class="alert-link">Login</a> untuk memberi ulasan.
                </div>
                <?php endif; ?>

                <?php if(!empty($ulasan)): ?>
                <div class="reviews-list row">
                    <?php foreach($ulasan as $u): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="review-card card shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-1"><?php echo html_escape($u->nama_pelanggan); ?></h6>
                                    <?php if($u->status_review !== 'Approve'): ?>
                                    <span class="badge bg-warning text-dark small">Menunggu persetujuan</span>
                                    <?php endif; ?>
                                    <small class="text-muted"><?php echo date('d M Y', strtotime($u->tanggal_review)); ?></small>
                                </div>
                                <div class="text-warning mb-2">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fa fa-star <?php echo ($i <= $u->rating) ? '' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-0"><?php echo nl2br(html_escape($u->ulasan)); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php elseif(isset($rating_rata) && $rating_rata->total == 0): ?>
                <div class="alert alert-info shadow-sm mb-4">Belum ada ulasan untuk produk ini.</div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</section>

<script>
function changeQty(btn, delta) {
    var input = btn.parentElement.querySelector('.qty-input');
    var val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    input.value = val;
}

(function () {
    var box = document.querySelector('[data-rating-box]');
    if (!box) return;
    var hint = document.querySelector('[data-rating-hint]');
    var labels = {1: 'Buruk', 2: 'Kurang', 3: 'Cukup', 4: 'Puas', 5: 'Sangat Puas'};
    var inputs = box.querySelectorAll('input[name="rating"]');
    var starLabels = box.querySelectorAll('label');

    function showHint(text, active) {
        if (!hint) return;
        hint.textContent = text;
        hint.style.color = active ? '#ff9800' : '';
    }

    inputs.forEach(function (input) {
        input.addEventListener('change', function () {
            showHint(input.value + ' / 5 — ' + labels[input.value], true);
        });
    });

    starLabels.forEach(function (label) {
        label.addEventListener('mouseenter', function () {
            var id = label.getAttribute('for');
            var val = id ? id.replace('star-', '') : '';
            if (labels[val]) showHint(val + ' / 5 — ' + labels[val], true);
        });
    });

    box.addEventListener('mouseleave', function () {
        var checked = box.querySelector('input[name="rating"]:checked');
        if (checked) {
            showHint(checked.value + ' / 5 — ' + labels[checked.value], true);
        } else {
            showHint('Pilih rating bintang', false);
        }
    });
})();
</script>
