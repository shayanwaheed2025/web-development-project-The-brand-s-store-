<?php if (empty($products)): ?>
    <div class="col-12">
        <div class="bg-white border rounded p-5 text-center">
            <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
            <h4 class="mb-2">No apparel matches your filters</h4>
            <p class="text-muted mb-3">Try clearing one or more filters to view our full collection.</p>
            <a href="<?= base_url('shop') ?>" class="btn btn-tbs-primary">Reset Filters</a>
        </div>
    </div>
<?php else: ?>
    <?php foreach ($products as $product): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <?= view('partials/product_card', ['product' => $product, 'brand' => $brand]) ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
