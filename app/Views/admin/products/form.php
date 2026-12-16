<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/products') ?>" class="btn btn-sm btn-outline-secondary">&larr; Back to Products</a>
</div>

<form action="<?= $product ? base_url('admin/products/update/' . (int) $product['id']) : base_url('admin/products/store') ?>"
      method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card p-4 mb-4">
                <h5 class="h6 fw-bold text-uppercase mb-3">Product Information</h5>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Product Name *</label>
                        <input type="text" name="name" value="<?= esc(old('name') ?? ($product['name'] ?? '')) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">SKU Prefix *</label>
                        <input type="text" name="sku_prefix" value="<?= esc(old('sku_prefix') ?? ($product['sku_prefix'] ?? 'TBS-NEW-01')) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= (int) (old('category_id') ?? ($product['category_id'] ?? 0)) === (int) $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Segment *</label>
                        <select name="gender_segment" class="form-select" required>
                            <?php $seg = old('gender_segment') ?? ($product['gender_segment'] ?? 'unisex'); ?>
                            <option value="men" <?= $seg === 'men' ? 'selected' : '' ?>>Men</option>
                            <option value="women" <?= $seg === 'women' ? 'selected' : '' ?>>Women</option>
                            <option value="unisex" <?= $seg === 'unisex' ? 'selected' : '' ?>>Unisex</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Original Price (<?= esc($brand->currencySymbol) ?>) *</label>
                        <input type="number" step="0.01" min="0.01" name="base_price" value="<?= esc(old('base_price') ?? ($product['base_price'] ?? '')) ?>" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Discounted Price (Optional)</label>
                        <input type="number" step="0.01" min="0.01" name="discount_price" value="<?= esc(old('discount_price') ?? ($product['discount_price'] ?? '')) ?>" class="form-control" placeholder="Leave blank if no discount">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Short Summary</label>
                        <input type="text" name="short_desc" value="<?= esc(old('short_desc') ?? ($product['short_desc'] ?? '')) ?>" class="form-control" maxlength="255">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Full Description *</label>
                        <textarea name="description" rows="4" class="form-control" required><?= esc(old('description') ?? ($product['description'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Variants: Sizes, Colors, Stock -->
            <div class="admin-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="h6 fw-bold text-uppercase mb-0">Sizes, Colors &amp; Stock Variants</h5>
                    <button type="button" id="addVariantRowBtn" class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-plus-lg me-1"></i>Add Variant
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Size *</th>
                                <th>Color Name *</th>
                                <th>Swatch</th>
                                <th style="width:110px;">Stock Qty *</th>
                                <th class="text-end">Remove</th>
                            </tr>
                        </thead>
                        <tbody id="variantsTableBody">
                            <?php if (empty($variants)): ?>
                                <tr class="variant-row">
                                    <td><input type="hidden" name="variant_id[]" value="0"><input type="text" name="variant_size[]" class="form-control form-control-sm" value="M" required></td>
                                    <td><input type="text" name="variant_color[]" class="form-control form-control-sm" value="Obsidian" required></td>
                                    <td><input type="color" name="variant_hex[]" class="form-control form-control-color form-control-sm" value="#141416"></td>
                                    <td><input type="number" name="variant_stock[]" class="form-control form-control-sm" value="15" min="0" required></td>
                                    <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger js-remove-new-variant"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($variants as $v): ?>
                                    <tr class="variant-row">
                                        <td>
                                            <input type="hidden" name="variant_id[]" value="<?= (int) $v['id'] ?>">
                                            <input type="text" name="variant_size[]" class="form-control form-control-sm" value="<?= esc($v['size']) ?>" required>
                                        </td>
                                        <td><input type="text" name="variant_color[]" class="form-control form-control-sm" value="<?= esc($v['color_name']) ?>" required></td>
                                        <td><input type="color" name="variant_hex[]" class="form-control form-control-color form-control-sm" value="<?= esc($v['color_hex']) ?>"></td>
                                        <td><input type="number" name="variant_stock[]" class="form-control form-control-sm" value="<?= (int) $v['stock_qty'] ?>" min="0" required></td>
                                        <td class="text-end">
                                            <label class="small text-danger">
                                                <input type="checkbox" name="variant_delete[]" value="<?= (int) $v['id'] ?>"> Delete
                                            </label>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card p-4 mb-4">
                <h5 class="h6 fw-bold text-uppercase mb-3">Visibility &amp; Merchandising</h5>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="prodActive" <?= ($product['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-semibold" for="prodActive">Active (Visible on Storefront)</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="prodFeatured" <?= ($product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="prodFeatured">Mark as Featured Product</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_new_arrival" value="1" id="prodNew" <?= ($product['is_new_arrival'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="prodNew">Show in New Arrivals</label>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                    <?= $product ? 'Save Product Changes' : 'Publish Product' ?>
                </button>
            </div>

            <div class="admin-card p-4">
                <h5 class="h6 fw-bold text-uppercase mb-3">Product Images</h5>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Upload New Images (JPG/PNG/WEBP, max 5MB)</label>
                    <input type="file" name="product_images[]" class="form-control form-control-sm" multiple accept=".jpg,.jpeg,.png,.webp">
                </div>

                <?php if (! empty($images)): ?>
                    <div class="row g-2">
                        <?php foreach ($images as $img): ?>
                            <div class="col-6">
                                <div class="border rounded p-1 text-center bg-light">
                                    <img src="<?= base_url($img['image_path']) ?>" alt="" class="img-fluid rounded mb-1" style="height:110px;width:100%;object-fit:cover;">
                                    <div class="d-flex justify-content-center gap-1">
                                        <?php if ((int) $img['is_primary']): ?>
                                            <span class="badge bg-dark">Primary</span>
                                        <?php else: ?>
                                            <button type="submit" formaction="<?= base_url('admin/products/images/primary/' . (int) $img['id']) ?>" class="btn btn-xs btn-outline-dark py-0 px-1" style="font-size:0.7rem;">Set Primary</button>
                                        <?php endif; ?>
                                        <button type="submit" formaction="<?= base_url('admin/products/images/delete/' . (int) $img['id']) ?>" class="btn btn-xs btn-outline-danger py-0 px-1" style="font-size:0.7rem;" onclick="return confirm('Delete image?')">Del</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
