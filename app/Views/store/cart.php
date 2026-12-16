<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="mb-4 pb-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <div class="tbs-section-kicker">Your Selection</div>
                <h1 class="tbs-section-title mb-0">Shopping Bag</h1>
            </div>
            <a href="<?= base_url('shop') ?>" class="btn btn-tbs-outline btn-sm">Continue Shopping</a>
        </div>

        <?php if (empty($summary['items'])): ?>
            <div class="bg-white border rounded p-5 text-center">
                <i class="bi bi-bag fs-1 text-muted d-block mb-3"></i>
                <h3 class="mb-2">Your shopping bag is currently empty</h3>
                <p class="text-muted mb-4">Explore our tailored apparel, new arrivals, and summer clearance offers.</p>
                <a href="<?= base_url('shop') ?>" class="btn btn-tbs-primary">Browse Collection</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bg-white border rounded overflow-hidden">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Price</th>
                                        <th style="width:140px;">Quantity</th>
                                        <th>Total</th>
                                        <th class="pe-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($summary['items'] as $item): ?>
                                        <tr class="js-cart-row" data-cart-item-id="<?= (int) $item['cart_item_id'] ?>">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['name']) ?>"
                                                         class="rounded border" style="width:68px;height:88px;object-fit:cover;">
                                                    <div>
                                                        <a href="<?= base_url('product/' . esc($item['slug'])) ?>" class="fw-semibold text-dark d-block">
                                                            <?= esc($item['name']) ?>
                                                        </a>
                                                        <div class="small text-muted">
                                                            Size: <strong><?= esc($item['size']) ?></strong> &middot;
                                                            Color: <strong><?= esc($item['color_name']) ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-semibold"><?= esc($brand->formatPrice((float) $item['unit_price'])) ?></span>
                                                <?php if ($item['has_discount']): ?>
                                                    <div class="small text-muted text-decoration-line-through">
                                                        <?= esc($brand->formatPrice((float) $item['base_price'])) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-secondary js-qty-step" type="button" data-delta="-1">-</button>
                                                    <input type="text" class="form-control text-center js-cart-qty-input" value="<?= (int) $item['quantity'] ?>" readonly>
                                                    <button class="btn btn-outline-secondary js-qty-step" type="button" data-delta="1">+</button>
                                                </div>
                                            </td>
                                            <td class="fw-bold js-cart-line-total">
                                                <?= esc($brand->formatPrice((float) $item['line_total'])) ?>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <button type="button" class="btn btn-sm btn-link text-danger js-remove-cart-item" title="Remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white border rounded p-4">
                        <h4 class="h5 fw-semibold mb-3 pb-2 border-bottom">Order Summary</h4>

                        <form id="couponForm" class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase">Promo / Coupon Code</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="couponCodeInput" name="coupon_code"
                                       value="<?= esc(session()->get('applied_coupon_code') ?? '') ?>"
                                       class="form-control text-uppercase" placeholder="e.g. SUMMER20">
                                <button class="btn btn-dark" type="submit">Apply</button>
                            </div>
                        </form>

                        <div class="d-grid gap-2 small mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold" id="cartSubtotal"><?= esc($brand->formatPrice((float) $summary['subtotal'])) ?></span>
                            </div>
                            <?php if ($summary['product_savings'] > 0): ?>
                                <div class="d-flex justify-content-between text-success">
                                    <span>Sale Savings</span>
                                    <span>-<?= esc($brand->formatPrice((float) $summary['product_savings'])) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between text-success <?= $summary['coupon_discount'] > 0 ? '' : 'd-none' ?>" id="cartDiscountRow">
                                <span>Coupon Discount</span>
                                <span id="cartDiscount">-<?= esc($brand->formatPrice((float) $summary['coupon_discount'])) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Delivery Charge</span>
                                <span id="cartShipping">
                                    <?= $summary['shipping_fee'] > 0 ? esc($brand->formatPrice((float) $summary['shipping_fee'])) : 'Complimentary' ?>
                                </span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between fs-6 fw-bold">
                                <span>Final Total</span>
                                <span id="cartTotal"><?= esc($brand->formatPrice((float) $summary['final_total'])) ?></span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="<?= base_url('checkout') ?>" class="btn btn-tbs-primary">Proceed to Checkout</a>
                            <a href="<?= base_url('shop') ?>" class="btn btn-tbs-outline">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
