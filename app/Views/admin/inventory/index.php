<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex gap-2 mb-4">
    <a href="<?= base_url('admin/inventory?filter=all') ?>" class="btn btn-sm <?= $filter === 'all' ? 'btn-dark' : 'btn-outline-dark' ?>">All Variants</a>
    <a href="<?= base_url('admin/inventory?filter=low') ?>" class="btn btn-sm <?= $filter === 'low' ? 'btn-warning' : 'btn-outline-warning text-dark' ?>">Low Stock Warnings</a>
    <a href="<?= base_url('admin/inventory?filter=out') ?>" class="btn btn-sm <?= $filter === 'out' ? 'btn-danger' : 'btn-outline-danger' ?>">Out of Stock</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead class="table-light text-uppercase">
                        <tr>
                            <th class="ps-3">Product / Variant</th>
                            <th>SKU</th>
                            <th>Stock</th>
                            <th>Threshold</th>
                            <th class="pe-3">Adjust Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($variants as $v): ?>
                            <?php $isLow = (int) $v['stock_qty'] <= (int) $v['low_stock_threshold']; ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold"><?= esc($v['product_name']) ?></div>
                                    <div class="text-muted"><?= esc($v['size']) ?> / <?= esc($v['color_name']) ?></div>
                                </td>
                                <td class="text-muted"><?= esc($v['sku']) ?></td>
                                <td>
                                    <span class="badge bg-<?= (int) $v['stock_qty'] === 0 ? 'danger' : ($isLow ? 'warning text-dark' : 'success') ?>">
                                        <?= (int) $v['stock_qty'] ?>
                                    </span>
                                </td>
                                <td><?= (int) $v['low_stock_threshold'] ?></td>
                                <td class="pe-3">
                                    <form action="<?= base_url('admin/inventory/adjust/' . (int) $v['id']) ?>" method="post" class="d-flex gap-1">
                                        <?= csrf_field() ?>
                                        <input type="number" name="stock_qty" value="<?= (int) $v['stock_qty'] ?>" min="0" class="form-control form-control-sm" style="width:70px;">
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Reason" style="width:120px;">
                                        <button type="submit" class="btn btn-sm btn-dark">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-3">
            <h5 class="h6 fw-bold text-uppercase mb-3">Recent Stock Movements</h5>
            <div class="list-group list-group-flush small">
                <?php foreach ($movements as $m): ?>
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($m['product_name']) ?></strong>
                            <span class="fw-bold <?= (int) $m['change_qty'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= (int) $m['change_qty'] >= 0 ? '+' : '' ?><?= (int) $m['change_qty'] ?>
                            </span>
                        </div>
                        <div class="text-muted"><?= esc($m['size']) ?> / <?= esc($m['color_name']) ?> &middot; <?= esc($m['reason']) ?></div>
                        <div class="text-muted" style="font-size:0.75rem;"><?= esc($m['notes']) ?> &middot; <?= date('M d, H:i', strtotime($m['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
