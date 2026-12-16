<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <form action="<?= base_url('admin/customers') ?>" method="get" class="d-flex gap-2">
        <input type="text" name="q" value="<?= esc($searchQ) ?>" class="form-control form-control-sm" placeholder="Search name, email, phone..." style="width:260px;">
        <button type="submit" class="btn btn-sm btn-outline-dark">Search</button>
    </form>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light text-uppercase">
                <tr>
                    <th class="ps-3">Customer</th>
                    <th>Phone</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold"><?= esc($c['full_name']) ?></div>
                            <div class="text-muted"><?= esc($c['email']) ?></div>
                        </td>
                        <td><?= esc($c['phone'] ?? '—') ?></td>
                        <td><?= (int) $c['orders_count'] ?></td>
                        <td class="fw-semibold"><?= esc($brand->formatPrice((float) $c['total_spent'])) ?></td>
                        <td>
                            <?= (int) $c['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Suspended</span>' ?>
                        </td>
                        <td class="text-end pe-3">
                            <a href="<?= base_url('admin/customers/' . (int) $c['id']) ?>" class="btn btn-sm btn-outline-dark">Details</a>
                            <form action="<?= base_url('admin/customers/' . (int) $c['id'] . '/toggle') ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-<?= (int) $c['is_active'] ? 'warning' : 'success' ?>">
                                    <?= (int) $c['is_active'] ? 'Suspend' : 'Activate' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
