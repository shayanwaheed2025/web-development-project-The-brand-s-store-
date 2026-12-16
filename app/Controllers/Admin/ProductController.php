<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Models\StockMovementModel;

class ProductController extends BaseAdminController
{
    public function index(): string
    {
        $db       = db_connect();
        $q        = trim((string) ($this->request->getGet('q') ?? ''));
        $builder  = $db->table('products p')
            ->select('p.*, c.name AS category_name, COALESCE(SUM(pv.stock_qty), 0) AS total_stock, COUNT(pv.id) AS variant_count')
            ->join('categories c', 'c.id = p.category_id', 'inner')
            ->join('product_variants pv', 'pv.product_id = p.id', 'left')
            ->groupBy('p.id')
            ->orderBy('p.id', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('p.name', $q)
                ->orLike('p.sku_prefix', $q)
                ->orLike('c.name', $q)
                ->groupEnd();
        }

        $products = $builder->get()->getResultArray();
        $imgRows  = $db->table('product_images')->orderBy('is_primary', 'DESC')->get()->getResultArray();
        $imgMap   = [];
        foreach ($imgRows as $r) {
            if (! isset($imgMap[$r['product_id']])) {
                $imgMap[$r['product_id']] = $r['image_path'];
            }
        }

        return $this->render('admin/products/index', [
            'pageTitle'  => 'Product Management — Admin',
            'activeMenu' => 'products',
            'products'   => $products,
            'imgMap'     => $imgMap,
            'searchQ'    => $q,
        ]);
    }

