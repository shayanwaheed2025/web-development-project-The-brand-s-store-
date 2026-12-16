<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="base-url" content="<?= esc(base_url()) ?>">
    <meta name="currency-symbol" content="<?= esc($brand->currencySymbol) ?>">
    <title><?= esc($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url($brand->favicon) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/store.css') ?>" rel="stylesheet">
    <style>
        :root {
            --tbs-primary: <?= esc($brand->colors['primary']) ?>;
            --tbs-secondary: <?= esc($brand->colors['secondary']) ?>;
            --tbs-accent: <?= esc($brand->colors['accent']) ?>;
            --tbs-accent-hover: <?= esc($brand->colors['accent_hover']) ?>;
            --tbs-surface: <?= esc($brand->colors['surface']) ?>;
            --tbs-surface-alt: <?= esc($brand->colors['surface_alt']) ?>;
            --tbs-border: <?= esc($brand->colors['border']) ?>;
            --tbs-muted: <?= esc($brand->colors['muted']) ?>;
        }
    </style>
</head>
<body>
    <?= view('partials/navbar', get_defined_vars()) ?>

    <main>
        <?= view('partials/flash_alerts') ?>
        <?= $this->renderSection('content') ?>
    </main>

    <?= view('partials/footer', get_defined_vars()) ?>

    <div id="tbsToastContainer" class="toast-container"></div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/store.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
