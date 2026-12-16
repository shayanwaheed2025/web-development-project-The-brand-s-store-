<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductVariantModel extends Model
{
    protected $table         = 'product_variants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'product_id', 'size', 'color_name', 'color_hex', 'sku', 'stock_qty', 'low_stock_threshold', 'is_active',
    ];

    public function getLowStockVariants(): array
    {
        return $this->db->table('product_variants')
            ->select('product_variants.*, products.name AS product_name, products.slug AS product_slug')
            ->join('products', 'products.id = product_variants.product_id', 'inner')
            ->where('product_variants.is_active', 1)
            ->where('products.is_active', 1)
            ->where('product_variants.stock_qty <= product_variants.low_stock_threshold', null, false)
            ->orderBy('product_variants.stock_qty', 'ASC')
            ->get()
            ->getResultArray();
    }
}
