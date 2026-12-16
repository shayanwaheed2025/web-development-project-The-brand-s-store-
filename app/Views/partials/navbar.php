<div class="tbs-announcement text-center">
    <div class="container">
        Complimentary Shipping Over <?= esc($brand->formatPrice($brand->freeShippingThreshold)) ?> &nbsp;|&nbsp;
        <a href="<?= base_url('shop?sale=1') ?>" class="text-decoration-underline text-warning">Summer Clearance Sale — Up To 50% Off</a>
    </div>
</div>

<nav class="navbar navbar-expand-lg tbs-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>">
            <img src="<?= base_url($brand->logoDark) ?>" alt="<?= esc($brand->name) ?>" class="brand-logo">
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3">
            <form action="<?= base_url('shop') ?>" method="get" class="d-none d-xl-flex align-items-center position-relative me-1">
                <input type="search" name="q" value="<?= esc(service('request')->getGet('q') ?? '') ?>"
                       class="form-control tbs-search-input pe-5" placeholder="Search apparel..." aria-label="Search products">
                <button type="submit" class="btn btn-link position-absolute end-0 text-dark px-3" aria-label="Submit search">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <a href="<?= $customerLoggedIn ? base_url('account') : base_url('login') ?>"
               class="tbs-icon-btn" title="<?= $customerLoggedIn ? esc($customerName) : 'Account / Sign In' ?>">
                <i class="bi bi-person<?= $customerLoggedIn ? '-check-fill' : '' ?>"></i>
            </a>

            <a href="<?= base_url('cart') ?>" class="tbs-icon-btn" title="Shopping Bag">
                <i class="bi bi-bag"></i>
                <span class="tbs-cart-badge js-cart-count"><?= (int) $cartCount ?></span>
            </a>

            <button class="navbar-toggler border-0 ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url() ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('shop?category=mens-clothing') ?>">Men</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('shop?category=womens-clothing') ?>">Women</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('shop?new=1') ?>">New Arrivals</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-sale" href="<?= base_url('shop?sale=1') ?>">Sale</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('contact') ?>">Contact Us</a>
                </li>
            </ul>

            <form action="<?= base_url('shop') ?>" method="get" class="d-flex d-xl-none mt-2 pb-2">
                <div class="input-group">
                    <input type="search" name="q" class="form-control" placeholder="Search apparel...">
                    <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>
</nav>
