<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="mb-4 pb-3 border-bottom">
            <div class="tbs-section-kicker">Client Resolution Center</div>
            <h1 class="tbs-section-title mb-0">Complaints &amp; Order Support</h1>
        </div>

        <div class="row g-4">
            <!-- Submit Complaint Form -->
            <div class="col-lg-6">
                <div class="bg-white border rounded p-4">
                    <h4 class="h5 mb-3">Submit a Complaint</h4>
                    <form action="<?= base_url('complaints') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Complaint Category *</label>
                                <select name="category" class="form-select" required>
                                    <option value="Sizing/Fit">Sizing / Fit Exchange</option>
                                    <option value="Damaged Item">Damaged or Defective Item</option>
                                    <option value="Wrong Item">Wrong Item Received</option>
                                    <option value="Late Delivery">Late Delivery</option>
                                    <option value="Payment/Refund">Payment / Refund Inquiry</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Order Number (If Applicable)</label>
                                <input type="text" name="order_number" value="<?= esc(old('order_number')) ?>" class="form-control" placeholder="e.g. TBS-20261216-...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" name="contact_name" value="<?= esc(old('contact_name') ?: $customerName) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number *</label>
                                <input type="text" name="contact_phone" value="<?= esc(old('contact_phone')) ?>" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Email Address *</label>
                                <input type="email" name="contact_email" value="<?= esc(old('contact_email') ?: (session()->get('customer_email') ?? '')) ?>" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Describe Your Issue *</label>
                                <textarea name="description" rows="4" class="form-control" required minlength="10" placeholder="Please share order details and how we can resolve this for you..."><?= esc(old('description')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-tbs-primary w-100">Submit Complaint Ticket</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Track Complaint Status -->
            <div class="col-lg-6">
                <div class="bg-white border rounded p-4 mb-4">
                    <h4 class="h5 mb-3">Track Complaint Status</h4>
                    <form action="<?= base_url('complaints') ?>" method="get" class="row g-2 mb-3">
                        <div class="col-md-5">
                            <input type="text" name="ticket" value="<?= esc($lookupTicket) ?>" class="form-control form-control-sm" placeholder="Ticket # (e.g. CMP-2026-1001)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="email" name="email" value="<?= esc($lookupEmail) ?>" class="form-control form-control-sm" placeholder="Your Email" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sm btn-dark w-100">Track</button>
                        </div>
                    </form>

                    <?php if ($lookupTicket !== '' && ! $trackedComplaint): ?>
                        <div class="alert alert-warning small mb-0">No complaint found matching that ticket number and email.</div>
                    <?php elseif ($trackedComplaint): ?>
                        <div class="border rounded p-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong><?= esc($trackedComplaint['ticket_number']) ?></strong>
                                <span class="badge bg-dark"><?= esc($trackedComplaint['status']) ?></span>
                            </div>
                            <div class="small text-muted mb-2">
                                Category: <?= esc($trackedComplaint['category']) ?>
                                <?php if ($trackedComplaint['order_number']): ?>
                                    &middot; Order: <?= esc($trackedComplaint['order_number']) ?>
                                <?php endif; ?>
                            </div>
                            <p class="small mb-3"><?= nl2br(esc($trackedComplaint['description'])) ?></p>

                            <?php if (! empty($responses)): ?>
                                <h6 class="small fw-bold text-uppercase">Concierge Responses</h6>
                                <div class="d-grid gap-2">
                                    <?php foreach ($responses as $resp): ?>
                                        <div class="bg-white border rounded p-2 small">
                                            <div class="fw-semibold text-dark"><?= esc($resp['admin_name'] ?? 'Support Team') ?> <span class="text-muted fw-normal">(<?= date('M d, Y H:i', strtotime($resp['created_at'])) ?>)</span></div>
                                            <div><?= nl2br(esc($resp['message'])) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="small text-muted">Awaiting specialist response.</div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (! empty($myComplaints)): ?>
                    <div class="bg-white border rounded p-4">
                        <h5 class="h6 text-uppercase fw-bold mb-3">Your Submitted Tickets</h5>
                        <div class="list-group list-group-flush small">
                            <?php foreach ($myComplaints as $mc): ?>
                                <a href="<?= base_url('complaints?ticket=' . urlencode($mc['ticket_number']) . '&email=' . urlencode($mc['contact_email'])) ?>"
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                    <span><strong><?= esc($mc['ticket_number']) ?></strong> — <?= esc($mc['category']) ?></span>
                                    <span class="badge bg-secondary"><?= esc($mc['status']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
