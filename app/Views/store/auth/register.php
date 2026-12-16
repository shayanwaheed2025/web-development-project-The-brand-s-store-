<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container" style="max-width:520px;">
        <div class="bg-white border rounded p-4 p-md-5 shadow-sm">
            <div class="text-center mb-4">
                <div class="tbs-section-kicker">Join The Atelier</div>
                <h1 class="h2 mb-1">Create Account</h1>
                <p class="small text-muted">Register to track orders, save addresses, and review purchases.</p>
            </div>

            <form action="<?= base_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Full Name *</label>
                    <input type="text" name="full_name" value="<?= esc(old('full_name')) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Address *</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Phone Number</label>
                    <input type="text" name="phone" value="<?= esc(old('phone')) ?>" class="form-control" placeholder="+1 ...">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password (min. 8 characters) *</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Confirm Password *</label>
                    <input type="password" name="password_confirm" class="form-control" required minlength="8">
                </div>
                <button type="submit" class="btn btn-tbs-primary w-100 mb-3">Create Account</button>
            </form>

            <div class="text-center small text-muted">
                Already have an account? <a href="<?= base_url('login') ?>" class="fw-semibold text-dark text-decoration-underline">Sign In</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
