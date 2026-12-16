<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Create Category</h5>
            <form action="<?= base_url('admin/categories/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Category Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Knitwear">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="description" rows="2" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="form-control">
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="catFeat" checked>
                    <label class="form-check-label small" for="catFeat">Featured on Homepage</label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="catAct" checked>
                    <label class="form-check-label small" for="catAct">Active</label>
                </div>
                <button type="submit" class="btn btn-dark w-100">Add Category</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead class="table-light text-uppercase">
                        <tr>
                            <th class="ps-3">Category</th>
                            <th>Products</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="ps-3">
                                    <form action="<?= base_url('admin/categories/update/' . (int) $cat['id']) ?>" method="post" class="row g-2 align-items-center">
                                        <?= csrf_field() ?>
                                        <div class="col-sm-5">
                                            <input type="text" name="name" value="<?= esc($cat['name']) ?>" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="text" name="description" value="<?= esc($cat['description'] ?? '') ?>" class="form-control form-control-sm" placeholder="Description">
                                        </div>
                                        <div class="col-sm-3 d-flex gap-2 align-items-center">
                                            <input type="number" name="sort_order" value="<?= (int) $cat['sort_order'] ?>" class="form-control form-control-sm" style="width:65px;">
                                            <input type="hidden" name="is_featured" value="<?= (int) $cat['is_featured'] ?>">
                                            <input type="hidden" name="is_active" value="<?= (int) $cat['is_active'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-dark">Save</button>
                                        </div>
                                    </form>
                                </td>
                                <td><span class="badge bg-secondary"><?= (int) $cat['product_count'] ?></span></td>
                                <td><?= (int) $cat['sort_order'] ?></td>
                                <td><?= (int) $cat['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
                                <td class="text-end pe-3">
                                    <form action="<?= base_url('admin/categories/delete/' . (int) $cat['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete category?');">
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
    </div>
</div>
<?= $this->endSection() ?>
