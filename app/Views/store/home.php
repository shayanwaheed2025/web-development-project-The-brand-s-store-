<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>

<!-- 1. Main Promotional Hero Banner -->
<?php
$heroImg   = $heroBanner['banner_image'] ?? 'uploads/banners/hero-campaign.jpg';
$heroBadge = $heroBanner['badge_text'] ?? 'NEW SEASON COLLECTION';
$heroTitle = $heroBanner['title'] ?? 'Architectural Tailoring. Effortless Form.';
$heroSub   = $heroBanner['subtitle'] ?? "Discover The Brand's Store signature seasonal wardrobe crafted from natural wools, mulberry silk, and heavyweight organic cotton.";
$heroCta   = $heroBanner['cta_text'] ?? 'Explore Collection';
$heroUrl   = $heroBanner['cta_url'] ?? '/shop';
?>
<section class="tbs-hero">
    <img src="<?= base_url($heroImg) ?>" alt="<?= esc($heroTitle) ?>" class="tbs-hero-img">
    <div class="tbs-hero-overlay"></div>
    <div class="container py-5">
        <div class="tbs-hero-content">
            <?php if ($heroBadge): ?>
                <span class="tbs-hero-badge"><?= esc($heroBadge) ?></span>
            <?php endif; ?>
            <h1 class="display-4 fw-semibold mb-3"><?= esc($heroTitle) ?></h1>
            <p class="lead opacity-90 mb-4" style="font-size:1.05rem;"><?= esc($heroSub) ?></p>
            <div class="d-flex flex-wrap gap-3">
                <a href="<?= base_url(ltrim($heroUrl, '/')) ?>" class="btn btn-tbs-gold">
                    <?= esc($heroCta) ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="<?= base_url('shop?new=1') ?>" class="btn btn-outline-light px-4 py-2 text-uppercase" style="font-size:0.82rem;letter-spacing:0.1em;border-radius:2px;">
                    New Arrivals
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Featured Clothing Categories -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="tbs-section-kicker">Curated Wardrobe</div>
                <h2 class="tbs-section-title mb-0">Shop by Category</h2>
            </div>
            <a href="<?= base_url('shop') ?>" class="small fw-semibold text-uppercase text-decoration-underline">View All</a>
        </div>

        <div class="row g-3">
            <?php foreach ($featuredCategories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= base_url('shop?category=' . esc($cat['slug'])) ?>" class="tbs-category-tile h-100">
                        <div class="mb-2 text-warning fs-4"><i class="bi bi-stars"></i></div>
                        <div class="fw-semibold small text-uppercase" style="letter-spacing:0.06em;">
                            <?= esc($cat['name']) ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Featured Products -->
<section class="py-5 bg-white border-top border-bottom" style="border-color:var(--tbs-border)!important;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="tbs-section-kicker">Editor's Selection</div>
                <h2 class="tbs-section-title mb-0">Featured Pieces</h2>
            </div>
            <a href="<?= base_url('shop') ?>" class="small fw-semibold text-uppercase text-decoration-underline">Explore All</a>
        </div>
        <div class="row g-4">
            <?= view('partials/product_grid', ['products' => array_slice($featuredProducts, 0, 4), 'brand' => $brand]) ?>
        </div>
    </div>
</section>

<!-- 4. Summer Clearance Sale Banner (Admin-Manageable) -->
<?php
$saleImg   = $clearanceBanner['banner_image'] ?? 'uploads/banners/summer-clearance.jpg';
$saleBadge = $clearanceBanner['badge_text'] ?? 'LIMITED SEASONAL EVENT';
$saleTitle = $clearanceBanner['title'] ?? 'SUMMER CLEARANCE SALE – UP TO 50% OFF';
$saleSub   = $clearanceBanner['subtitle'] ?? 'Enjoy curated markdowns across Normandy linen shirts, heavyweight tees, French terry hoodies, and signature leather goods.';
$saleCta   = $clearanceBanner['cta_text'] ?? 'Shop Clearance Sale';
$saleUrl   = $clearanceBanner['cta_url'] ?? '/shop?sale=1';
?>
<?php if ($clearanceBanner || true): ?>
<section class="py-5">
    <div class="container">
        <div class="tbs-clearance-banner shadow-sm">
            <img src="<?= base_url($saleImg) ?>" alt="<?= esc($saleTitle) ?>">
            <div class="tbs-clearance-overlay"></div>
            <div class="position-relative z-2 p-4 p-md-5 text-white" style="max-width:660px;">
                <?php if ($saleBadge): ?>
                    <span class="badge bg-warning text-dark text-uppercase mb-3 px-3 py-2" style="letter-spacing:0.15em;">
                        <?= esc($saleBadge) ?>
                    </span>
                <?php endif; ?>
                <h2 class="display-5 fw-bold mb-3"><?= esc($saleTitle) ?></h2>
                <p class="opacity-90 mb-4"><?= esc($saleSub) ?></p>
                <a href="<?= base_url(ltrim($saleUrl, '/')) ?>" class="btn btn-tbs-gold">
                    <?= esc($saleCta) ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 5. New Arrivals -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="tbs-section-kicker">Just Landed</div>
                <h2 class="tbs-section-title mb-0">New Arrivals</h2>
            </div>
            <a href="<?= base_url('shop?new=1') ?>" class="small fw-semibold text-uppercase text-decoration-underline">View New In</a>
        </div>
        <div class="row g-4">
            <?= view('partials/product_grid', ['products' => array_slice($newArrivals, 0, 4), 'brand' => $brand]) ?>
        </div>
    </div>
</section>

<!-- 6. Best-Selling Products -->
<section class="py-5 bg-white border-top border-bottom" style="border-color:var(--tbs-border)!important;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="tbs-section-kicker">Client Favorites</div>
                <h2 class="tbs-section-title mb-0">Best-Selling Essentials</h2>
            </div>
            <a href="<?= base_url('shop?sort=popularity') ?>" class="small fw-semibold text-uppercase text-decoration-underline">Shop Best Sellers</a>
        </div>
        <div class="row g-4">
            <?= view('partials/product_grid', ['products' => array_slice($bestSellers, 0, 4), 'brand' => $brand]) ?>
        </div>
    </div>
</section>

<!-- 7. Discounted Products -->
<?php if (! empty($discountedProducts)): ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="tbs-section-kicker">Seasonal Markdowns</div>
                <h2 class="tbs-section-title mb-0">Clearance &amp; Special Offers</h2>
            </div>
            <a href="<?= base_url('shop?sale=1') ?>" class="small fw-semibold text-uppercase text-decoration-underline text-danger">View All Sale</a>
        </div>
        <div class="row g-4">
            <?= view('partials/product_grid', ['products' => array_slice($discountedProducts, 0, 4), 'brand' => $brand]) ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 8. Verified Customer Reviews -->
<?php if (! empty($customerReviews)): ?>
<section class="py-5 bg-white border-top" style="border-color:var(--tbs-border)!important;">
    <div class="container">
        <div class="text-center mb-4">
            <div class="tbs-section-kicker">Verified Patrons</div>
            <h2 class="tbs-section-title">What Our Customers Say</h2>
        </div>
        <div class="row g-4">
            <?php foreach (array_slice($customerReviews, 0, 3) as $rev): ?>
                <div class="col-md-4">
                    <div class="p-4 border rounded h-100 bg-light bg-opacity-50">
                        <div class="text-warning mb-2">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi bi-star<?= $s <= (int) $rev['rating'] ? '-fill' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <h6 class="fw-bold mb-2"><?= esc($rev['title']) ?></h6>
                        <p class="small text-muted mb-3">"<?= esc($rev['comment']) ?>"</p>
                        <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
                            <span class="fw-semibold"><?= esc($rev['customer_name']) ?></span>
                            <a href="<?= base_url('product/' . esc($rev['product_slug'])) ?>" class="text-decoration-underline text-muted">
                                <?= esc($rev['product_name']) ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 9. Newsletter Subscription Section -->
<section class="tbs-newsletter py-5">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-lg-6">
                <div class="tbs-section-kicker">Private Atelier Dispatch</div>
                <h2 class="tbs-section-title mb-2">Join Our Mailing List</h2>
                <p class="text-muted small mb-4">
                    Receive early access to seasonal capsule drops, private clearance invitations, and use code <strong>SUMMER20</strong> for 20% off orders over $75.
                </p>
                <form id="newsletterForm" action="<?= base_url('newsletter/subscribe') ?>" method="post" class="d-flex gap-2 justify-content-center">
                    <?= csrf_field() ?>
                    <input type="email" name="email" class="form-control bg-white" placeholder="Enter your email address" required style="max-width:340px;">
                    <button type="submit" class="btn btn-tbs-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
