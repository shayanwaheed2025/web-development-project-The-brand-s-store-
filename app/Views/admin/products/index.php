<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <form action="<?= base_url('admin/products') ?>" method="get" class="d-flex gap-2">
        <input type="text" name="q" value="<?= esc($searchQ) ?>" class="form-control form-control-sm" placeholder="Search name, SKU, category..." style="width:260px;">
        <button type="submit" class="btn btn-sm btn-outline-dark">Search</button>
    </form>
    <a href="<?= base_url('admin/products/create') ?>" class="btn btn-sm btn-dark">
        <i class="bi bi-plus-lg me-1"></i>Add New Product
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light text-uppercase">
                <tr>
                    <th class="ps-3">Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Flags</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="ps-3 py-2">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= base_url($imgMap[$p['id']] ?? 'assets/images/logo.svg') ?>" alt=""
                                     class="rounded border" style="width:44px;height:56px;object-fit:cover;">
                                <div>
                                    <div class="fw-semibold"><?= esc($p['name']) ?></div>
                                    <div class="text-muted"><?= esc($p['sku_prefix']) ?> &middot; <?= (int) $p['variant_count'] ?> variants</div>
                                </div>
                            </div>
                        </td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td>
                            <?php if ($p['discount_price'] !== null && (float) $p['discount_price'] < (float) $p['base_price']): ?>
                                <span class="fw-bold text-danger"><?= esc($brand->formatPrice((float) $p['discount_price'])) ?></span>
                                <span class="text-muted text-decoration-line-through d-block"><?= esc($brand->formatPrice((float) $p['base_price'])) ?></span>
                            <?php else: ?>
                                <span class="fw-bold"><?= esc($brand->formatPrice((float) $p['base_price'])) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= (int) $p['total_stock'] <= 5 ? 'danger' : 'success' ?>">
                                <?= (int) $p['total_stock'] ?> units
                            </span>
                        </td>
                        <td>
                            <?php if ((int) $p['is_active']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                            <?php if ((int) $p['is_featured']): ?>
                                <span class="badge bg-warning text-dark">Featured</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <a href="<?= base_url('admin/products/edit/' . (int) $p['id']) ?>" class="btn btn-sm btn-outline-dark me-1">Edit</a>
                            <form action="<?= base_url('admin/products/delete/' . (int) $p['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this product permanently?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
