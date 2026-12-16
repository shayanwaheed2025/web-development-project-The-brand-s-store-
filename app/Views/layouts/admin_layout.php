<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="base-url" content="<?= esc(base_url()) ?>">
    <title><?= esc($pageTitle) ?> — <?= esc($brand->name) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url($brand->favicon) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar no-print" id="adminSidebar">
        <div class="p-3 border-bottom border-secondary border-opacity-25">
            <a href="<?= base_url('admin') ?>" class="d-block">
                <img src="<?= base_url($brand->logoLight) ?>" alt="<?= esc($brand->name) ?>" style="height:36px;width:auto;">
            </a>
            <div class="small text-warning mt-1" style="font-size:0.7rem;letter-spacing:0.15em;">ADMINISTRATION</div>
        </div>

        <nav class="nav flex-column py-3 flex-grow-1">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                <span><i class="bi bi-speedometer2 me-2"></i>Overview</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'products' ? 'active' : '' ?>" href="<?= base_url('admin/products') ?>">
                <span><i class="bi bi-tags me-2"></i>Products</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'categories' ? 'active' : '' ?>" href="<?= base_url('admin/categories') ?>">
                <span><i class="bi bi-grid me-2"></i>Categories</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'orders' ? 'active' : '' ?>" href="<?= base_url('admin/orders') ?>">
                <span><i class="bi bi-bag-check me-2"></i>Orders</span>
                <?php if ($pendingOrdersCount > 0): ?>
                    <span class="badge bg-warning text-dark"><?= (int) $pendingOrdersCount ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-link <?= $activeMenu === 'customers' ? 'active' : '' ?>" href="<?= base_url('admin/customers') ?>">
                <span><i class="bi bi-people me-2"></i>Customers</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'inventory' ? 'active' : '' ?>" href="<?= base_url('admin/inventory') ?>">
                <span><i class="bi bi-box-seam me-2"></i>Inventory</span>
                <?php if ($lowStockCount > 0): ?>
                    <span class="badge bg-danger"><?= (int) $lowStockCount ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-link <?= $activeMenu === 'reports' ? 'active' : '' ?>" href="<?= base_url('admin/reports') ?>">
                <span><i class="bi bi-graph-up-arrow me-2"></i>Sales &amp; Reports</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'promotions' ? 'active' : '' ?>" href="<?= base_url('admin/promotions') ?>">
                <span><i class="bi bi-megaphone me-2"></i>Promotions</span>
            </a>
            <a class="nav-link <?= $activeMenu === 'reviews' ? 'active' : '' ?>" href="<?= base_url('admin/reviews') ?>">
                <span><i class="bi bi-star me-2"></i>Reviews</span>
                <?php if ($pendingReviewsCount > 0): ?>
                    <span class="badge bg-info text-dark"><?= (int) $pendingReviewsCount ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-link <?= $activeMenu === 'complaints' ? 'active' : '' ?>" href="<?= base_url('admin/complaints') ?>">
                <span><i class="bi bi-headset me-2"></i>Complaints</span>
                <?php if ($openComplaintsCount > 0): ?>
                    <span class="badge bg-warning text-dark"><?= (int) $openComplaintsCount ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25 small">
            <a href="<?= base_url() ?>" target="_blank" class="btn btn-sm btn-outline-light w-100 mb-2">
                <i class="bi bi-box-arrow-up-right me-1"></i>View Storefront
            </a>
            <form action="<?= base_url('admin/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="admin-main">
        <header class="admin-topbar d-flex justify-content-between align-items-center no-print">
            <div class="d-flex align-items-center gap-3">
                <button type="button" id="adminSidebarToggle" class="btn btn-sm btn-outline-dark d-lg-none">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h5 mb-0 fw-semibold"><?= esc($pageTitle) ?></h1>
            </div>
            <div class="small text-muted">
                <i class="bi bi-person-badge me-1"></i><?= esc($adminName) ?>
                <span class="badge bg-dark ms-1"><?= esc($adminRole) ?></span>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            <?= view('partials/flash_alerts') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?= $this->renderSection('scripts') ?>
<script src="<?= base_url('assets/js/admin.js') ?>"></script>
</body>
</html>
