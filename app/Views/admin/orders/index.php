<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="admin-card p-3 mb-4">
    <form action="<?= base_url('admin/orders') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Search Order / Customer</label>
            <input type="text" name="q" value="<?= esc($filters['q']) ?>" class="form-control form-control-sm" placeholder="Order #, name, email, phone">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach (['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $st): ?>
                    <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">From Date</label>
            <input type="date" name="start_date" value="<?= esc($filters['startDate']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">To Date</label>
            <input type="date" name="end_date" value="<?= esc($filters['endDate']) ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-dark flex-grow-1">Filter</button>
            <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light text-uppercase">
                <tr>
                    <th class="ps-3">Order #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="ps-3 fw-semibold"><?= esc($o['order_number']) ?></td>
                        <td><?= date('M d, Y H:i', strtotime($o['created_at'])) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($o['customer_name']) ?></div>
                            <div class="text-muted"><?= esc($o['customer_email']) ?></div>
                        </td>
                        <td><?= strtoupper(esc($o['payment_method'])) ?> (<?= esc($o['payment_status']) ?>)</td>
                        <td><span class="badge bg-dark"><?= esc($o['order_status']) ?></span></td>
                        <td class="fw-bold"><?= esc($brand->formatPrice((float) $o['total_amount'])) ?></td>
                        <td class="text-end pe-3">
                            <a href="<?= base_url('admin/orders/' . (int) $o['id']) ?>" class="btn btn-sm btn-outline-dark">Manage</a>
                            <a href="<?= base_url('admin/orders/' . (int) $o['id'] . '/invoice') ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Printable Invoice"><i class="bi bi-printer"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
