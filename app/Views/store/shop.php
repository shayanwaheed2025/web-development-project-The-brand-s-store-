<?= $this->extend('layouts/store_layout') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 pb-3 border-bottom">
            <div>
                <div class="tbs-section-kicker">Catalog</div>
                <h1 class="tbs-section-title mb-1">The Collection</h1>
                <div id="shopTotalCount" class="small text-muted"><?= (int) $totalProducts ?> product<?= $totalProducts === 1 ? '' : 's' ?></div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="<?= base_url('shop') ?>" class="btn btn-sm btn-outline-secondary">Clear All Filters</a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <form id="shopFilterForm" action="<?= base_url('shop') ?>" method="get" class="bg-white border rounded p-3 p-md-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">Search</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" class="form-control" placeholder="Keyword...">
                            <button type="submit" class="btn btn-dark"><i class="bi bi-search"></i></button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['slug']) ?>" <?= ($filters['category'] ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">Price Range (<?= esc($brand->currencySymbol) ?>)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" value="<?= esc($filters['min_price'] ?? '') ?>" class="form-control form-control-sm" placeholder="Min" min="0" step="1">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" value="<?= esc($filters['max_price'] ?? '') ?>" class="form-control form-control-sm" placeholder="Max" min="0" step="1">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-outline-dark w-100 mt-2">Apply Price</button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">Size</label>
                        <select name="size" class="form-select form-select-sm">
                            <option value="">Any Size</option>
                            <?php foreach ($availableSizes as $sz): ?>
                                <option value="<?= esc($sz) ?>" <?= ($filters['size'] ?? '') === $sz ? 'selected' : '' ?>>
                                    <?= esc($sz) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-uppercase">Sort By</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="newest" <?= ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Newest Arrivals</option>
                            <option value="popularity" <?= ($filters['sort'] ?? '') === 'popularity' ? 'selected' : '' ?>>Best Selling / Popularity</option>
                            <option value="price_asc" <?= ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_desc" <?= ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        </select>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="sale" value="1" id="filterSale" <?= ! empty($filters['sale']) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold text-danger" for="filterSale">On Sale / Clearance Only</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="new" value="1" id="filterNew" <?= ! empty($filters['new']) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="filterNew">New Arrivals Only</label>
                    </div>
                </form>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">
                <div id="shopProductGrid" class="row g-4">
                    <?= view('partials/product_grid', ['products' => $products, 'brand' => $brand]) ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="mt-5 d-flex justify-content-center">
                        <ul class="pagination">
                            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <?php
                                $qParams         = array_filter($filters, static fn ($v) => $v !== null && $v !== '');
                                $qParams['page'] = $p;
                                ?>
                                <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= base_url('shop?' . http_build_query($qParams)) ?>"><?= $p ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
