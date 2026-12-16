<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex gap-2 mb-4">
    <a href="<?= base_url('admin/reviews') ?>" class="btn btn-sm <?= $filterStatus === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All</a>
    <a href="<?= base_url('admin/reviews?status=pending') ?>" class="btn btn-sm <?= $filterStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning text-dark' ?>">Pending</a>
    <a href="<?= base_url('admin/reviews?status=approved') ?>" class="btn btn-sm <?= $filterStatus === 'approved' ? 'btn-success' : 'btn-outline-success' ?>">Approved</a>
    <a href="<?= base_url('admin/reviews?status=rejected') ?>" class="btn btn-sm <?= $filterStatus === 'rejected' ? 'btn-danger' : 'btn-outline-danger' ?>">Rejected</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light text-uppercase">
                <tr>
                    <th class="ps-3">Product &amp; Customer</th>
                    <th>Rating &amp; Review</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Moderation</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reviews as $r): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold"><?= esc($r['product_name']) ?></div>
                            <div class="text-muted"><?= esc($r['customer_name']) ?> (<?= esc($r['customer_email']) ?>)</div>
                        </td>
                        <td style="max-width:380px;">
                            <div class="text-warning mb-1"><?= str_repeat('★', (int) $r['rating']) ?></div>
                            <div class="fw-semibold"><?= esc($r['title']) ?></div>
                            <div class="text-muted"><?= esc($r['comment']) ?></div>
                        </td>
                        <td><span class="badge bg-<?= $r['status'] === 'approved' ? 'success' : ($r['status'] === 'rejected' ? 'danger' : 'warning text-dark') ?>"><?= esc(ucfirst($r['status'])) ?></span></td>
                        <td class="text-end pe-3">
                            <form action="<?= base_url('admin/reviews/' . (int) $r['id'] . '/status') ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-sm btn-outline-success">Approve</button>
                            </form>
                            <form action="<?= base_url('admin/reviews/' . (int) $r['id'] . '/status') ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-sm btn-outline-warning text-dark">Reject</button>
                            </form>
                            <form action="<?= base_url('admin/reviews/' . (int) $r['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete review?');">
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
