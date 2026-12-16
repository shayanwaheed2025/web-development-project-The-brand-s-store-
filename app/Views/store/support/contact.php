<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="tbs-section-kicker">Client Concierge</div>
            <h1 class="tbs-section-title">Contact Us</h1>
            <p class="text-muted">Questions about sizing, styling, or an existing order? Reach our atelier directly.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="bg-white border rounded p-4 h-100">
                    <h4 class="h5 mb-3">Flagship &amp; Support</h4>
                    <ul class="list-unstyled d-grid gap-3 small text-muted">
                        <li><strong class="text-dark d-block">Atelier Address</strong><?= esc($brand->address) ?></li>
                        <li><strong class="text-dark d-block">Concierge Email</strong><?= esc($brand->email) ?></li>
                        <li><strong class="text-dark d-block">Telephone</strong><?= esc($brand->supportPhone) ?></li>
                        <li><strong class="text-dark d-block">Hours</strong><?= esc($brand->hours) ?></li>
                    </ul>
                    <hr>
                    <p class="small text-muted mb-2">Have an issue with an order, sizing exchange, or delivery?</p>
                    <a href="<?= base_url('complaints') ?>" class="btn btn-sm btn-tbs-outline">Open Complaints Portal</a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bg-white border rounded p-4">
                    <h4 class="h5 mb-3">Send a Message</h4>
                    <form action="<?= base_url('contact') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Your Name *</label>
                                <input type="text" name="name" value="<?= esc(old('name')) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email Address *</label>
                                <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Subject *</label>
                                <input type="text" name="subject" value="<?= esc(old('subject')) ?>" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Message *</label>
                                <textarea name="message" rows="5" class="form-control" required minlength="10"><?= esc(old('message')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-tbs-primary">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
