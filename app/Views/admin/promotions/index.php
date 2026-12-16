<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Promotional Banners -->
    <div class="col-lg-7">
        <div class="admin-card p-4 mb-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Promotional Banners &amp; Campaigns</h5>
            <?php foreach ($promotions as $promo): ?>
                <form action="<?= base_url('admin/promotions/banner') ?>" method="post" enctype="multipart/form-data" class="border rounded p-3 mb-3 bg-light">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $promo['id'] ?>">
                    <div class="row g-2">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Headline *</label>
                            <input type="text" name="title" value="<?= esc($promo['title']) ?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Placement</label>
                            <select name="placement" class="form-select form-select-sm">
                                <option value="hero" <?= $promo['placement'] === 'hero' ? 'selected' : '' ?>>Hero Banner</option>
                                <option value="clearance_sale" <?= $promo['placement'] === 'clearance_sale' ? 'selected' : '' ?>>Summer Clearance</option>
                                <option value="mid_page" <?= $promo['placement'] === 'mid_page' ? 'selected' : '' ?>>Mid Page</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Subtitle / Message</label>
                            <input type="text" name="subtitle" value="<?= esc($promo['subtitle'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Badge Text</label>
                            <input type="text" name="badge_text" value="<?= esc($promo['badge_text'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">CTA Button Text</label>
                            <input type="text" name="cta_text" value="<?= esc($promo['cta_text']) ?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">CTA Target URL</label>
                            <input type="text" name="cta_url" value="<?= esc($promo['cta_url']) ?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Discount %</label>
                            <input type="number" step="0.01" name="discount_percentage" value="<?= esc($promo['discount_percentage']) ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Replace Image</label>
                            <input type="file" name="banner_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="col-md-5 d-flex align-items-end justify-content-between gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= (int) $promo['is_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-semibold">Active</label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-dark">Save Banner</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>

            <h6 class="small fw-bold text-uppercase mt-4 mb-2">Add New Promotional Banner</h6>
            <form action="<?= base_url('admin/promotions/banner') ?>" method="post" enctype="multipart/form-data" class="row g-2 border rounded p-3">
                <?= csrf_field() ?>
                <div class="col-md-8"><input type="text" name="title" class="form-control form-control-sm" placeholder="Banner Headline" required></div>
                <div class="col-md-4">
                    <select name="placement" class="form-select form-select-sm">
                        <option value="clearance_sale">Clearance / Sale</option>
                        <option value="hero">Hero Banner</option>
                    </select>
                </div>
                <div class="col-12"><input type="text" name="subtitle" class="form-control form-control-sm" placeholder="Promotional message"></div>
                <div class="col-md-4"><input type="text" name="badge_text" class="form-control form-control-sm" placeholder="Badge (e.g. UP TO 50% OFF)"></div>
                <div class="col-md-4"><input type="text" name="cta_text" class="form-control form-control-sm" value="Shop Now" required></div>
                <div class="col-md-4"><input type="text" name="cta_url" class="form-control form-control-sm" value="/shop?sale=1" required></div>
                <div class="col-md-6"><input type="file" name="banner_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp"></div>
                <div class="col-md-6 d-flex justify-content-between align-items-center">
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label small">Active</label></div>
                    <button type="submit" class="btn btn-sm btn-dark">Create Banner</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Coupon Codes -->
    <div class="col-lg-5">
        <div class="admin-card p-4">
            <h5 class="h6 fw-bold text-uppercase mb-3">Coupon Codes</h5>
            <form action="<?= base_url('admin/promotions/coupon') ?>" method="post" class="row g-2 mb-4 pb-3 border-bottom">
                <?= csrf_field() ?>
                <div class="col-6"><input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="CODE (e.g. VIP25)" required></div>
                <div class="col-6">
                    <select name="discount_type" class="form-select form-select-sm">
                        <option value="percentage">Percentage (%)</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
                <div class="col-4"><input type="number" step="0.01" name="discount_value" class="form-control form-control-sm" placeholder="Value" required></div>
                <div class="col-4"><input type="number" step="0.01" name="min_order_amount" class="form-control form-control-sm" placeholder="Min Order"></div>
                <div class="col-4"><input type="number" name="usage_limit" class="form-control form-control-sm" placeholder="Max Uses"></div>
                <div class="col-12"><input type="text" name="description" class="form-control form-control-sm" placeholder="Campaign description"></div>
                <div class="col-6"><label class="small text-muted">Starts</label><input type="date" name="starts_at" class="form-control form-control-sm"></div>
                <div class="col-6"><label class="small text-muted">Ends</label><input type="date" name="ends_at" class="form-control form-control-sm"></div>
                <div class="col-12 d-flex justify-content-between align-items-center mt-2">
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label small">Active</label></div>
                    <button type="submit" class="btn btn-sm btn-dark">Create Coupon</button>
                </div>
            </form>

            <div class="list-group list-group-flush small">
                <?php foreach ($coupons as $cp): ?>
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= esc($cp['code']) ?></strong>
                            <span class="badge bg-<?= (int) $cp['is_active'] ? 'success' : 'secondary' ?> ms-1">
                                <?= $cp['discount_type'] === 'percentage' ? (int) $cp['discount_value'] . '%' : $brand->formatPrice((float) $cp['discount_value']) ?>
                            </span>
                            <div class="text-muted">Min: <?= esc($brand->formatPrice((float) $cp['min_order_amount'])) ?> &middot; Used: <?= (int) $cp['used_count'] ?></div>
                        </div>
                        <form action="<?= base_url('admin/promotions/coupon/delete/' . (int) $cp['id']) ?>" method="post" onsubmit="return confirm('Delete coupon?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
