<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container" style="max-width:480px;">
        <div class="bg-white border rounded p-4 p-md-5 shadow-sm">
            <div class="text-center mb-4">
                <div class="tbs-section-kicker">Client Access</div>
                <h1 class="h2 mb-1">Sign In</h1>
                <p class="small text-muted">Access your orders, saved addresses, and verified reviews.</p>
            </div>

            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-tbs-primary w-100 mb-3">Sign In</button>
            </form>

            <div class="text-center small text-muted">
                New to <?= esc($brand->name) ?>? <a href="<?= base_url('register') ?>" class="fw-semibold text-dark text-decoration-underline">Create an Account</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
