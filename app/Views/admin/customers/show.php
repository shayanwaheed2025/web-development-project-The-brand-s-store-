<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/customers') ?>" class="btn btn-sm btn-outline-secondary">&larr; Back to Customers</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-4 mb-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Customer Account</h5>
            <div class="fw-bold fs-5"><?= esc($customer['full_name']) ?></div>
            <div class="small text-muted mb-2"><?= esc($customer['email']) ?> &middot; <?= esc($customer['phone'] ?? 'No phone') ?></div>
            <div class="mb-3">
                <?= (int) $customer['is_active'] ? '<span class="badge bg-success">Active Account</span>' : '<span class="badge bg-danger">Suspended</span>' ?>
            </div>
            <form action="<?= base_url('admin/customers/' . (int) $customer['id'] . '/toggle') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-dark w-100">
                    <?= (int) $customer['is_active'] ? 'Suspend Customer Account' : 'Reactivate Customer Account' ?>
                </button>
            </form>
        </div>

        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Saved Addresses</h5>
            <?php if (empty($addresses)): ?>
                <p class="small text-muted mb-0">No saved delivery addresses.</p>
            <?php else: ?>
                <?php foreach ($addresses as $addr): ?>
                    <div class="border rounded p-2 mb-2 small">
                        <strong><?= esc($addr['label']) ?></strong> — <?= esc($addr['recipient_name']) ?><br>
                        <span class="text-muted"><?= esc($addr['address_line']) ?>, <?= esc($addr['city']) ?> <?= esc($addr['postal_code']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Order History (<?= count($orders) ?>)</h5>
            <?php if (empty($orders)): ?>
                <p class="small text-muted mb-0">No orders placed yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead class="table-light">
                            <tr><th>Order #</th><th>Date</th><th>Status</th><th class="text-end">Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($o['order_number']) ?></td>
                                    <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                                    <td><span class="badge bg-dark"><?= esc($o['order_status']) ?></span></td>
                                    <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $o['total_amount'])) ?></td>
                                    <td class="text-end"><a href="<?= base_url('admin/orders/' . (int) $o['id']) ?>" class="btn btn-sm btn-outline-dark">Open</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
