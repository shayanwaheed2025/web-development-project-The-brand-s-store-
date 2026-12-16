<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id', 'name', 'slug', 'sku_prefix', 'gender_segment', 'short_desc',
        'description', 'base_price', 'discount_price', 'is_featured', 'is_new_arrival',
        'is_active', 'sales_count',
    ];

    /**
     * Fetches filtered, sorted products and enriches them with primary image,
     * available sizes, total stock, and computed discount percentage.
     */
    public function getCatalogProducts(array $filters = [], int $limit = 12, int $offset = 0): array
    {
        $builder = $this->buildCatalogQuery($filters);
        $total   = (clone $builder)->countAllResults(false);

        $sort = $filters['sort'] ?? 'newest';
        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('effective_price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('effective_price', 'DESC');
                break;
            case 'popularity':
                $builder->orderBy('products.sales_count', 'DESC');
                break;
            default:
                $builder->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC');
                break;
        }

        $rows = $builder->limit($limit, $offset)->get()->getResultArray();
        $rows = $this->enrichProducts($rows);

        return ['items' => $rows, 'total' => $total];
    }

    /**
     * Builds the base catalog query shared across listing, filtering, and counting.
     */
    protected function buildCatalogQuery(array $filters)
    {
        $builder = $this->db->table('products')
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug, COALESCE(products.discount_price, products.base_price) AS effective_price')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1);

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('products.name', $q)
                ->orLike('products.short_desc', $q)
                ->orLike('products.description', $q)
                ->orLike('categories.name', $q)
                ->groupEnd();
        }

        if (! empty($filters['category'])) {
            $slug = (string) $filters['category'];
            if ($slug === 'mens-clothing') {
                $builder->whereIn('products.gender_segment', ['men', 'unisex']);
            } elseif ($slug === 'womens-clothing') {
                $builder->whereIn('products.gender_segment', ['women', 'unisex']);
            } else {
                $builder->where('categories.slug', $slug);
            }
        }

        if (! empty($filters['gender']) && in_array($filters['gender'], ['men', 'women', 'unisex'], true)) {
            $builder->whereIn('products.gender_segment', [$filters['gender'], 'unisex']);
        }

        if (! empty($filters['sale'])) {
            $builder->where('products.discount_price IS NOT NULL', null, false)
                ->where('products.discount_price < products.base_price', null, false);
        }

        if (! empty($filters['new'])) {
            $builder->where('products.is_new_arrival', 1);
        }

        if (! empty($filters['featured'])) {
            $builder->where('products.is_featured', 1);
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $builder->where('COALESCE(products.discount_price, products.base_price) >=', (float) $filters['min_price']);
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $builder->where('COALESCE(products.discount_price, products.base_price) <=', (float) $filters['max_price']);
        }

        if (! empty($filters['size'])) {
            $size = (string) $filters['size'];
            $builder->whereIn('products.id', static function ($sub) use ($size) {
                $sub->select('product_id')
                    ->from('product_variants')
                    ->where('size', $size)
                    ->where('is_active', 1)
                    ->where('stock_qty >', 0);
            });
        }

        return $builder;
    }

    /**
     * Attaches primary image, available sizes, total stock, and discount % to product rows.
     */
    public function enrichProducts(array $products): array
    {
        if (empty($products)) {
            return [];
        }

        $productIds = array_column($products, 'id');

        // Primary images
        $images = $this->db->table('product_images')
            ->whereIn('product_id', $productIds)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $imageMap = [];
        foreach ($images as $img) {
            if (! isset($imageMap[$img['product_id']])) {
                $imageMap[$img['product_id']] = $img['image_path'];
            }
        }

        // Variants summary
        $variants = $this->db->table('product_variants')
            ->whereIn('product_id', $productIds)
            ->where('is_active', 1)
            ->get()
            ->getResultArray();

        $variantSummary = [];
        foreach ($variants as $v) {
            $pid = $v['product_id'];
            if (! isset($variantSummary[$pid])) {
                $variantSummary[$pid] = [
                    'sizes'       => [],
                    'colors'      => [],
                    'total_stock' => 0,
                    'default_variant_id' => null,
                ];
            }
            $variantSummary[$pid]['total_stock'] += (int) $v['stock_qty'];
            if ((int) $v['stock_qty'] > 0) {
                $variantSummary[$pid]['sizes'][$v['size']] = true;
                $variantSummary[$pid]['colors'][$v['color_name']] = $v['color_hex'];
                if ($variantSummary[$pid]['default_variant_id'] === null) {
                    $variantSummary[$pid]['default_variant_id'] = (int) $v['id'];
                }
            }
        }

        foreach ($products as &$p) {
            $pid        = $p['id'];
            $base       = (float) $p['base_price'];
            $disc       = $p['discount_price'] !== null ? (float) $p['discount_price'] : null;
            $hasDisc    = $disc !== null && $disc > 0 && $disc < $base;
            $summary    = $variantSummary[$pid] ?? ['sizes' => [], 'colors' => [], 'total_stock' => 0, 'default_variant_id' => null];

            $p['primary_image']      = $imageMap[$pid] ?? 'assets/images/logo.svg';
            $p['available_sizes']    = array_keys($summary['sizes']);
            $p['available_colors']   = $summary['colors'];
            $p['total_stock']        = $summary['total_stock'];
            $p['default_variant_id'] = $summary['default_variant_id'];
            $p['effective_price']    = $hasDisc ? $disc : $base;
            $p['has_discount']       = $hasDisc;
            $p['discount_percent']   = $hasDisc ? (int) round((($base - $disc) / $base) * 100) : 0;
        }
        unset($p);

        return $products;
    }

    public function findDetailedBySlug(string $slug): ?array
    {
        $product = $this->db->table('products')
            ->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'inner')
            ->where('products.slug', $slug)
            ->where('products.is_active', 1)
            ->get()
            ->getRowArray();

        if (! $product) {
            return null;
        }

        $enriched = $this->enrichProducts([$product]);
        $product  = $enriched[0];

        $product['images'] = $this->db->table('product_images')
            ->where('product_id', $product['id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $product['variants'] = $this->db->table('product_variants')
            ->where('product_id', $product['id'])
            ->where('is_active', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $product;
    }

    public function getDistinctAvailableSizes(): array
    {
        $rows = $this->db->table('product_variants')
            ->select('size')
            ->where('is_active', 1)
            ->where('stock_qty >', 0)
            ->groupBy('size')
            ->get()
            ->getResultArray();

        return array_column($rows, 'size');
    }
}
