<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4 small">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('shop?category=' . esc($product['category_slug'])) ?>"><?= esc($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Multiple Product Images Gallery -->
            <div class="col-lg-6">
                <?php $mainImg = $product['images'][0]['image_path'] ?? $product['primary_image']; ?>
                <div class="border rounded bg-white overflow-hidden mb-3" style="aspect-ratio:3/4;">
                    <img id="mainProductImage" src="<?= base_url($mainImg) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100" style="object-fit:cover;">
                </div>
                <?php if (count($product['images']) > 1): ?>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($product['images'] as $img): ?>
                            <button type="button" class="btn p-0 border rounded overflow-hidden js-thumb-btn" style="width:78px;height:96px;" data-src="<?= base_url($img['image_path']) ?>">
                                <img src="<?= base_url($img['image_path']) ?>" alt="<?= esc($product['name']) ?>" class="w-100 h-100" style="object-fit:cover;">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Info & Interactive Variant Selection -->
            <div class="col-lg-6">
                <div class="small text-uppercase text-muted mb-1" style="letter-spacing:0.15em;"><?= esc($product['category_name']) ?></div>
                <h1 class="display-6 fw-semibold mb-2"><?= esc($product['name']) ?></h1>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="text-warning small">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                            <i class="bi bi-star<?= $s <= round($avgRating) ? '-fill' : '' ?>"></i>
                        <?php endfor; ?>
                        <span class="text-dark ms-1 fw-semibold"><?= number_format($avgRating, 1) ?></span>
                        <span class="text-muted">(<?= (int) $reviewCount ?> verified review<?= $reviewCount === 1 ? '' : 's' ?>)</span>
                    </div>
                </div>

                <div class="d-flex align-items-baseline gap-3 mb-4">
                    <?php if ($product['has_discount']): ?>
                        <span class="fs-3 fw-bold text-danger"><?= esc($brand->formatPrice((float) $product['effective_price'])) ?></span>
                        <span class="fs-5 text-muted text-decoration-line-through"><?= esc($brand->formatPrice((float) $product['base_price'])) ?></span>
                        <span class="badge bg-danger">Save <?= (int) $product['discount_percent'] ?>%</span>
                    <?php else: ?>
                        <span class="fs-3 fw-bold"><?= esc($brand->formatPrice((float) $product['base_price'])) ?></span>
                    <?php endif; ?>
                </div>

                <p class="text-muted mb-4"><?= nl2br(esc($product['description'])) ?></p>

                <?php
                $sizes  = [];
                $colors = [];
                foreach ($product['variants'] as $v) {
                    $sizes[$v['size']] = true;
                    $colors[$v['color_name']] = $v['color_hex'];
                }
                ?>

                <!-- Size Selection -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">1. Select Size <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-2" id="sizeOptions">
                        <?php foreach (array_keys($sizes) as $sz): ?>
                            <button type="button" class="tbs-variant-option js-size-btn" data-size="<?= esc($sz) ?>">
                                <?= esc($sz) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Color Selection -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">2. Select Color <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-2" id="colorOptions">
                        <?php foreach ($colors as $cName => $cHex): ?>
                            <button type="button" class="tbs-variant-option d-inline-flex align-items-center gap-2 js-color-btn" data-color="<?= esc($cName) ?>">
                                <span class="tbs-color-swatch" style="background-color:<?= esc($cHex) ?>;"></span>
                                <span><?= esc($cName) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Stock & Variant Feedback -->
                <div id="variantStockBadge" class="small mb-4 fw-semibold text-muted">
                    Please select both a size and color to check live availability.
                </div>

                <!-- Quantity & Actions -->
                <div class="row g-3 align-items-center mb-4">
                    <div class="col-4 col-sm-3">
                        <label class="form-label small fw-bold text-uppercase mb-1">Qty</label>
                        <input type="number" id="detailQtyInput" class="form-control text-center" value="1" min="1" max="20">
                    </div>
                    <div class="col-8 col-sm-9 pt-sm-4">
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="button" id="detailAddToCartBtn" class="btn btn-tbs-primary flex-grow-1">
                                <i class="bi bi-bag-plus me-2"></i>Add to Cart
                            </button>
                            <button type="button" id="detailBuyNowBtn" class="btn btn-tbs-gold flex-grow-1">
                                Buy Now
                            </button>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 small text-muted d-grid gap-1">
                    <div><i class="bi bi-truck me-2 text-dark"></i>Complimentary delivery on orders over <?= esc($brand->formatPrice($brand->freeShippingThreshold)) ?></div>
                    <div><i class="bi bi-cash-coin me-2 text-dark"></i>Cash on Delivery available nationwide</div>
                    <div><i class="bi bi-arrow-repeat me-2 text-dark"></i>14-day sizing exchange &amp; return support</div>
                </div>
            </div>
        </div>

        <!-- Customer Reviews & Ratings -->
        <div class="mt-5 pt-5 border-top">
            <div class="row g-4">
                <div class="col-lg-7">
                    <h3 class="h4 mb-4">Verified Customer Reviews (<?= (int) $reviewCount ?>)</h3>
                    <?php if (empty($reviews)): ?>
                        <div class="bg-white border rounded p-4 text-muted">
                            No verified reviews for this piece yet.
                        </div>
                    <?php else: ?>
                        <div class="d-grid gap-3">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="bg-white border rounded p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="text-warning">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i class="bi bi-star<?= $s <= (int) $rev['rating'] ? '-fill' : '' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-patch-check-fill me-1"></i>Verified Purchase
                                        </span>
                                    </div>
                                    <h6 class="fw-bold mb-1"><?= esc($rev['title']) ?></h6>
                                    <p class="small text-muted mb-2"><?= nl2br(esc($rev['comment'])) ?></p>
                                    <div class="small text-muted">
                                        By <strong><?= esc($rev['customer_name']) ?></strong> on <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white border rounded p-4">
                        <h4 class="h5 mb-3">Write a Verified Review</h4>
                        <?php if (! $customerLoggedIn): ?>
                            <p class="small text-muted mb-3">Sign in with your account to review products from delivered orders.</p>
                            <a href="<?= base_url('login') ?>" class="btn btn-tbs-outline btn-sm">Sign In to Review</a>
                        <?php elseif ($eligibleOrderId === null): ?>
                            <p class="small text-muted mb-0">
                                Verified reviews are exclusively unlocked for customers who have received this item in a <strong>Delivered</strong> order.
                            </p>
                        <?php else: ?>
                            <form action="<?= base_url('product/' . (int) $product['id'] . '/review') ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Rating</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5">5 Stars — Exceptional</option>
                                        <option value="4">4 Stars — Very Good</option>
                                        <option value="3">3 Stars — Satisfactory</option>
                                        <option value="2">2 Stars — Fair</option>
                                        <option value="1">1 Star — Poor</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Review Headline</label>
                                    <input type="text" name="title" class="form-control" required maxlength="150" placeholder="e.g. Tailored fit & soft fabric">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Your Experience</label>
                                    <textarea name="comment" rows="3" class="form-control" required minlength="10" placeholder="Share details on sizing, fabric, and tailoring..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-tbs-primary w-100">Submit Verified Review</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (! empty($relatedProducts)): ?>
            <div class="mt-5 pt-5 border-top">
                <div class="tbs-section-kicker">Complete the Look</div>
                <h3 class="tbs-section-title mb-4">Related Apparel</h3>
                <div class="row g-4">
                    <?= view('partials/product_grid', ['products' => $relatedProducts, 'brand' => $brand]) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function ($) {
    const variants = <?= json_encode($product['variants']) ?>;
    let selectedSize = null;
    let selectedColor = null;

    $('.js-thumb-btn').on('click', function () {
        $('#mainProductImage').attr('src', $(this).data('src'));
    });

    function findMatchingVariant() {
        if (!selectedSize || !selectedColor) return null;
        return variants.find(v => v.size === selectedSize && v.color_name === selectedColor) || null;
    }

    function updateVariantUI() {
        const match = findMatchingVariant();
        const $badge = $('#variantStockBadge');

        if (!selectedSize || !selectedColor) {
            $badge.removeClass('text-success text-danger').addClass('text-muted')
                .text('Please select both a size and color to check live availability.');
            return;
        }

        if (!match) {
            $badge.removeClass('text-success text-muted').addClass('text-danger')
                .text(`Combination ${selectedSize} / ${selectedColor} is not offered. Choose another option.`);
            return;
        }

        const stock = parseInt(match.stock_qty, 10);
        if (stock > 0) {
            $badge.removeClass('text-danger text-muted').addClass('text-success')
                .html(`<i class="bi bi-check-circle-fill me-1"></i>In Stock (${stock} available) — SKU: ${match.sku}`);
            $('#detailQtyInput').attr('max', stock);
        } else {
            $badge.removeClass('text-success text-muted').addClass('text-danger')
                .text(`Out of stock in ${selectedSize} / ${selectedColor}.`);
        }
    }

    $('.js-size-btn').on('click', function () {
        $('.js-size-btn').removeClass('active');
        $(this).addClass('active');
        selectedSize = $(this).data('size');
        updateVariantUI();
    });

    $('.js-color-btn').on('click', function () {
        $('.js-color-btn').removeClass('active');
        $(this).addClass('active');
        selectedColor = $(this).data('color');
        updateVariantUI();
    });

    $('#detailAddToCartBtn').on('click', function () {
        const match = findMatchingVariant();
        if (!selectedSize || !selectedColor) {
            window.TBSStore.showToast('Please select both a size and color before adding to bag.', false);
            return;
        }
        if (!match || parseInt(match.stock_qty, 10) < 1) {
            window.TBSStore.showToast('Selected option is out of stock.', false);
            return;
        }
        const qty = Math.max(1, parseInt($('#detailQtyInput').val(), 10) || 1);
        $.post(window.TBSStore.baseUrl + 'cart/add', { variant_id: match.id, quantity: qty })
            .done(function (res) {
                window.TBSStore.updateCartBadges(res.summary.item_count);
                window.TBSStore.showToast(res.message, true);
            })
            .fail(function (xhr) {
                window.TBSStore.showToast(xhr.responseJSON?.message || 'Unable to add item.', false);
            });
    });

    $('#detailBuyNowBtn').on('click', function () {
        const match = findMatchingVariant();
        if (!selectedSize || !selectedColor) {
            window.TBSStore.showToast('Please select both a size and color first.', false);
            return;
        }
        if (!match || parseInt(match.stock_qty, 10) < 1) {
            window.TBSStore.showToast('Selected option is out of stock.', false);
            return;
        }
        const qty = Math.max(1, parseInt($('#detailQtyInput').val(), 10) || 1);
        window.location.href = `${window.TBSStore.baseUrl}checkout?buy_now_variant=${match.id}&qty=${qty}`;
    });
})(jQuery);
</script>
<?= $this->endSection() ?>
