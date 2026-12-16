<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="admin-card p-3 mb-4">
    <form action="<?= base_url('admin/reports') ?>" method="get" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Period</label>
            <select name="period" class="form-select form-select-sm">
                <option value="weekly" <?= $period === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                <option value="monthly" <?= $period === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                <option value="yearly" <?= $period === 'yearly' ? 'selected' : '' ?>>Yearly</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">From Date</label>
            <input type="date" name="start_date" value="<?= esc($startDate ?? '') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">To Date</label>
            <input type="date" name="end_date" value="<?= esc($endDate ?? '') ?>" class="form-control form-control-sm">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark">Run Report</button>
            <a href="<?= base_url('admin/reports') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
        <div class="col-md-3 text-md-end d-flex gap-2 justify-content-md-end">
            <a href="<?= base_url('admin/reports/export-csv?start_date=' . urlencode($startDate ?? '') . '&end_date=' . urlencode($endDate ?? '')) ?>" class="btn btn-sm btn-outline-success">
                <i class="bi bi-filetype-csv me-1"></i>Export CSV
            </a>
            <a href="<?= base_url('admin/reports/export-xml?period=' . urlencode($period) . '&start_date=' . urlencode($startDate ?? '') . '&end_date=' . urlencode($endDate ?? '')) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-filetype-xml me-1"></i>Export XML
            </a>
        </div>
    </form>
</div>

<div class="alert alert-light border small mb-4">
    <i class="bi bi-info-circle me-1"></i>
    <strong>Accounting Note:</strong> Figures below report <strong>Gross Sales</strong> (item subtotals before discounts/shipping) and <strong>Total Revenue</strong> (final order totals excluding cancelled orders). Net profit is intentionally omitted because product unit costs and operating expenses are not recorded.
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="admin-card p-3">
            <div class="small text-muted text-uppercase">Weekly Revenue (7d)</div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['weekly']['revenue'])) ?></div>
            <div class="small text-muted"><?= (int) $progress['weekly']['orders'] ?> orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-3">
            <div class="small text-muted text-uppercase">Monthly Revenue (30d)</div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['monthly']['revenue'])) ?></div>
            <div class="small text-muted"><?= (int) $progress['monthly']['orders'] ?> orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-3">
            <div class="small text-muted text-uppercase">Yearly Revenue (365d)</div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['yearly']['revenue'])) ?></div>
            <div class="small text-muted"><?= (int) $progress['yearly']['orders'] ?> orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admin-card p-3">
            <div class="small text-muted text-uppercase">All-Time Total Revenue</div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $metrics['total_revenue'])) ?></div>
            <div class="small text-muted">Gross Sales: <?= esc($brand->formatPrice((float) $metrics['total_gross_sales'])) ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h5 class="h6 fw-bold text-uppercase mb-3">Best-Selling Products Report</h5>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <thead class="table-light"><tr><th>Product</th><th class="text-end">Units Sold</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        <?php foreach ($bestSellers as $bs): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($bs['product_name']) ?></td>
                                <td class="text-end"><?= (int) $bs['units_sold'] ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $bs['revenue'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h5 class="h6 fw-bold text-uppercase mb-3">Category-Wise Sales Report</h5>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <thead class="table-light"><tr><th>Category</th><th class="text-end">Units Sold</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        <?php foreach ($categorySales as $cs): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($cs['category_name']) ?></td>
                                <td class="text-end"><?= (int) $cs['units_sold'] ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $cs['revenue'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h5 class="h6 fw-bold text-uppercase mb-3">Period Breakdown (<?= ucfirst(esc($period)) ?>)</h5>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <thead class="table-light"><tr><th>Period</th><th class="text-end">Orders</th><th class="text-end">Gross Sales</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        <?php foreach ($timeSeries as $ts): ?>
                            <tr>
                                <td><?= esc($ts['label']) ?></td>
                                <td class="text-end"><?= (int) $ts['order_count'] ?></td>
                                <td class="text-end"><?= esc($brand->formatPrice((float) $ts['gross_sales'])) ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $ts['revenue'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="admin-card p-4 h-100">
            <h5 class="h6 fw-bold text-uppercase mb-3">Customer Purchase Report</h5>
            <div class="table-responsive">
                <table class="table table-sm small mb-0">
                    <thead class="table-light"><tr><th>Customer</th><th class="text-end">Orders</th><th class="text-end">Total Spent</th></tr></thead>
                    <tbody>
                        <?php foreach ($customerSales as $cu): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= esc($cu['customer_name']) ?></div>
                                    <div class="text-muted"><?= esc($cu['customer_email']) ?></div>
                                </td>
                                <td class="text-end"><?= (int) $cu['orders_count'] ?></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $cu['total_spent'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
