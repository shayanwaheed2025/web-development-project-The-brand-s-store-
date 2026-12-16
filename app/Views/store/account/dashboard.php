<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom gap-2">
            <div>
                <div class="tbs-section-kicker">Client Account</div>
                <h1 class="tbs-section-title mb-0">Welcome, <?= esc($customer['full_name']) ?></h1>
            </div>
            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                </button>
            </form>
        </div>

        <div class="row g-4">
            <!-- Previous Orders & Tracking -->
            <div class="col-lg-8">
                <div class="bg-white border rounded p-4 mb-4">
                    <h4 class="h5 mb-3">Order History &amp; Tracking</h4>
                    <?php if (empty($orders)): ?>
                        <p class="text-muted small mb-0">You have not placed any orders yet. <a href="<?= base_url('shop') ?>" class="text-decoration-underline">Start shopping</a>.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle small mb-0">
                                <thead class="table-light text-uppercase">
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= esc($o['order_number']) ?></td>
                                            <td><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                                            <td>
                                                <?php
                                                $badge = match ($o['order_status']) {
                                                    'Delivered' => 'success',
                                                    'Cancelled' => 'danger',
                                                    'Shipped'   => 'info',
                                                    'Processing', 'Confirmed' => 'primary',
                                                    default     => 'warning text-dark',
                                                };
                                                ?>
                                                <span class="badge bg-<?= $badge ?>"><?= esc($o['order_status']) ?></span>
                                            </td>
                                            <td class="fw-semibold"><?= esc($brand->formatPrice((float) $o['total_amount'])) ?></td>
                                            <td class="text-end">
                                                <a href="<?= base_url('account/orders/' . esc($o['order_number'])) ?>" class="btn btn-sm btn-outline-dark">View / Track</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Saved Delivery Addresses -->
                <div class="bg-white border rounded p-4 mb-4" id="addresses">
                    <h4 class="h5 mb-3">Saved Delivery Addresses</h4>
                    <div class="row g-3 mb-4">
                        <?php foreach ($addresses as $addr): ?>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100 position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-dark"><?= esc($addr['label']) ?></span>
                                        <form action="<?= base_url('account/addresses/delete/' . (int) $addr['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    <div class="fw-semibold small"><?= esc($addr['recipient_name']) ?></div>
                                    <div class="small text-muted"><?= esc($addr['address_line']) ?>, <?= esc($addr['city']) ?> <?= esc($addr['postal_code']) ?></div>
                                    <div class="small text-muted"><?= esc($addr['phone']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <h6 class="small fw-bold text-uppercase mb-2">Add New Address</h6>
                    <form action="<?= base_url('account/addresses') ?>" method="post" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-md-4"><input type="text" name="label" class="form-control form-control-sm" placeholder="Label (e.g. Home)" required></div>
                        <div class="col-md-4"><input type="text" name="recipient_name" class="form-control form-control-sm" placeholder="Recipient Name" required></div>
                        <div class="col-md-4"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone" required></div>
                        <div class="col-md-6"><input type="text" name="address_line" class="form-control form-control-sm" placeholder="Street & Apartment" required></div>
                        <div class="col-md-3"><input type="text" name="city" class="form-control form-control-sm" placeholder="City" required></div>
                        <div class="col-md-3"><input type="text" name="postal_code" class="form-control form-control-sm" placeholder="Postal Code" required></div>
                        <div class="col-12 d-flex justify-content-between align-items-center mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="addrDefault">
                                <label class="form-check-label small" for="addrDefault">Set as default address</label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-tbs-primary">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Profile & Password Settings -->
            <div class="col-lg-4">
                <div class="bg-white border rounded p-4 mb-4">
                    <h4 class="h5 mb-3">Profile Details</h4>
                    <form action="<?= base_url('account/profile') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <input type="text" name="full_name" value="<?= esc($customer['full_name']) ?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" value="<?= esc($customer['email']) ?>" class="form-control form-control-sm" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" value="<?= esc($customer['phone'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <button type="submit" class="btn btn-sm btn-tbs-primary w-100">Update Profile</button>
                    </form>
                </div>

                <div class="bg-white border rounded p-4 mb-4">
                    <h4 class="h5 mb-3">Change Password</h4>
                    <form action="<?= base_url('account/password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">New Password (min 8 chars)</label>
                            <input type="password" name="new_password" class="form-control form-control-sm" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control form-control-sm" required minlength="8">
                        </div>
                        <button type="submit" class="btn btn-sm btn-tbs-outline w-100">Change Password</button>
                    </form>
                </div>

                <div class="bg-white border rounded p-4">
                    <h4 class="h6 text-uppercase fw-bold mb-2">Support Tickets</h4>
                    <?php if (empty($complaints)): ?>
                        <p class="small text-muted mb-2">No support complaints submitted.</p>
                    <?php else: ?>
                        <ul class="list-unstyled small mb-2 d-grid gap-2">
                            <?php foreach ($complaints as $c): ?>
                                <li class="border-bottom pb-2">
                                    <a href="<?= base_url('complaints?ticket=' . urlencode($c['ticket_number']) . '&email=' . urlencode($c['contact_email'])) ?>" class="fw-semibold text-decoration-underline">
                                        <?= esc($c['ticket_number']) ?>
                                    </a>
                                    <span class="badge bg-secondary ms-1"><?= esc($c['status']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <a href="<?= base_url('complaints') ?>" class="btn btn-sm btn-outline-dark w-100">Submit / Track Complaint</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