    public function create(): string
    {
        return $this->render('admin/products/form', [
            'pageTitle'  => 'Add Product — Admin',
            'activeMenu' => 'products',
            'product'    => null,
            'images'     => [],
            'variants'   => [],
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id'    => 'required|is_natural_no_zero',
            'name'           => 'required|min_length[2]|max_length[180]',
            'sku_prefix'     => 'required|min_length[2]|max_length[50]',
            'gender_segment' => 'required|in_list[men,women,unisex]',
            'description'    => 'required|min_length[10]',
            'base_price'     => 'required|decimal|greater_than[0]',
            'discount_price' => 'permit_empty|decimal|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $basePrice     = (float) $this->request->getPost('base_price');
        $discountRaw   = $this->request->getPost('discount_price');
        $discountPrice = ($discountRaw !== null && $discountRaw !== '') ? (float) $discountRaw : null;
        if ($discountPrice !== null && $discountPrice >= $basePrice) {
            return redirect()->back()->withInput()->with('error', 'Discounted price must be lower than the original price.');
        }

        $name         = trim((string) $this->request->getPost('name'));
        $productModel = new ProductModel();
        $slug         = $this->uniqueSlug($name);

        $productModel->insert([
            'category_id'    => (int) $this->request->getPost('category_id'),
            'name'           => $name,
            'slug'           => $slug,
            'sku_prefix'     => strtoupper(trim((string) $this->request->getPost('sku_prefix'))),
            'gender_segment' => $this->request->getPost('gender_segment'),
            'short_desc'     => trim((string) $this->request->getPost('short_desc')) ?: null,
            'description'    => trim((string) $this->request->getPost('description')),
            'base_price'     => $basePrice,
            'discount_price' => $discountPrice,
            'is_featured'    => $this->request->getPost('is_featured') ? 1 : 0,
            'is_new_arrival' => $this->request->getPost('is_new_arrival') ? 1 : 0,
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        $productId = (int) $productModel->getInsertID();

        $this->saveVariantsFromRequest($productId, strtoupper(trim((string) $this->request->getPost('sku_prefix'))));
        $uploadError = $this->handleProductImageUploads($productId, $name);

        $msg = 'Product created successfully.';
        if ($uploadError !== null) {
            $msg .= ' Note: ' . $uploadError;
        }

        return redirect()->to('/admin/products/edit/' . $productId)->with('success', $msg);
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Product not found.');
        }

        return $this->render('admin/products/form', [
            'pageTitle'  => 'Edit Product — Admin',
            'activeMenu' => 'products',
            'product'    => $product,
            'images'     => (new ProductImageModel())->where('product_id', $id)->orderBy('is_primary', 'DESC')->findAll(),
            'variants'   => (new ProductVariantModel())->where('product_id', $id)->orderBy('id', 'ASC')->findAll(),
            'categories' => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $productModel = new ProductModel();
        $product      = $productModel->find($id);
        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Product not found.');
        }

        $rules = [
            'category_id'    => 'required|is_natural_no_zero',
            'name'           => 'required|min_length[2]|max_length[180]',
            'sku_prefix'     => 'required|min_length[2]|max_length[50]',
            'gender_segment' => 'required|in_list[men,women,unisex]',
            'description'    => 'required|min_length[10]',
            'base_price'     => 'required|decimal|greater_than[0]',
            'discount_price' => 'permit_empty|decimal|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $basePrice     = (float) $this->request->getPost('base_price');
        $discountRaw   = $this->request->getPost('discount_price');
        $discountPrice = ($discountRaw !== null && $discountRaw !== '') ? (float) $discountRaw : null;
        if ($discountPrice !== null && $discountPrice >= $basePrice) {
            return redirect()->back()->withInput()->with('error', 'Discounted price must be lower than the original price.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $productModel->update($id, [
            'category_id'    => (int) $this->request->getPost('category_id'),
            'name'           => $name,
            'sku_prefix'     => strtoupper(trim((string) $this->request->getPost('sku_prefix'))),
            'gender_segment' => $this->request->getPost('gender_segment'),
            'short_desc'     => trim((string) $this->request->getPost('short_desc')) ?: null,
            'description'    => trim((string) $this->request->getPost('description')),
            'base_price'     => $basePrice,
            'discount_price' => $discountPrice,
            'is_featured'    => $this->request->getPost('is_featured') ? 1 : 0,
            'is_new_arrival' => $this->request->getPost('is_new_arrival') ? 1 : 0,
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        $this->saveVariantsFromRequest($id, strtoupper(trim((string) $this->request->getPost('sku_prefix'))));
        $uploadError = $this->handleProductImageUploads($id, $name);

        $msg = 'Product updated successfully.';
        if ($uploadError !== null) {
            return redirect()->to('/admin/products/edit/' . $id)->with('error', $uploadError);
        }

        return redirect()->to('/admin/products/edit/' . $id)->with('success', $msg);
    }

    public function delete(int $id)
    {
        (new ProductModel())->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Product deleted.');
    }

    public function deleteImage(int $imageId)
    {
        $imageModel = new ProductImageModel();
        $img        = $imageModel->find($imageId);
        if ($img) {
            $fullPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $img['image_path']);
            if (is_file($fullPath) && strpos($img['image_path'], 'uploads/products/') === 0) {
                @unlink($fullPath);
            }
            $imageModel->delete($imageId);
        }

        return redirect()->back()->with('success', 'Product image removed.');
    }

    public function setPrimaryImage(int $imageId)
    {
        $imageModel = new ProductImageModel();
        $img        = $imageModel->find($imageId);
        if ($img) {
            $imageModel->where('product_id', $img['product_id'])->set(['is_primary' => 0])->update();
            $imageModel->update($imageId, ['is_primary' => 1]);
        }

        return redirect()->back()->with('success', 'Primary image updated.');
    }

    protected function saveVariantsFromRequest(int $productId, string $skuPrefix): void
    {
        $variantIds = $this->request->getPost('variant_id') ?? [];
        $sizes      = $this->request->getPost('variant_size') ?? [];
        $colors     = $this->request->getPost('variant_color') ?? [];
        $hexes      = $this->request->getPost('variant_hex') ?? [];
        $stocks     = $this->request->getPost('variant_stock') ?? [];
        $deletes    = $this->request->getPost('variant_delete') ?? [];

        $variantModel = new ProductVariantModel();
        $stockModel   = new StockMovementModel();
        $adminId      = (int) session()->get('admin_id');
        $now          = date('Y-m-d H:i:s');

        foreach ($sizes as $idx => $size) {
            $size  = trim((string) $size);
            $color = trim((string) ($colors[$idx] ?? ''));
            $hex   = trim((string) ($hexes[$idx] ?? '#141416'));
            $stock = max(0, (int) ($stocks[$idx] ?? 0));
            $vid   = (int) ($variantIds[$idx] ?? 0);

            if ($vid > 0 && in_array((string) $vid, $deletes, true)) {
                $variantModel->delete($vid);
                continue;
            }

            if ($size === '' || $color === '') {
                continue;
            }

            if ($vid > 0) {
                $existing = $variantModel->find($vid);
                if ($existing && (int) $existing['product_id'] === $productId) {
                    $delta = $stock - (int) $existing['stock_qty'];
                    $variantModel->update($vid, [
                        'size'       => $size,
                        'color_name' => $color,
                        'color_hex'  => preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) ? $hex : '#141416',
                        'stock_qty'  => $stock,
                    ]);
                    if ($delta !== 0) {
                        $stockModel->insert([
                            'variant_id' => $vid,
                            'admin_id'   => $adminId,
                            'change_qty' => $delta,
                            'reason'     => 'manual_adjustment',
                            'notes'      => 'Adjusted via Product Editor',
                            'created_at' => $now,
                        ]);
                    }
                }
            } else {
                $sku = $skuPrefix . '-' . strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $size)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
                $variantModel->insert([
                    'product_id'          => $productId,
                    'size'                => $size,
                    'color_name'          => $color,
                    'color_hex'           => preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) ? $hex : '#141416',
                    'sku'                 => $sku,
                    'stock_qty'           => $stock,
                    'low_stock_threshold' => 5,
                    'is_active'           => 1,
                ]);
                $newVid = (int) $variantModel->getInsertID();
                if ($stock > 0) {
                    $stockModel->insert([
                        'variant_id' => $newVid,
                        'admin_id'   => $adminId,
                        'change_qty' => $stock,
                        'reason'     => 'initial_stock',
                        'notes'      => 'Added variant in Product Editor',
                        'created_at' => $now,
                    ]);
                }
            }
        }
    }

    protected function handleProductImageUploads(int $productId, string $altText): ?string
    {
        $files = $this->request->getFileMultiple('product_images');
        if (empty($files)) {
            return null;
        }

        $imageModel   = new ProductImageModel();
        $hasPrimary   = $imageModel->where('product_id', $productId)->where('is_primary', 1)->countAllResults() > 0;
        $uploadDir    = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];

        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($files as $idx => $file) {
            if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (! $file->isValid() || $file->hasMoved()) {
                return 'One of the uploaded images was invalid.';
            }
            if ($file->getSizeByUnit('mb') > 5) {
                return 'Images must be 5MB or smaller.';
            }

            $mime = $file->getMimeType();
            $ext  = strtolower($file->guessExtension() ?: $file->getClientExtension());
            if (! in_array($mime, $allowedMimes, true) || ! in_array($ext, $allowedExts, true)) {
                return 'Only JPG, PNG, and WEBP image files are permitted.';
            }

            // Verify actual image binary structure
            if (@getimagesize($file->getTempName()) === false) {
                return 'Uploaded file is not a valid image.';
            }

            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            $imageModel->insert([
                'product_id' => $productId,
                'image_path' => 'uploads/products/' . $newName,
                'alt_text'   => $altText,
                'is_primary' => (! $hasPrimary && $idx === 0) ? 1 : 0,
                'sort_order' => $idx + 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $hasPrimary = true;
        }

        return null;
    }

    protected function uniqueSlug(string $name): string
    {
        $base  = trim(strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)), '-');
        $slug  = $base ?: 'product';
        $model = new ProductModel();
        $count = 1;
        while ($model->where('slug', $slug)->first()) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }
}
