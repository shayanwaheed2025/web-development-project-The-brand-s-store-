<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container" style="max-width:860px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="tbs-section-kicker">Order Tracking</div>
                <h1 class="h3 mb-0">Order #<?= esc($order['order_number']) ?></h1>
            </div>
            <a href="<?= base_url('account') ?>" class="btn btn-sm btn-tbs-outline">Back to Account</a>
        </div>

        <!-- Visual Status Stepper -->
        <?php
        $stages = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered'];
        $currentIdx = array_search($order['order_status'], $stages, true);
        ?>
        <div class="bg-white border rounded p-4 mb-4">
            <?php if ($order['order_status'] === 'Cancelled'): ?>
                <div class="alert alert-danger mb-0"><i class="bi bi-x-circle-fill me-2"></i>This order was <strong>Cancelled</strong>.</div>
            <?php else: ?>
                <div class="row text-center g-2">
                    <?php foreach ($stages as $idx => $st): ?>
                        <?php $done = ($currentIdx !== false && $idx <= $currentIdx); ?>
                        <div class="col">
                            <div class="p-2 rounded border <?= $done ? 'bg-dark text-white border-dark' : 'bg-light text-muted' ?>">
                                <div class="small fw-semibold"><?= esc($st) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white border rounded p-4">
            <h5 class="mb-3">Ordered Apparel</h5>
            <div class="table-responsive">
                <table class="table align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Size / Color</th>
                            <th>Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($item['product_name']) ?></td>
                                <td><?= esc($item['size']) ?> / <?= esc($item['color_name']) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td class="text-end"><?= esc($brand->formatPrice((float) $item['unit_price'])) ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $item['line_total'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end small">
                <div>Subtotal: <strong><?= esc($brand->formatPrice((float) $order['subtotal'])) ?></strong></div>
                <div>Discount: <strong>-<?= esc($brand->formatPrice((float) $order['discount_amount'])) ?></strong></div>
                <div>Shipping: <strong><?= esc($brand->formatPrice((float) $order['shipping_fee'])) ?></strong></div>
                <div class="fs-6 mt-1">Total: <strong><?= esc($brand->formatPrice((float) $order['total_amount'])) ?></strong></div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
