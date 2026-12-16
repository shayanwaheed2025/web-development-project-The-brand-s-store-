<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">&larr; Back to Orders</a>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/orders/' . (int) $order['id'] . '/xml') ?>" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-filetype-xml me-1"></i>Download XML
        </a>
        <a href="<?= base_url('admin/orders/' . (int) $order['id'] . '/invoice') ?>" target="_blank" class="btn btn-sm btn-dark">
            <i class="bi bi-printer me-1"></i>Printable Invoice
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 mb-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Ordered Items</h5>
            <div class="table-responsive">
                <table class="table align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Garment</th>
                            <th>Variant</th>
                            <th>Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $it): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($it['product_name']) ?></td>
                                <td><?= esc($it['size']) ?> / <?= esc($it['color_name']) ?></td>
                                <td><?= (int) $it['quantity'] ?></td>
                                <td class="text-end"><?= esc($brand->formatPrice((float) $it['unit_price'])) ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $it['line_total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end small">
                <div>Subtotal: <strong><?= esc($brand->formatPrice((float) $order['subtotal'])) ?></strong></div>
                <div>Discount: <strong>-<?= esc($brand->formatPrice((float) $order['discount_amount'])) ?></strong></div>
                <div>Shipping: <strong><?= esc($brand->formatPrice((float) $order['shipping_fee'])) ?></strong></div>
                <div class="fs-5 mt-1">Total: <strong><?= esc($brand->formatPrice((float) $order['total_amount'])) ?></strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-4 mb-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Update Order Status</h5>
            <form action="<?= base_url('admin/orders/' . (int) $order['id'] . '/status') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <select name="order_status" class="form-select">
                        <?php foreach (['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $st): ?>
                            <option value="<?= $st ?>" <?= $order['order_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-dark w-100">Update Status</button>
                <div class="small text-muted mt-2">
                    Setting status to <strong>Cancelled</strong> automatically restores variant inventory. Setting COD orders to <strong>Delivered</strong> settles payment as paid.
                </div>
            </form>
        </div>

        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Customer &amp; Delivery</h5>
            <p class="small mb-1 fw-semibold"><?= esc($order['customer_name']) ?></p>
            <p class="small mb-1 text-muted"><?= esc($order['customer_email']) ?></p>
            <p class="small mb-2 text-muted"><?= esc($order['customer_phone']) ?></p>
            <p class="small mb-0"><?= esc($order['shipping_address']) ?>, <?= esc($order['city']) ?> <?= esc($order['postal_code']) ?></p>
            <?php if (! empty($order['notes'])): ?>
                <div class="alert alert-light border mt-3 mb-0 small">Note: <?= esc($order['notes']) ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
