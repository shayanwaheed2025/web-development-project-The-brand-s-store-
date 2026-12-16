<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url($brand->favicon) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex align-items-center min-vh-100">
<div class="container" style="max-width:440px;">
    <div class="card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5 text-dark">
            <div class="text-center mb-4">
                <img src="<?= base_url($brand->logoDark) ?>" alt="<?= esc($brand->name) ?>" class="mb-3" style="height:42px;width:auto;">
                <h1 class="h5 fw-bold mb-1">Administrator Console</h1>
                <p class="small text-muted mb-0">Authorized personnel sign in</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif; ?>

            <form action="<?= base_url('admin/login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Admin Email</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Sign In to Dashboard</button>
            </form>

            <div class="text-center mt-4 small">
                <a href="<?= base_url() ?>" class="text-muted text-decoration-underline">&larr; Return to Storefront</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
