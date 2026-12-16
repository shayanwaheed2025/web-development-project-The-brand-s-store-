<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container" style="max-width:860px;">
        <div class="bg-white border rounded p-4 p-md-5 text-center mb-4">
            <div class="text-success display-4 mb-3"><i class="bi bi-check-circle-fill"></i></div>
            <div class="tbs-section-kicker">Order Confirmed</div>
            <h1 class="tbs-section-title mb-2">Thank You, <?= esc($order['customer_name']) ?></h1>
            <p class="text-muted mb-3">
                Your order <strong>#<?= esc($order['order_number']) ?></strong> has been received and is currently
                <span class="badge bg-dark"><?= esc($order['order_status']) ?></span>.
            </p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= base_url('shop') ?>" class="btn btn-tbs-primary">Continue Shopping</a>
                <?php if ($customerLoggedIn): ?>
                    <a href="<?= base_url('account') ?>" class="btn btn-tbs-outline">Track in My Account</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white border rounded p-4">
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <h6 class="text-uppercase small fw-bold text-muted">Delivery Details</h6>
                    <p class="mb-1 fw-semibold"><?= esc($order['customer_name']) ?></p>
                    <p class="mb-1 small text-muted"><?= esc($order['shipping_address']) ?>, <?= esc($order['city']) ?> <?= esc($order['postal_code']) ?></p>
                    <p class="mb-0 small text-muted"><?= esc($order['customer_phone']) ?> &middot; <?= esc($order['customer_email']) ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h6 class="text-uppercase small fw-bold text-muted">Order Metadata</h6>
                    <p class="mb-1 small">Order Date: <strong><?= date('M d, Y h:i A', strtotime($order['created_at'])) ?></strong></p>
                    <p class="mb-1 small">Payment: <strong><?= strtoupper(esc($order['payment_method'])) ?> (<?= ucfirst(esc($order['payment_status'])) ?>)</strong></p>
                    <p class="mb-0 small">Order Number: <strong><?= esc($order['order_number']) ?></strong></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>Garment</th>
                            <th>Variant</th>
                            <th>Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                                <td class="small text-muted"><?= esc($item['size']) ?> / <?= esc($item['color_name']) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td class="text-end"><?= esc($brand->formatPrice((float) $item['unit_price'])) ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $item['line_total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-5 small d-grid gap-1">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Subtotal</span>
                        <span><?= esc($brand->formatPrice((float) $order['subtotal'])) ?></span>
                    </div>
                    <?php if ((float) $order['discount_amount'] > 0): ?>
                        <div class="d-flex justify-content-between text-success">
                            <span>Coupon Discount</span>
                            <span>-<?= esc($brand->formatPrice((float) $order['discount_amount'])) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Shipping</span>
                        <span><?= (float) $order['shipping_fee'] > 0 ? esc($brand->formatPrice((float) $order['shipping_fee'])) : 'Complimentary' ?></span>
                    </div>
                    <hr class="my-1">
                    <div class="d-flex justify-content-between fs-6 fw-bold">
                        <span>Total Amount</span>
                        <span><?= esc($brand->formatPrice((float) $order['total_amount'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
