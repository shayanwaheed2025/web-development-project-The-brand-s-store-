<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="mb-4 pb-3 border-bottom">
            <div class="tbs-section-kicker">Secure Checkout</div>
            <h1 class="tbs-section-title mb-0">Delivery &amp; Payment</h1>
        </div>

        <form action="<?= base_url('checkout/place-order') ?>" method="post" id="checkoutForm">
            <?= csrf_field() ?>
            <input type="hidden" name="idempotency_key" value="<?= esc($idempotencyKey) ?>">
            <?php if ($buyNowVariantId > 0): ?>
                <input type="hidden" name="buy_now_variant_id" value="<?= (int) $buyNowVariantId ?>">
                <input type="hidden" name="buy_now_qty" value="<?= (int) $buyNowQty ?>">
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="bg-white border rounded p-4 mb-4">
                        <h4 class="h5 mb-3">1. Contact &amp; Delivery Information</h4>

                        <?php if (! empty($addresses)): ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Saved Addresses (Optional Quick-Fill)</label>
                                <select id="savedAddressSelect" class="form-select form-select-sm">
                                    <option value="">-- Choose a saved address --</option>
                                    <?php foreach ($addresses as $addr): ?>
                                        <option value="<?= esc(json_encode($addr)) ?>">
                                            <?= esc($addr['label']) ?> — <?= esc($addr['address_line']) ?>, <?= esc($addr['city']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <?php $defaultAddr = $addresses[0] ?? null; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" name="customer_name" id="chkName" class="form-control" required
                                       value="<?= esc(old('customer_name') ?: ($defaultAddr['recipient_name'] ?? ($customer['full_name'] ?? ''))) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number *</label>
                                <input type="text" name="customer_phone" id="chkPhone" class="form-control" required
                                       value="<?= esc(old('customer_phone') ?: ($defaultAddr['phone'] ?? ($customer['phone'] ?? ''))) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Email Address *</label>
                                <input type="email" name="customer_email" class="form-control" required
                                       value="<?= esc(old('customer_email') ?: ($customer['email'] ?? '')) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Complete Delivery Address *</label>
                                <input type="text" name="shipping_address" id="chkAddress" class="form-control" required
                                       placeholder="Street, Building, Apartment/Suite"
                                       value="<?= esc(old('shipping_address') ?: ($defaultAddr['address_line'] ?? '')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">City *</label>
                                <input type="text" name="city" id="chkCity" class="form-control" required
                                       value="<?= esc(old('city') ?: ($defaultAddr['city'] ?? '')) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Postal Code *</label>
                                <input type="text" name="postal_code" id="chkPostal" class="form-control" required
                                       value="<?= esc(old('postal_code') ?: ($defaultAddr['postal_code'] ?? '')) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Delivery Notes (Optional)</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Gate code, preferred delivery time..."><?= esc(old('notes')) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border rounded p-4">
                        <h4 class="h5 mb-3">2. Payment Method</h4>
                        <div class="border rounded p-3 mb-2 bg-light">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="payCod" value="cod" checked>
                                <label class="form-check-label fw-semibold" for="payCod">
                                    <i class="bi bi-cash-coin me-2 text-success"></i>Cash on Delivery (COD)
                                </label>
                                <div class="small text-muted ms-4">Pay in cash upon receiving your parcel at your doorstep.</div>
                            </div>
                        </div>
                        <div class="border rounded p-3 opacity-50">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method_future" disabled>
                                <label class="form-check-label fw-semibold">
                                    <i class="bi bi-credit-card me-2"></i>Online Card / Digital Wallet (Coming Soon)
                                </label>
                                <div class="small text-muted ms-4">Modular payment gateway slot ready for future Stripe/card integration.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-5">
                    <div class="bg-white border rounded p-4">
                        <h4 class="h5 mb-3 pb-2 border-bottom">Order Summary</h4>
                        <div class="d-grid gap-3 mb-3">
                            <?php foreach ($summary['items'] as $item): ?>
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="d-flex gap-2">
                                        <img src="<?= base_url($item['image']) ?>" alt="<?= esc($item['name']) ?>"
                                             class="rounded border" style="width:52px;height:66px;object-fit:cover;">
                                        <div>
                                            <div class="small fw-semibold"><?= esc($item['name']) ?></div>
                                            <div class="small text-muted">
                                                <?= esc($item['size']) ?> / <?= esc($item['color_name']) ?> &times; <?= (int) $item['quantity'] ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="small fw-semibold"><?= esc($brand->formatPrice((float) $item['line_total'])) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>
                        <div class="d-grid gap-2 small mb-4">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Subtotal</span>
                                <span><?= esc($brand->formatPrice((float) $summary['subtotal'])) ?></span>
                            </div>
                            <?php if ($summary['coupon_discount'] > 0): ?>
                                <div class="d-flex justify-content-between text-success">
                                    <span>Coupon Discount</span>
                                    <span>-<?= esc($brand->formatPrice((float) $summary['coupon_discount'])) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Delivery Charge</span>
                                <span><?= $summary['shipping_fee'] > 0 ? esc($brand->formatPrice((float) $summary['shipping_fee'])) : 'Complimentary' ?></span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between fs-5 fw-bold">
                                <span>Final Amount</span>
                                <span><?= esc($brand->formatPrice((float) $summary['final_total'])) ?></span>
                            </div>
                        </div>

                        <button type="submit" id="placeOrderBtn" class="btn btn-tbs-primary w-100 py-3">
                            Confirm &amp; Place Order
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$('#savedAddressSelect').on('change', function () {
    if (!$(this).val()) return;
    const addr = JSON.parse($(this).val());
    $('#chkName').val(addr.recipient_name || '');
    $('#chkPhone').val(addr.phone || '');
    $('#chkAddress').val(addr.address_line || '');
    $('#chkCity').val(addr.city || '');
    $('#chkPostal').val(addr.postal_code || '');
});

$('#checkoutForm').on('submit', function () {
    const $btn = $('#placeOrderBtn');
    $btn.prop('disabled', true).text('Processing Order...');
});
</script>
<?= $this->endSection() ?>
