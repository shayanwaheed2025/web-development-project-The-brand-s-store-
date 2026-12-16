<?php
/** @var array $product */
/** @var \Config\Brand $brand */
$inStock = (int) $product['total_stock'] > 0;
?>
<div class="tbs-product-card">
    <div class="tbs-product-media">
        <a href="<?= base_url('product/' . esc($product['slug'])) ?>">
            <img src="<?= base_url($product['primary_image']) ?>" alt="<?= esc($product['name']) ?>" loading="lazy">
        </a>
        <?php if ($product['has_discount']): ?>
            <span class="tbs-badge-discount">-<?= (int) $product['discount_percent'] ?>% OFF</span>
        <?php endif; ?>
        <span class="tbs-badge-stock <?= $inStock ? 'text-success' : 'text-danger' ?>">
            <?= $inStock ? 'In Stock' : 'Sold Out' ?>
        </span>
    </div>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="small text-uppercase text-muted mb-1" style="font-size:0.7rem;letter-spacing:0.1em;">
            <?= esc($product['category_name']) ?>
        </div>
        <h3 class="h6 fw-semibold mb-2" style="font-family:var(--tbs-font-sans);">
            <a href="<?= base_url('product/' . esc($product['slug'])) ?>" class="text-decoration-none">
                <?= esc($product['name']) ?>
            </a>
        </h3>

        <div class="d-flex align-items-baseline gap-2 mb-2">
            <?php if ($product['has_discount']): ?>
                <span class="fw-bold text-danger"><?= esc($brand->formatPrice((float) $product['effective_price'])) ?></span>
                <span class="small text-muted text-decoration-line-through"><?= esc($brand->formatPrice((float) $product['base_price'])) ?></span>
            <?php else: ?>
                <span class="fw-bold"><?= esc($brand->formatPrice((float) $product['base_price'])) ?></span>
            <?php endif; ?>
        </div>

        <div class="d-flex flex-wrap gap-1 mb-3">
            <?php if (! empty($product['available_sizes'])): ?>
                <?php foreach (array_slice($product['available_sizes'], 0, 5) as $sz): ?>
                    <span class="tbs-size-pill"><?= esc($sz) ?></span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="small text-muted">Out of stock</span>
            <?php endif; ?>
        </div>

        <div class="mt-auto d-grid gap-2">
            <div class="d-flex gap-2">
                <button type="button"
                        class="btn btn-sm btn-tbs-primary flex-grow-1 py-2 js-quick-add-cart"
                        data-variant-id="<?= (int) ($product['default_variant_id'] ?? 0) ?>"
                        <?= $inStock ? '' : 'disabled' ?>>
                    <i class="bi bi-bag-plus me-1"></i>Add to Cart
                </button>
                <?php if ($inStock && ! empty($product['default_variant_id'])): ?>
                    <a href="<?= base_url('checkout?buy_now_variant=' . (int) $product['default_variant_id'] . '&qty=1') ?>"
                       class="btn btn-sm btn-tbs-gold py-2 px-3">
                        Buy Now
                    </a>
                <?php else: ?>
                    <button class="btn btn-sm btn-secondary py-2 px-3" disabled>Buy Now</button>
                <?php endif; ?>
            </div>
            <a href="<?= base_url('product/' . esc($product['slug'])) ?>" class="btn btn-sm btn-outline-secondary">
                Product Details
            </a>
        </div>
    </div>
</div>
