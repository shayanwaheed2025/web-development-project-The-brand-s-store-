<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<!-- 8 Core KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Total Revenue</div>
            <div class="kpi-value"><?= esc($brand->formatPrice((float) $metrics['total_revenue'])) ?></div>
            <div class="small text-muted">Excludes cancelled orders</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Total Sales (Units)</div>
            <div class="kpi-value"><?= number_format((int) $metrics['total_sales_units']) ?></div>
            <div class="small text-muted">Garments sold</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Total Orders</div>
            <div class="kpi-value"><?= number_format((int) $metrics['total_orders']) ?></div>
            <div class="small text-muted"><?= (int) $metrics['valid_orders'] ?> active/completed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Total Customers</div>
            <div class="kpi-value"><?= number_format((int) $metrics['total_customers']) ?></div>
            <div class="small text-muted">Registered accounts</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Total Products</div>
            <div class="kpi-value"><?= number_format((int) $metrics['total_products']) ?></div>
            <div class="small text-muted">Active catalog styles</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Pending Orders</div>
            <div class="kpi-value text-warning"><?= number_format((int) $metrics['pending_orders']) ?></div>
            <div class="small text-muted">Awaiting confirmation</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Delivered Orders</div>
            <div class="kpi-value text-success"><?= number_format((int) $metrics['delivered_orders']) ?></div>
            <div class="small text-muted">Fulfilled deliveries</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="admin-card kpi-card p-3">
            <div class="small text-muted text-uppercase">Low-Stock Variants</div>
            <div class="kpi-value text-danger"><?= number_format((int) $metrics['low_stock_count']) ?></div>
            <div class="small text-muted">At or below threshold</div>
        </div>
    </div>
</div>

<!-- Weekly / Monthly / Yearly Progress Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="admin-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-uppercase text-muted">Weekly Progress (7 Days)</span>
                <span class="badge bg-dark"><?= (int) $progress['weekly']['orders'] ?> orders</span>
            </div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['weekly']['revenue'])) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-uppercase text-muted">Monthly Progress (30 Days)</span>
                <span class="badge bg-dark"><?= (int) $progress['monthly']['orders'] ?> orders</span>
            </div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['monthly']['revenue'])) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-uppercase text-muted">Yearly Progress (365 Days)</span>
                <span class="badge bg-dark"><?= (int) $progress['yearly']['orders'] ?> orders</span>
            </div>
            <div class="h4 fw-bold mb-0"><?= esc($brand->formatPrice((float) $progress['yearly']['revenue'])) ?></div>
        </div>
    </div>
</div>

<!-- Interactive Reporting Period & Charts -->
<div class="admin-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="mb-0 fw-bold">Sales &amp; Revenue Analytics</h5>
            <div class="small text-muted">Calculated directly from live MySQL order records</div>
        </div>
        <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn <?= $period === 'weekly' ? 'btn-dark' : 'btn-outline-dark' ?> js-period-btn" data-period="weekly">Weekly</button>
            <button type="button" class="btn <?= $period === 'monthly' ? 'btn-dark' : 'btn-outline-dark' ?> js-period-btn" data-period="monthly">Monthly</button>
            <button type="button" class="btn <?= $period === 'yearly' ? 'btn-dark' : 'btn-outline-dark' ?> js-period-btn" data-period="yearly">Yearly</button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <h6 class="small fw-bold text-uppercase text-muted">Revenue Trends</h6>
            <div style="height:260px;"><canvas id="revenueTrendChart"></canvas></div>
        </div>
        <div class="col-lg-6">
            <h6 class="small fw-bold text-uppercase text-muted">Number of Orders</h6>
            <div style="height:260px;"><canvas id="ordersTrendChart"></canvas></div>
        </div>
        <div class="col-lg-6">
            <h6 class="small fw-bold text-uppercase text-muted">Best-Selling Products (Units)</h6>
            <div style="height:260px;"><canvas id="bestSellersChart"></canvas></div>
        </div>
        <div class="col-lg-6">
            <h6 class="small fw-bold text-uppercase text-muted">Category Performance (Revenue)</h6>
            <div style="height:260px;"><canvas id="categorySalesChart"></canvas></div>
        </div>
    </div>
</div>

<!-- Low Stock Warnings & Recent Orders -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="h6 fw-bold text-uppercase mb-0 text-danger">Low-Stock Alerts</h5>
                <a href="<?= base_url('admin/inventory?filter=low') ?>" class="small text-decoration-underline">Manage Stock</a>
            </div>
            <?php if (empty($lowStockItems)): ?>
                <p class="small text-muted mb-0">All active variants are adequately stocked.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <thead><tr><th>Product / Variant</th><th>SKU</th><th class="text-end">Qty</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($lowStockItems, 0, 8) as $ls): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= esc($ls['product_name']) ?></div>
                                        <div class="text-muted"><?= esc($ls['size']) ?> / <?= esc($ls['color_name']) ?></div>
                                    </td>
                                    <td class="text-muted"><?= esc($ls['sku']) ?></td>
                                    <td class="text-end"><span class="badge bg-danger"><?= (int) $ls['stock_qty'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="admin-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="h6 fw-bold text-uppercase mb-0">Recent Orders</h5>
                <a href="<?= base_url('admin/orders') ?>" class="small text-decoration-underline">View All Orders</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead><tr><th>Order #</th><th>Customer</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentOrders as $ro): ?>
                            <tr>
                                <td><a href="<?= base_url('admin/orders/' . (int) $ro['id']) ?>" class="fw-semibold text-decoration-underline"><?= esc($ro['order_number']) ?></a></td>
                                <td><?= esc($ro['customer_name']) ?></td>
                                <td><span class="badge bg-dark"><?= esc($ro['order_status']) ?></span></td>
                                <td class="text-end fw-semibold"><?= esc($brand->formatPrice((float) $ro['total_amount'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.TBS_INITIAL_ANALYTICS = <?= json_encode([
    'timeSeries'    => $timeSeries,
    'bestSellers'   => $bestSellers,
    'categorySales' => $categorySales,
]) ?>;
</script>
<?= $this->endSection() ?>
