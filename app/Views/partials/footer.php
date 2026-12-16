<footer class="tbs-footer">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
            <div class="col-lg-4">
                <img src="<?= base_url($brand->logoLight) ?>" alt="<?= esc($brand->name) ?>" class="mb-3" style="height:44px;width:auto;">
                <p class="small text-light opacity-75 mb-3">
                    <?= esc($brand->tagline) ?>. Thoughtfully proportioned wardrobe essentials crafted for longevity, structure, and modern ease.
                </p>
                <div class="d-flex gap-3 fs-5">
                    <a href="<?= esc($brand->socials['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="<?= esc($brand->socials['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="<?= esc($brand->socials['pinterest']) ?>" target="_blank" rel="noopener" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
                    <a href="<?= esc($brand->socials['tiktok']) ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Collections</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= base_url('shop') ?>">All Apparel</a></li>
                    <li><a href="<?= base_url('shop?category=mens-clothing') ?>">Men's Clothing</a></li>
                    <li><a href="<?= base_url('shop?category=womens-clothing') ?>">Women's Clothing</a></li>
                    <li><a href="<?= base_url('shop?new=1') ?>">New Arrivals</a></li>
                    <li><a href="<?= base_url('shop?sale=1') ?>">Summer Clearance</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Client Concierge</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= base_url('account') ?>">My Account &amp; Orders</a></li>
                    <li><a href="<?= base_url('cart') ?>">Shopping Bag</a></li>
                    <li><a href="<?= base_url('faq') ?>">Frequently Asked Questions</a></li>
                    <li><a href="<?= base_url('complaints') ?>">Complaints &amp; Returns</a></li>
                    <li><a href="<?= base_url('contact') ?>">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Atelier &amp; Feeds</h6>
                <ul class="list-unstyled small d-grid gap-2 opacity-75">
                    <li><i class="bi bi-geo-alt me-2 text-warning"></i><?= esc($brand->address) ?></li>
                    <li><i class="bi bi-telephone me-2 text-warning"></i><?= esc($brand->supportPhone) ?></li>
                    <li><i class="bi bi-envelope me-2 text-warning"></i><?= esc($brand->email) ?></li>
                    <li class="pt-1">
                        <a href="<?= base_url('feeds/products.xml') ?>" class="text-warning text-decoration-underline me-3">Product XML Feed</a>
                        <a href="<?= base_url('sitemap.xml') ?>" class="text-warning text-decoration-underline">XML Sitemap</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 small opacity-75 gap-2">
            <div>&copy; <?= date('Y') ?> <?= esc($brand->name) ?> (<?= esc($brand->domain) ?>). All rights reserved.</div>
            <div>
                <a href="<?= base_url('admin/login') ?>" class="text-decoration-underline">Admin Console</a>
            </div>
        </div>
    </div>
</footer>
