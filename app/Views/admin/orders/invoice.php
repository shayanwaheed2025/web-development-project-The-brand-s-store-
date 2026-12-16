<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice #<?= esc($order['order_number']) ?> — <?= esc($brand->name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-light py-4">
<div class="container bg-white border rounded p-5" style="max-width:840px;">
    <div class="d-flex justify-content-between align-items-start mb-4 pb-3 border-bottom">
        <div>
            <img src="<?= base_url($brand->logoDark) ?>" alt="<?= esc($brand->name) ?>" style="height:40px;width:auto;">
            <div class="small text-muted mt-2"><?= esc($brand->address) ?> &middot; <?= esc($brand->supportPhone) ?></div>
        </div>
        <div class="text-end">
            <h2 class="h4 fw-bold mb-1">INVOICE</h2>
            <div class="small">Order #: <strong><?= esc($order['order_number']) ?></strong></div>
            <div class="small">Date: <?= date('M d, Y', strtotime($order['created_at'])) ?></div>
        </div>
    </div>

    <div class="row mb-4 small">
        <div class="col-6">
            <div class="text-uppercase text-muted fw-bold mb-1">Bill / Ship To</div>
            <div class="fw-semibold"><?= esc($order['customer_name']) ?></div>
            <div><?= esc($order['shipping_address']) ?></div>
            <div><?= esc($order['city']) ?>, <?= esc($order['postal_code']) ?></div>
            <div><?= esc($order['customer_phone']) ?> &middot; <?= esc($order['customer_email']) ?></div>
        </div>
        <div class="col-6 text-end">
            <div class="text-uppercase text-muted fw-bold mb-1">Payment &amp; Status</div>
            <div>Method: <strong><?= strtoupper(esc($order['payment_method'])) ?></strong></div>
            <div>Payment Status: <strong><?= ucfirst(esc($order['payment_status'])) ?></strong></div>
            <div>Order Status: <strong><?= esc($order['order_status']) ?></strong></div>
        </div>
    </div>

    <table class="table table-bordered align-middle small mb-4">
        <thead class="table-light">
            <tr>
                <th>Item Description</th>
                <th>Size / Color</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $it): ?>
                <tr>
                    <td><?= esc($it['product_name']) ?></td>
                    <td><?= esc($it['size']) ?> / <?= esc($it['color_name']) ?></td>
                    <td class="text-center"><?= (int) $it['quantity'] ?></td>
                    <td class="text-end"><?= esc($brand->formatPrice((float) $it['unit_price'])) ?></td>
                    <td class="text-end"><?= esc($brand->formatPrice((float) $it['line_total'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row justify-content-end small">
        <div class="col-5">
            <div class="d-flex justify-content-between py-1"><span>Subtotal</span><span><?= esc($brand->formatPrice((float) $order['subtotal'])) ?></span></div>
            <div class="d-flex justify-content-between py-1"><span>Discount</span><span>-<?= esc($brand->formatPrice((float) $order['discount_amount'])) ?></span></div>
            <div class="d-flex justify-content-between py-1"><span>Shipping</span><span><?= esc($brand->formatPrice((float) $order['shipping_fee'])) ?></span></div>
            <div class="d-flex justify-content-between py-2 border-top fw-bold fs-6"><span>Total</span><span><?= esc($brand->formatPrice((float) $order['total_amount'])) ?></span></div>
        </div>
    </div>

    <div class="mt-4 text-center no-print">
        <button onclick="window.print()" class="btn btn-dark px-4">Print Invoice</button>
    </div>
</div>
</body>
</html>
