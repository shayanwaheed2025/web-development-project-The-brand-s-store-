<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex gap-2 mb-4">
    <a href="<?= base_url('admin/complaints') ?>" class="btn btn-sm <?= $filterStatus === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All Tickets</a>
    <?php foreach (['Open', 'In Progress', 'Resolved', 'Closed'] as $st): ?>
        <a href="<?= base_url('admin/complaints?status=' . urlencode($st)) ?>" class="btn btn-sm <?= $filterStatus === $st ? 'btn-dark' : 'btn-outline-dark' ?>"><?= $st ?></a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <?php foreach ($complaints as $c): ?>
            <div class="admin-card p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong><?= esc($c['ticket_number']) ?></strong> &middot;
                        <span class="badge bg-secondary"><?= esc($c['category']) ?></span>
                        <?php if ($c['order_number']): ?>
                            <span class="small text-muted ms-1">Order: <?= esc($c['order_number']) ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="badge bg-<?= $c['status'] === 'Resolved' ? 'success' : ($c['status'] === 'Open' ? 'danger' : 'warning text-dark') ?>">
                        <?= esc($c['status']) ?>
                    </span>
                </div>
                <div class="small text-muted mb-2">
                    From: <strong><?= esc($c['contact_name']) ?></strong> (<?= esc($c['contact_email']) ?> &middot; <?= esc($c['contact_phone']) ?>)
                </div>
                <p class="small bg-light p-3 rounded mb-3"><?= nl2br(esc($c['description'])) ?></p>

                <?php if (! empty($c['responses'])): ?>
                    <div class="mb-3 d-grid gap-2">
                        <?php foreach ($c['responses'] as $r): ?>
                            <div class="border rounded p-2 small">
                                <strong><?= esc($r['admin_name'] ?? 'Admin') ?>:</strong> <?= nl2br(esc($r['message'])) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/complaints/' . (int) $c['id'] . '/respond') ?>" method="post" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <div class="col-md-7">
                        <input type="text" name="message" class="form-control form-control-sm" placeholder="Write response to customer...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <?php foreach (['Open', 'In Progress', 'Resolved', 'Closed'] as $st): ?>
                                <option value="<?= $st ?>" <?= $c['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-dark w-100">Update</button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Contact Us Inquiries</h5>
            <?php if (empty($messages)): ?>
                <p class="small text-muted mb-0">No contact inquiries yet.</p>
            <?php else: ?>
                <div class="list-group list-group-flush small">
                    <?php foreach ($messages as $m): ?>
                        <div class="list-group-item px-0">
                            <div class="fw-semibold"><?= esc($m['subject']) ?></div>
                            <div class="text-muted"><?= esc($m['name']) ?> (<?= esc($m['email']) ?>)</div>
                            <div class="mt-1"><?= esc($m['message']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
